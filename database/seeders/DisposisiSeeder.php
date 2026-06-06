<?php

namespace Database\Seeders;

use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DisposisiSeeder extends Seeder
{
    public function run(): void
    {
        $arsip = Arsip::query()->first();
        $sender = User::query()->first();
        $recipient = User::query()->where('id', '!=', $sender?->id)->first();

        if (! $arsip || ! $sender || ! $recipient) {
            return;
        }

        Disposisi::query()->firstOrCreate([
            'arsip_id' => $arsip->id,
            'from_user_id' => $sender->id,
            'to_user_id' => $recipient->id,
        ], [
            'from_unit_id' => $sender->unit_id,
            'to_unit_id' => $recipient->unit_id,
            'status' => Disposisi::STATUS_PENDING,
            'prioritas' => Disposisi::PRIORITY_NORMAL,
            'instruksi' => 'Contoh disposisi awal untuk pengujian.',
            'due_at' => now()->addDays(7)->toDateString(),
        ]);
    }
}
