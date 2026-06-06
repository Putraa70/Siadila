<?php

namespace App\Modules\ArsipDinamis\DTOs;

class ArsipData
{
    public function __construct(
        public readonly int $unitId,
        public readonly int $klasifikasiArsipId,
        public readonly ?string $nomorSurat,
        public readonly ?string $nomorAgenda,
        public readonly string $judul,
        public readonly ?string $perihal,
        public readonly ?string $deskripsi,
        public readonly string $tipeArsip,
        public readonly ?string $kategoriArsip,
        public readonly ?string $unitPengolah,
        public readonly ?string $penyimpanArsip,
        public readonly ?string $mediaArsip,
        public readonly ?int $jumlahBerkas,
        public readonly ?string $gedung,
        public readonly ?string $ruangan,
        public readonly ?string $lemari,
        public readonly ?string $rak,
        public readonly ?string $box,
        public readonly ?string $folder,
        public readonly ?string $lokasiFisik,
        public readonly string $statusArsip,
        public readonly ?string $tanggalSurat,
        public readonly ?string $tanggalTerima,
        public readonly ?string $pengirim,
        public readonly ?string $penerima,
        public readonly string $tingkatAkses,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            unitId: (int) $data['unit_id'],
            klasifikasiArsipId: (int) $data['klasifikasi_arsip_id'],
            nomorSurat: $data['nomor_surat'] ?? null,
            nomorAgenda: $data['nomor_agenda'] ?? null,
            judul: $data['judul'],
            perihal: $data['perihal'] ?? null,
            deskripsi: $data['deskripsi'] ?? null,
            tipeArsip: $data['tipe_arsip'] ?? 'DINAMIS',
            kategoriArsip: $data['kategori_arsip'] ?? null,
            unitPengolah: $data['unit_pengolah'] ?? null,
            penyimpanArsip: $data['penyimpan_arsip'] ?? null,
            mediaArsip: $data['media_arsip'] ?? null,
            jumlahBerkas: isset($data['jumlah_berkas']) ? (int) $data['jumlah_berkas'] : null,
            gedung: $data['gedung'] ?? null,
            ruangan: $data['ruangan'] ?? null,
            lemari: $data['lemari'] ?? null,
            rak: $data['rak'] ?? null,
            box: $data['box'] ?? null,
            folder: $data['folder'] ?? null,
            lokasiFisik: $data['lokasi_fisik'] ?? self::composeLocation($data),
            statusArsip: $data['status_arsip'] ?? 'DRAFT',
            tanggalSurat: $data['tanggal_surat'] ?? null,
            tanggalTerima: $data['tanggal_terima'] ?? null,
            pengirim: $data['pengirim'] ?? null,
            penerima: $data['penerima'] ?? null,
            tingkatAkses: $data['tingkat_akses'] ?? 'INTERNAL',
        );
    }

    public function attributes(): array
    {
        return [
            'unit_id' => $this->unitId,
            'klasifikasi_arsip_id' => $this->klasifikasiArsipId,
            'nomor_surat' => $this->nomorSurat,
            'nomor_agenda' => $this->nomorAgenda,
            'judul' => $this->judul,
            'perihal' => $this->perihal,
            'deskripsi' => $this->deskripsi,
            'tipe_arsip' => $this->tipeArsip,
            'kategori_arsip' => $this->kategoriArsip,
            'unit_pengolah' => $this->unitPengolah,
            'penyimpan_arsip' => $this->penyimpanArsip,
            'media_arsip' => $this->mediaArsip,
            'jumlah_berkas' => $this->jumlahBerkas,
            'gedung' => $this->gedung,
            'ruangan' => $this->ruangan,
            'lemari' => $this->lemari,
            'rak' => $this->rak,
            'box' => $this->box,
            'folder' => $this->folder,
            'lokasi_fisik' => $this->lokasiFisik,
            'status_arsip' => $this->statusArsip,
            'tanggal_surat' => $this->tanggalSurat,
            'tanggal_terima' => $this->tanggalTerima,
            'pengirim' => $this->pengirim,
            'penerima' => $this->penerima,
            'tingkat_akses' => $this->tingkatAkses,
        ];
    }

    private static function composeLocation(array $data): ?string
    {
        $parts = array_filter([
            $data['gedung'] ?? null,
            $data['ruangan'] ?? null,
            $data['lemari'] ?? null,
            $data['rak'] ?? null,
            $data['box'] ?? null,
            $data['folder'] ?? null,
        ]);

        return $parts === [] ? null : implode(' / ', $parts);
    }
}
