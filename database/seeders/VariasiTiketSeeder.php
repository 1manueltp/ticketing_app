<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\TipeTiket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VariasiTiketSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $vip = TipeTiket::firstOrCreate(['nama' => 'VIP']);
            $early = TipeTiket::firstOrCreate(['nama' => 'Early Bird']);

            foreach (Event::with('tikets')->get() as $event) {
                $base = $event->tikets->whereNotIn('tipe_tiket_id', [$vip->id, $early->id])->sortBy('harga');
                $regular = $base->firstWhere('tipeTiket.kode_awal', 'reguler') ?? $base->first();
                $premium = $base->firstWhere('tipeTiket.kode_awal', 'premium') ?? $base->last();

                $event->tikets()->firstOrCreate(['tipe_tiket_id' => $vip->id], [
                    'harga' => min(99999999, round(($premium?->harga ?? 200000) * 1.25)),
                    'stok' => max(0, round(($premium?->stok ?? 100) / 4)),
                ]);
                $event->tikets()->firstOrCreate(['tipe_tiket_id' => $early->id], [
                    'harga' => round(($regular?->harga ?? 100000) * 0.8),
                    'stok' => max(0, round(($regular?->stok ?? 200) / 10)),
                ]);
            }
        });
    }
}
