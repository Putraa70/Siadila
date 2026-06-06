<?php

namespace App\Modules\KlasifikasiArsip\DTOs;

final readonly class KlasifikasiArsipData
{
    public function __construct(
        public ?int $parentId,
        public int $jadwalRetensiId,
        public string $kode,
        public string $nama,
        public ?string $deskripsi,
        public string $status,
    ) {}

    public static function fromArray(array $payload): self
    {
        return new self(
            parentId: $payload['parent_id'] ?? null,
            jadwalRetensiId: (int) $payload['jadwal_retensi_id'],
            kode: $payload['kode'],
            nama: $payload['nama'],
            deskripsi: $payload['deskripsi'] ?? null,
            status: $payload['status'] ?? 'active',
        );
    }

    public function attributes(): array
    {
        return [
            'parent_id' => $this->parentId,
            'jadwal_retensi_id' => $this->jadwalRetensiId,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi,
            'status' => $this->status,
        ];
    }
}
