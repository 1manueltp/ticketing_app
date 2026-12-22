<?php

namespace Database\Seeders;

use App\Models\Tiket;
use App\Models\TipeTiket;
use App\Models\Event;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $types = [];
        foreach (['premium', 'reguler'] as $kode) {
            $type = TipeTiket::where('kode_awal', $kode)->first()
                ?? TipeTiket::firstOrCreate(['nama' => ucfirst($kode)]);
            if ($type->kode_awal === null) {
                $type->kode_awal = $kode;
                $type->save();
            }
            $types[$kode] = $type->id;
        }
        $concertId = Event::where(EventSeeder::CONCERT)->firstOrFail()->id;
        $tickets = [
            [
                'event_id' => $concertId,
                'tipe_tiket_id' => $types['premium'],
                'harga' => 1500000,
                'stok' => 100,
            ],
            [
                'event_id' => $concertId,
                'tipe_tiket_id' => $types['reguler'],
                'harga' => 500000,
                'stok' => 500,
            ],
            [
                'event_id' => Event::where(EventSeeder::EXHIBITION)->firstOrFail()->id,
                'tipe_tiket_id' => $types['premium'],
                'harga' => 200000,
                'stok' => 300,
            ],
            [
                'event_id' => Event::where(EventSeeder::FESTIVAL)->firstOrFail()->id,
                'tipe_tiket_id' => $types['premium'],
                'harga' => 300000,
                'stok' => 200,
            ],
        ];

        foreach ($tickets as $ticket) {
            Tiket::firstOrCreate([
                'event_id' => $ticket['event_id'],
                'tipe_tiket_id' => $ticket['tipe_tiket_id'],
            ], $ticket);
        }
    }
}
