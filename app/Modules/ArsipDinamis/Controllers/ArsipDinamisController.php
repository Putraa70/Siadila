<?php

namespace App\Modules\ArsipDinamis\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Modules\ArsipDinamis\DTOs\ArsipData;
use App\Modules\ArsipDinamis\Requests\StoreArsipRequest;
use App\Modules\ArsipDinamis\Requests\UpdateArsipRequest;
use App\Modules\ArsipDinamis\Requests\UploadArsipFileRequest;
use App\Modules\ArsipDinamis\Services\ArsipFileService;
use App\Modules\ArsipDinamis\Services\ArsipService;
use App\Modules\Disposisi\Services\DisposisiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArsipDinamisController extends Controller
{
    public function __construct(
        private readonly ArsipService $arsips,
        private readonly ArsipFileService $files,
        private readonly DisposisiService $disposisi,
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Arsip::class);

        $filters = $request->only([
            'search',
            'unit_id',
            'klasifikasi_arsip_id',
            'kategori_arsip',
            'status_arsip',
            'tingkat_akses',
            'tahun',
            'trashed',
            'per_page',
        ]);

        return Inertia::render('ArsipDinamis/Index', [
            'items' => $this->arsips->paginate($filters),
            'filters' => $filters,
            'units' => $this->arsips->unitOptions(),
            'klasifikasis' => $this->arsips->klasifikasiOptions(),
            'options' => $this->arsips->options(),
            'can' => $this->permissions($request),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Arsip::class);

        return Inertia::render('ArsipDinamis/Create', [
            'units' => $this->arsips->unitOptions(),
            'klasifikasis' => $this->arsips->klasifikasiOptions(),
            'options' => $this->arsips->options(),
        ]);
    }

    public function store(StoreArsipRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $arsip = $this->arsips->create(ArsipData::fromArray($validated));

        if ($request->hasFile('file')) {
            $this->files->upload(
                $arsip,
                $request->file('file'),
                $validated['change_note'] ?? 'Berkas awal arsip',
                (bool) ($validated['is_primary'] ?? true),
            );
        }

        return redirect()->route('arsip-dinamis.show', $arsip)->with('success', 'Arsip dinamis berhasil dibuat.');
    }

    public function show(Arsip $arsip): Response
    {
        $this->authorize('view', $arsip);

        return Inertia::render('ArsipDinamis/Show', [
            'item' => $this->arsips->detail($arsip),
            'auditTrail' => $this->arsips->auditTrail($arsip),
            'disposisiTimeline' => $this->disposisi->timelineForArsip($arsip),
            'can' => [
                'update' => request()->user()->can('arsip.update'),
                'delete' => request()->user()->can('arsip.delete'),
                'download' => request()->user()->can('arsip.download'),
            ],
        ]);
    }

    public function edit(Arsip $arsip): Response
    {
        $this->authorize('update', $arsip);

        return Inertia::render('ArsipDinamis/Edit', [
            'item' => $arsip->only([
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
            'units' => $this->arsips->unitOptions(),
            'klasifikasis' => $this->arsips->klasifikasiOptions(),
            'options' => $this->arsips->options(),
        ]);
    }

    public function update(UpdateArsipRequest $request, Arsip $arsip): RedirectResponse
    {
        $this->arsips->update($arsip, ArsipData::fromArray($request->validated()));

        return redirect()->route('arsip-dinamis.show', $arsip)->with('success', 'Arsip dinamis berhasil diperbarui.');
    }

    public function destroy(Arsip $arsip): RedirectResponse
    {
        $this->authorize('delete', $arsip);

        $this->arsips->delete($arsip);

        return redirect()->route('arsip-dinamis.index')->with('success', 'Arsip dinamis berhasil dihapus.');
    }

    public function restore(Request $request, int $arsip): RedirectResponse
    {
        abort_unless($request->user()->can('arsip.restore'), 403);

        $restored = $this->arsips->restore($arsip);

        return redirect()->route('arsip-dinamis.show', $restored)->with('success', 'Arsip dinamis berhasil direstore.');
    }

    public function uploadFile(UploadArsipFileRequest $request, Arsip $arsip): RedirectResponse
    {
        $this->authorize('update', $arsip);

        $this->files->upload(
            $arsip,
            $request->file('file'),
            $request->validated('change_note'),
            (bool) $request->boolean('is_primary'),
        );

        return redirect()->route('arsip-dinamis.show', $arsip)->with('success', 'File arsip berhasil diupload.');
    }

    public function downloadFile(ArsipFile $arsipFile): StreamedResponse
    {
        $this->authorize('download', $arsipFile->arsip);

        return $this->files->download($arsipFile);
    }

    public function deleteFile(ArsipFile $arsipFile): RedirectResponse
    {
        $this->authorize('update', $arsipFile->arsip);

        $arsip = $arsipFile->arsip;
        $this->files->delete($arsipFile);

        return redirect()->route('arsip-dinamis.show', $arsip)->with('success', 'File arsip berhasil dihapus.');
    }

    private function permissions(Request $request): array
    {
        return [
            'create' => $request->user()->can('arsip.create'),
            'update' => $request->user()->can('arsip.update'),
            'delete' => $request->user()->can('arsip.delete'),
            'restore' => $request->user()->can('arsip.restore'),
            'download' => $request->user()->can('arsip.download'),
            'export' => $request->user()->can('report.export'),
        ];
    }
}
