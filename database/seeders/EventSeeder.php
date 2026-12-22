<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public const CONCERT = ['judul' => 'Konser Musik Rock', 'tanggal_waktu' => '2024-08-15 19:00:00'];
    public const EXHIBITION = ['judul' => 'Pameran Seni Kontemporer', 'tanggal_waktu' => '2024-09-10 10:00:00'];
    public const FESTIVAL = ['judul' => 'Festival Makanan Internasional', 'tanggal_waktu' => '2024-10-05 12:00:00'];

    public function run(): void
    {
        $adminId = User::where('email', 'admin@gmail.com')->firstOrFail()->id;
        $events = [
            [
                'user_id' => $adminId,
                ...self::CONCERT,
                'deskripsi' => 'Nikmati malam penuh energi dengan band rock terkenal.',
                'lokasi' => 'Stadion Utama',
                'kategori_id' => Kategori::where('nama', 'Konser')->firstOrFail()->id,
                'gambar' => 'events/konser_rock.jpg',
            ],
            [
                'user_id' => $adminId,
                ...self::EXHIBITION,
                'deskripsi' => 'Jelajahi karya seni modern dari seniman lokal dan internasional.',
                'lokasi' => 'Galeri Seni Kota',
                'kategori_id' => Kategori::where('nama', 'Seminar')->firstOrFail()->id,
                'gambar' => 'events/pameran_seni.jpg',
            ],
            [
                'user_id' => $adminId,
                ...self::FESTIVAL,
                'deskripsi' => 'Cicipi berbagai hidangan lezat dari seluruh dunia.',
                'lokasi' => 'Taman Kota',
                'kategori_id' => Kategori::where('nama', 'Workshop')->firstOrFail()->id,
                'gambar' => 'events/festival_makanan.jpg',
            ],
        ];

        foreach ($events as $event) {
            Event::firstOrCreate([
                'judul' => $event['judul'],
                'tanggal_waktu' => $event['tanggal_waktu'],
            ], $event);
        }
    }
}
