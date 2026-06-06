<?php

namespace App\Modules\ArsipStatis\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreArsipStatisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('arsip-statis.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'klasifikasi_arsip_id' => ['required', 'integer', 'exists:klasifikasi_arsips,id'],
            'nomor_surat' => ['nullable', 'string', 'max:255'],
            'nomor_agenda' => ['nullable', 'string', 'max:255'],
            'judul' => ['required', 'string', 'max:255'],
            'perihal' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tipe_arsip' => ['required', Rule::in(['STATIS'])],
            'kategori_arsip' => ['nullable', 'string', 'max:255'],
            'unit_pengolah' => ['nullable', 'string', 'max:255'],
            'penyimpan_arsip' => ['nullable', 'string', 'max:255'],
            'media_arsip' => ['nullable', Rule::in(['FISIK', 'DIGITAL', 'FISIK_DAN_DIGITAL'])],
            'jumlah_berkas' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'gedung' => ['nullable', 'string', 'max:255'],
            'ruangan' => ['nullable', 'string', 'max:255'],
            'lemari' => ['nullable', 'string', 'max:255'],
            'rak' => ['nullable', 'string', 'max:255'],
            'box' => ['nullable', 'string', 'max:255'],
            'folder' => ['nullable', 'string', 'max:255'],
            'lokasi_fisik' => ['nullable', 'string', 'max:1000'],
            'status_arsip' => ['required', Rule::in(['DRAFT', 'AKTIF', 'INAKTIF', 'TERINDEKS'])],
            'tanggal_surat' => ['nullable', 'date'],
            'tanggal_terima' => ['nullable', 'date'],
            'pengirim' => ['nullable', 'string', 'max:255'],
            'penerima' => ['nullable', 'string', 'max:255'],
            'tingkat_akses' => ['required', Rule::in(['PUBLIK', 'INTERNAL', 'RAHASIA', 'SANGAT_RAHASIA'])],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,pptx,jpg,jpeg,png', 'max:51200'],
            'change_note' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['nullable', 'boolean'],
        ];
    }
}
