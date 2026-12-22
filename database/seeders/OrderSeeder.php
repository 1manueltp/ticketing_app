<?php

namespace Database\Seeders;

use App\Models\DetailOrder;
use App\Models\Event;
use App\Models\Order;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::where('email', 'user@gmail.com')->firstOrFail()->id;
        $orders = [
            ['event' => EventSeeder::CONCERT, 'order_date' => '2024-07-01 14:30:00'],
            ['event' => EventSeeder::EXHIBITION, 'order_date' => '2024-07-02 10:15:00'],
        ];

        foreach ($orders as $data) {
            $event = Event::where($data['event'])->firstOrFail();
            $ticket = Tiket::where('event_id', $event->id)->whereRelation('tipeTiket', 'kode_awal', 'premium')->firstOrFail();

            $order = Order::firstOrCreate([
                'user_id' => $userId,
                'event_id' => $event->id,
                'order_date' => $data['order_date'],
            ], ['total_harga' => $ticket->harga]);

            DetailOrder::firstOrCreate([
                'order_id' => $order->id,
                'tiket_id' => $ticket->id,
            ], [
                'jumlah' => 1,
                'subtotal_harga' => $order->total_harga,
            ]);
        }
    }
}
