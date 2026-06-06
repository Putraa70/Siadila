<?php

namespace App\Modules\JadwalRetensi\DTOs;

final readonly class JadwalRetensiData
{
    public function __construct(
        public string $kode,
        public string $nama,
        public int $retensiAktifTahun,
        public int $retensiInaktifTahun,
        public string $nasibAkhir,
        public ?string $dasarHukum,
        public ?string $keterangan,
        public string $status,
    ) {}

    public static function fromArray(array $payload): self
    {
        return new self(
            kode: $payload['kode'],
            nama: $payload['nama'],
            retensiAktifTahun: (int) $payload['retensi_aktif_tahun'],
            retensiInaktifTahun: (int) $payload['retensi_inaktif_tahun'],
            nasibAkhir: $payload['nasib_akhir'],
            dasarHukum: $payload['dasar_hukum'] ?? null,
            keterangan: $payload['keterangan'] ?? null,
            status: $payload['status'] ?? 'active',
        );
    }

    public function attributes(): array
    {
        return [
            'kode' => $this->kode,
            'nama' => $this->nama,
            'retensi_aktif_tahun' => $this->retensiAktifTahun,
            'retensi_inaktif_tahun' => $this->retensiInaktifTahun,
            'nasib_akhir' => $this->nasibAkhir,
            'dasar_hukum' => $this->dasarHukum,
            'keterangan' => $this->keterangan,
            'status' => $this->status,
        ];
    }
}
