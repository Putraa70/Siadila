<?php

namespace App\Modules\ArsipStatis\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Modules\ArsipDinamis\DTOs\ArsipData;
use App\Modules\ArsipDinamis\Requests\UploadArsipFileRequest;
use App\Modules\ArsipDinamis\Services\ArsipFileService;
use App\Modules\ArsipStatis\Requests\FilterArsipStatisRequest;
use App\Modules\ArsipStatis\Requests\StoreArsipStatisRequest;
use App\Modules\ArsipStatis\Requests\UpdateArsipStatisRequest;
use App\Modules\ArsipStatis\Services\ArsipStatisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArsipStatisController extends Controller
{
    public function __construct(
        private readonly ArsipStatisService $arsips,
        private readonly ArsipFileService $files,
    ) {}

    public function index(FilterArsipStatisRequest $request): Response
    {
        Gate::authorize('arsip-statis.viewAny');

        $filters = $request->validated();

        return Inertia::render('ArsipStatis/Index', [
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
        Gate::authorize('arsip-statis.create');

        return Inertia::render('ArsipStatis/Create', [
            'units' => $this->arsips->unitOptions(),
            'klasifikasis' => $this->arsips->klasifikasiOptions(),
            'options' => $this->arsips->options(),
        ]);
    }

    public function store(StoreArsipStatisRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $arsip = $this->arsips->create(ArsipData::fromArray($validated));

        if ($request->hasFile('file')) {
            $this->files->upload(
                $arsip,
                $request->file('file'),
                $validated['change_note'] ?? 'Berkas awal arsip statis',
                (bool) ($validated['is_primary'] ?? true),
            );
        }

        return redirect()->route('arsip-statis.show', $arsip)->with('success', 'Arsip statis berhasil dibuat.');
    }

    public function show(Arsip $arsip): Response
    {
        Gate::authorize('arsip-statis.view', $arsip);

        return Inertia::render('ArsipStatis/Show', [
            'item' => $this->arsips->detail($arsip),
            'auditTrail' => $this->arsips->auditTrail($arsip),
            'can' => [
                'update' => request()->user()->can('arsip-statis.update', $arsip),
                'delete' => request()->user()->can('arsip-statis.delete', $arsip),
                'download' => request()->user()->can('arsipstatis.download'),
            ],
        ]);
    }

    public function edit(Arsip $arsip): Response
    {
        Gate::authorize('arsip-statis.update', $arsip);

        return Inertia::render('ArsipStatis/Edit', [
            'item' => $this->arsips->detail($arsip)->only([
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

    public function update(UpdateArsipStatisRequest $request, Arsip $arsip): RedirectResponse
    {
        $updated = $this->arsips->update($arsip, ArsipData::fromArray($request->validated()));

        return redirect()->route('arsip-statis.show', $updated)->with('success', 'Arsip statis berhasil diperbarui.');
    }

    public function destroy(Arsip $arsip): RedirectResponse
    {
        Gate::authorize('arsip-statis.delete', $arsip);

        $this->arsips->delete($arsip);

        return redirect()->route('arsip-statis.index')->with('success', 'Arsip statis berhasil dinonaktifkan.');
    }

    public function restore(Request $request, int $arsip): RedirectResponse
    {
        Gate::authorize('arsip-statis.restore');

        $restored = $this->arsips->restore($arsip);

        return redirect()->route('arsip-statis.show', $restored)->with('success', 'Arsip statis berhasil direstore.');
    }

    public function uploadFile(UploadArsipFileRequest $request, Arsip $arsip): RedirectResponse
    {
        Gate::authorize('arsip-statis.update', $arsip);

        $this->files->upload(
            $arsip,
            $request->file('file'),
            $request->validated('change_note'),
            (bool) $request->boolean('is_primary'),
        );

        return redirect()->route('arsip-statis.show', $arsip)->with('success', 'File arsip statis berhasil diupload.');
    }

    public function deleteFile(ArsipFile $arsipFile): RedirectResponse
    {
        Gate::authorize('arsip-statis.update', $arsipFile->arsip);

        $arsip = $arsipFile->arsip;
        $this->files->delete($arsipFile);

        return redirect()->route('arsip-statis.show', $arsip)->with('success', 'File arsip statis berhasil dihapus.');
    }

    public function downloadFile(ArsipFile $arsipFile): StreamedResponse
    {
        Gate::authorize('arsip-statis.download', $arsipFile->arsip);

        return $this->arsips->download($arsipFile);
    }

    private function permissions(Request $request): array
    {
        return [
            'view' => $request->user()->can('arsipstatis.view'),
            'create' => $request->user()->can('arsip-statis.create'),
            'update' => $request->user()->can('arsip.update'),
            'delete' => $request->user()->can('arsip.delete'),
            'restore' => $request->user()->can('arsip.restore'),
            'download' => $request->user()->can('arsipstatis.download'),
            'export' => $request->user()->can('report.export'),
            'transfer' => $request->user()->can('retensi.transfer'),
        ];
    }
}
