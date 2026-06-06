<?php

namespace App\Modules\ArsipVital\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\DeleteOpenSearchDocumentJob;
use App\Jobs\IndexOpenSearchJob;
use App\Models\AccessRequest;
use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Modules\ArsipDinamis\DTOs\ArsipData;
use App\Modules\ArsipDinamis\Services\ArsipFileService;
use App\Modules\ArsipVital\Repositories\ArsipVitalRepository;
use App\Modules\ArsipVital\Requests\StoreArsipVitalRequest;
use App\Modules\ArsipVital\Requests\StoreAccessRequestRequest;
use App\Modules\ArsipVital\Requests\UpdateArsipVitalRequest;
use App\Modules\ArsipVital\Services\AccessLogService;
use App\Modules\ArsipVital\Services\AccessRequestService;
use App\Modules\ArsipVital\Services\SecurityAlertService;
use App\Modules\ArsipVital\Services\WatermarkService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ArsipVitalController extends Controller
{
    public function __construct(
        private readonly ArsipVitalRepository $repository,
        private readonly AccessRequestService $accessRequests,
        private readonly AccessLogService $accessLogs,
        private readonly WatermarkService $watermarks,
        private readonly SecurityAlertService $alerts,
        private readonly ArsipFileService $files,
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('arsip-vital.viewAny');

        $filters = $request->only(['search', 'kategori_arsip', 'per_page']);
        $filters['trashed'] = $request->input('trashed');

        return Inertia::render('ArsipVital/Index', [
            'items' => $this->repository->paginate($filters, (int) ($filters['per_page'] ?? 10), $request->user()),
            'filters' => $filters,
            'categories' => $this->categories(),
            'can' => $this->permissions($request),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('arsip-vital.create');

        return Inertia::render('ArsipVital/Create', [
            'units' => $this->unitOptions(),
            'klasifikasis' => $this->klasifikasiOptions(),
            'options' => $this->options(),
        ]);
    }

    public function store(StoreArsipVitalRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $arsip = DB::transaction(function () use ($request, $validated): Arsip {
            $data = ArsipData::fromArray($validated);
            $attributes = $data->attributes();
            $attributes['uuid'] = (string) Str::uuid();
            $attributes['created_by'] = $request->user()->id;
            $attributes['tipe_arsip'] = 'VITAL';
            $attributes['nomor_arsip'] = $this->generateNomorArsip($data->unitId);
            $attributes['retensi_due_at'] = $this->calculateRetentionDueAt($data->klasifikasiArsipId, $data->tanggalSurat, $data->tanggalTerima);
            $attributes['ocr_status'] = 'PENDING';

            $arsip = $this->repository->create($attributes);
            activity('arsip-vital')->performedOn($arsip)->causedBy($request->user())->event('created')->log('Create Arsip Vital');

            return $arsip;
        });

        if ($request->hasFile('file')) {
            $this->files->upload(
                $arsip,
                $request->file('file'),
                $validated['change_note'] ?? 'Berkas awal arsip vital',
                (bool) ($validated['is_primary'] ?? true),
            );
        }

        IndexOpenSearchJob::dispatch($arsip->id)->onQueue('indexing');

        return redirect()->route('arsip-vital.show', $arsip)->with('success', 'Arsip vital berhasil dibuat.');
    }

    public function show(Request $request, Arsip $arsip): Response
    {
        $this->authorize('arsip-vital.view', $arsip);

        $hasTemporaryAccess = $this->accessRequests->hasActiveAccess($arsip, $request->user()->id);
        $canViewMetadata = $this->canViewMetadata($request, $arsip, $hasTemporaryAccess);

        if (! $canViewMetadata) {
            return Inertia::render('ArsipVital/Show', [
                'item' => ['id' => $arsip->id],
                'hasTemporaryAccess' => false,
                'canDownload' => false,
                'metadataRestricted' => true,
            ]);
        }

        $this->accessLogs->record($arsip, $request->user(), 'VIEW', $request);
        $this->alerts->notify('VIEW', 'Arsip vital dibuka.', $arsip);

        return Inertia::render('ArsipVital/Show', [
            'item' => $arsip->load(['unit:id,kode,nama', 'klasifikasiArsip:id,kode,nama', 'files']),
            'hasTemporaryAccess' => $hasTemporaryAccess,
            'hasFullAccess' => $this->hasFullAccess($request),
            'canDownload' => $request->user()->can('arsipvital.download') || $hasTemporaryAccess,
            'can' => [
                'update' => $request->user()->can('arsip-vital.update', $arsip),
                'archive' => $request->user()->can('arsip-vital.archive', $arsip),
                'recover' => $request->user()->can('arsip-vital.recover', $arsip) || $request->user()->can('arsipvital.request'),
            ],
            'metadataRestricted' => false,
        ]);
    }

    public function edit(Arsip $arsip): Response
    {
        $this->authorize('arsip-vital.update', $arsip);

        return Inertia::render('ArsipVital/Edit', [
            'item' => $this->repository->findVitalOrFail($arsip)->only([
                'id',
                'unit_id',
                'klasifikasi_arsip_id',
                'nomor_surat',
                'nomor_agenda',
                'judul',
                'perihal',
                'deskripsi',
                'tipe_arsip',
                'kategori_arsip',
                'unit_pengolah',
                'penyimpan_arsip',
                'media_arsip',
                'jumlah_berkas',
                'gedung',
                'ruangan',
                'lemari',
                'rak',
                'box',
                'folder',
                'lokasi_fisik',
                'status_arsip',
                'tanggal_surat',
                'tanggal_terima',
                'pengirim',
                'penerima',
                'tingkat_akses',
            ]),
            'units' => $this->unitOptions(),
            'klasifikasis' => $this->klasifikasiOptions(),
            'options' => $this->options(),
        ]);
    }

    public function update(UpdateArsipVitalRequest $request, Arsip $arsip): RedirectResponse
    {
        $updated = DB::transaction(function () use ($request, $arsip): Arsip {
            $data = ArsipData::fromArray($request->validated());
            $attributes = $data->attributes();
            $attributes['tipe_arsip'] = 'VITAL';
            $attributes['retensi_due_at'] = $this->calculateRetentionDueAt($data->klasifikasiArsipId, $data->tanggalSurat, $data->tanggalTerima);

            $updated = $this->repository->update($this->repository->findVitalOrFail($arsip), $attributes);
            activity('arsip-vital')->performedOn($updated)->causedBy($request->user())->event('updated')->log('Update Arsip Vital');

            return $updated;
        });

        IndexOpenSearchJob::dispatch($updated->id)->onQueue('indexing');

        return redirect()->route('arsip-vital.show', $updated)->with('success', 'Arsip vital berhasil diperbarui.');
    }

    public function archive(Request $request, Arsip $arsip): RedirectResponse
    {
        $this->authorize('arsip-vital.archive', $arsip);

        DB::transaction(function () use ($request, $arsip): void {
            $vital = $this->repository->findVitalOrFail($arsip);
            $this->repository->archive($vital);
            activity('arsip-vital')->performedOn($vital)->causedBy($request->user())->event('archived')->log('Archive Arsip Vital');
        });

        DeleteOpenSearchDocumentJob::dispatch($arsip->id)->onQueue('indexing');

        return redirect()->route('arsip-vital.index')->with('success', 'Arsip vital berhasil diarsipkan.');
    }

    public function restore(Request $request, int $arsip): RedirectResponse
    {
        $this->authorize('arsip-vital.restore');

        $restored = DB::transaction(function () use ($request, $arsip): Arsip {
            $restored = $this->repository->restore($arsip);
            activity('arsip-vital')->performedOn($restored)->causedBy($request->user())->event('restored')->log('Restore Arsip Vital');

            return $restored;
        });

        IndexOpenSearchJob::dispatch($restored->id)->onQueue('indexing');

        return redirect()->route('arsip-vital.show', $restored)->with('success', 'Arsip vital berhasil direstore.');
    }

    public function requestAccess(StoreAccessRequestRequest $request, Arsip $arsip): RedirectResponse
    {
        $this->authorize('arsip-vital.request', $arsip);
        abort_if(
            $request->user()->hasRole(['Super Admin', 'Arsiparis']) || $request->user()->can('arsipvital.download'),
            403,
            'User dengan akses penuh tidak perlu mengajukan akses arsip vital.'
        );

        $this->accessRequests->request($arsip, $request->user()->id, $request->validated('alasan'));

        return redirect()->route('arsip-vital.show', $arsip)->with('success', 'Permintaan akses arsip vital berhasil diajukan.');
    }

    public function approveAccess(Request $request, AccessRequest $accessRequest): RedirectResponse
    {
        $this->authorize('arsip-vital.approve');

        $this->accessRequests->approve($accessRequest, $request->user()->id);

        return back()->with('success', 'Akses sementara disetujui.');
    }

    public function rejectAccess(Request $request, AccessRequest $accessRequest): RedirectResponse
    {
        $this->authorize('arsip-vital.approve');

        $this->accessRequests->reject($accessRequest, $request->user()->id);

        return back()->with('success', 'Permintaan akses ditolak.');
    }

    public function download(Request $request, ArsipFile $arsipFile): BinaryFileResponse
    {
        $arsip = $arsipFile->arsip;
        abort_unless($arsip->isVital(), 404);

        $allowed = $request->user()->can('arsipvital.download') || $this->accessRequests->hasActiveAccess($arsip, $request->user()->id);
        abort_unless($allowed, 403);

        $this->accessLogs->record($arsip, $request->user(), 'DOWNLOAD', $request);
        $this->alerts->notify('DOWNLOAD', 'Arsip vital diunduh.', $arsip);

        return response()->download($this->watermarks->watermarkedPath($arsipFile, $request->user()), $arsipFile->original_name);
    }

    private function categories(): array
    {
        return ['Akta', 'Sertifikat', 'Dokumen Legal', 'Akreditasi', 'Kerja Sama', 'Keuangan Strategis', 'Dokumen Pimpinan'];
    }

    private function permissions(Request $request): array
    {
        return [
            'create' => $request->user()->can('arsip-vital.create'),
            'update' => $request->user()->hasRole(['Super Admin', 'Arsiparis']) && $request->user()->can('arsipvital.approve'),
            'archive' => $request->user()->hasRole(['Super Admin', 'Arsiparis']) && $request->user()->can('arsipvital.approve'),
            'restore' => $request->user()->can('arsip-vital.restore'),
            'download' => $request->user()->can('arsipvital.download'),
            'export' => $request->user()->can('report.export'),
        ];
    }

    private function unitOptions(): array
    {
        return Unit::query()
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama'])
            ->map(fn (Unit $unit): array => ['label' => "{$unit->kode} - {$unit->nama}", 'value' => $unit->id])
            ->all();
    }

    private function klasifikasiOptions(): array
    {
        return KlasifikasiArsip::query()
            ->with('jadwalRetensi:id,kode,nama,retensi_aktif_tahun,retensi_inaktif_tahun,nasib_akhir')
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama', 'jadwal_retensi_id'])
            ->map(fn (KlasifikasiArsip $klasifikasi): array => [
                'label' => "{$klasifikasi->kode} - {$klasifikasi->nama}",
                'value' => $klasifikasi->id,
                'retensi' => $klasifikasi->jadwalRetensi,
            ])
            ->all();
    }

    private function options(): array
    {
        return [
            'statuses' => [
                ['label' => 'Draft', 'value' => 'DRAFT'],
                ['label' => 'Aktif', 'value' => 'AKTIF'],
                ['label' => 'Inaktif', 'value' => 'INAKTIF'],
                ['label' => 'Terindeks', 'value' => 'TERINDEKS'],
            ],
            'types' => [
                ['label' => 'Vital', 'value' => 'VITAL'],
            ],
            'accessLevels' => [
                ['label' => 'Rahasia', 'value' => 'RAHASIA'],
                ['label' => 'Sangat Rahasia', 'value' => 'SANGAT_RAHASIA'],
            ],
        ];
    }

    private function generateNomorArsip(int $unitId): string
    {
        $unit = Unit::query()->findOrFail($unitId);
        $date = now();
        $prefix = sprintf('VITAL/%s/%s/%s/', Str::upper($unit->kode), $date->format('Y'), $date->format('m'));
        $number = $this->repository->nextNumberForPrefix($prefix);

        return $prefix.str_pad((string) $number, 6, '0', STR_PAD_LEFT);
    }

    private function calculateRetentionDueAt(int $klasifikasiId, ?string $tanggalSurat, ?string $tanggalTerima): ?string
    {
        $klasifikasi = KlasifikasiArsip::query()
            ->with('jadwalRetensi')
            ->findOrFail($klasifikasiId);

        if (! $klasifikasi->jadwalRetensi) {
            return null;
        }

        $baseDate = CarbonImmutable::parse($tanggalSurat ?: $tanggalTerima ?: now());

        return $baseDate
            ->addYears($klasifikasi->jadwalRetensi->totalRetensiTahun())
            ->toDateString();
    }

    private function canViewMetadata(Request $request, Arsip $arsip, bool $hasTemporaryAccess): bool
    {
        $user = $request->user();

        if ($hasTemporaryAccess || $user->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan'])) {
            return true;
        }

        return $user->hasRole('Admin Unit')
            && $user->can('arsipvital.view')
            && (int) $user->unit_id === (int) $arsip->unit_id;
    }

    private function hasFullAccess(Request $request): bool
    {
        return $request->user()->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan'])
            || $request->user()->can('arsipvital.download');
    }
}
