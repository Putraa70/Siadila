<?php

namespace App\Modules\UnitKerja\DTOs;

final readonly class UnitData
{
    public function __construct(
        public ?int $parentId,
        public string $kode,
        public string $nama,
        public string $tipe,
        public ?string $alamat,
        public string $status,
    ) {}

    public static function fromArray(array $payload): self
    {
        return new self(
            parentId: $payload['parent_id'] ?? null,
            kode: $payload['kode'],
            nama: $payload['nama'],
            tipe: $payload['tipe'] ?? 'unit',
            alamat: $payload['alamat'] ?? null,
            status: $payload['status'] ?? 'active',
        );
    }

    public function attributes(): array
    {
        return [
            'parent_id' => $this->parentId,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'tipe' => $this->tipe,
            'alamat' => $this->alamat,
            'status' => $this->status,
        ];
    }
}
