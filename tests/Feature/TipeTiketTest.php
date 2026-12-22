<?php

namespace Tests\Feature;

use App\Models\Tiket;
use App\Models\TipeTiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TipeTiketTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_an_event_with_an_initial_ticket(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $this->app->usePublicPath(Storage::fake('event-tests')->path(''));
        $vip = TipeTiket::where('nama', 'VIP')->sole();
        $data = [
            'judul' => 'Pentas Seni', 'deskripsi' => 'Musik', 'lokasi' => 'Semarang',
            'kategori_id' => \App\Models\Kategori::firstOrFail()->id,
            'tanggal_waktu' => '2027-08-01 10:00:00',
            'gambar' => UploadedFile::fake()->createWithContent('poster.gif', base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==')),
            'tipe_tiket_id' => $vip->id, 'harga' => '1000000',
        ];
        $this->post('/admin/events', $data)->assertSessionHasErrors('stok');
        $this->post('/admin/events', $data + ['stok' => 25])->assertRedirect('/admin/events');
        $event = \App\Models\Event::where('judul', 'Pentas Seni')->sole();
        $this->assertDatabaseHas('tikets', ['event_id' => $event->id, 'tipe_tiket_id' => $vip->id,
            'harga' => 1000000, 'stok' => 25]);
    }

    public function test_variants_stock_and_event_forms(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('tikets', 10);
        $vip = TipeTiket::where('nama', 'VIP')->sole();
        $early = TipeTiket::where('nama', 'Early Bird')->sole();
        $this->assertSame(3, $vip->tikets()->count());
        $this->assertSame(3, $early->tikets()->count());
        $ticket = $vip->tikets()->firstOrFail();
        $this->get('/')->assertOk()->assertSee('Amankan Tiketmu');
        $this->get('/events/'.$ticket->event_id)->assertOk()->assertSee('Early Bird')->assertDontSee('Admin User');
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $this->get('/admin/events/create')->assertOk()->assertSee('data-rupiah', false);
        $this->get('/admin/ticket-types?edit='.$vip->id)->assertOk()->assertSee($ticket->event->judul)->assertSee('Tambahan stok');
        $new = TipeTiket::create(['nama' => 'VIP Plus']);
        $url = route('admin.ticket-types.ticket', $ticket);
        $this->patch($url, ['tipe_tiket_id' => $new->id, 'tambahan' => -1])->assertSessionHasErrors('tambahan');
        $this->patch($url, ['tipe_tiket_id' => $new->id, 'tambahan' => 12])->assertRedirect();
        $this->assertDatabaseHas('tikets', ['id' => $ticket->id, 'stok' => $ticket->stok + 12,
            'tipe_tiket_id' => $new->id, 'harga' => $ticket->harga]);
    }

    public function test_reseeding_respects_renamed_types_and_restores_missing_defaults(): void
    {
        TipeTiket::where('kode_awal', 'reguler')->delete();
        TipeTiket::where('kode_awal', 'premium')->update(['nama' => 'VIP']);
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('tipe_tikets', 3);
        $this->assertDatabaseCount('tikets', 7);
        $this->assertDatabaseHas('tipe_tikets', ['nama' => 'VIP']);
    }

    public function test_only_admin_can_manage_types(): void
    {
        $this->get('/admin/ticket-types')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->post('/admin/ticket-types', ['nama' => 'VIP'])->assertRedirect('/login');
        $this->assertDatabaseMissing('tipe_tikets', ['nama' => 'VIP']);
    }

    public function test_admin_can_manage_unique_names(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $url = '/admin/ticket-types';
        $this->post($url, ['nama' => '  '])->assertSessionHasErrors('nama');
        $this->post($url, ['nama' => 'VIP'])->assertRedirect($url);
        $type = TipeTiket::where('nama', 'VIP')->sole();
        $this->get($url.'?edit='.$type->id)->assertOk()->assertSee('VIP')->assertSee('Simpan perubahan');
        $this->post($url, ['nama' => ' VIP '])->assertSessionHasErrors('nama');
        $this->put("$url/$type->id", ['nama' => 'Premium'])->assertSessionHasErrors('nama');
        $this->put("$url/$type->id", ['nama' => 'Early Bird'])->assertRedirect($url);
        $this->get($url)->assertOk()->assertSee('Early Bird');
        $this->delete("$url/$type->id")->assertRedirect($url);
        $this->assertModelMissing($type);
    }

    public function test_event_uses_managed_types_and_preserves_existing_tickets(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $type = TipeTiket::create(['nama' => 'VIP Khusus']);
        $ticket = Tiket::firstOrFail();
        $this->get('/admin/events/'.$ticket->event_id)->assertOk()->assertSee('VIP Khusus');
        $data = ['event_id' => $ticket->event_id, 'stok' => 10, 'harga' => 50000];
        $this->post('/admin/tickets', $data + ['tipe_tiket_id' => 999])->assertSessionHasErrors('tipe_tiket_id');
        $this->post('/admin/tickets', $data + ['tipe_tiket_id' => $type->id])->assertSessionHasNoErrors();
        $vip = $type->tikets()->sole();
        $this->put('/admin/ticket-types/'.$type->id, ['nama' => 'VIP Plus'])->assertSessionHasNoErrors();
        $this->assertSame('VIP Plus', $vip->fresh()->tipe);
        $this->delete('/admin/ticket-types/'.$type->id)->assertSessionHasErrors('hapus');
        $this->assertModelExists($type);
        $this->put('/admin/tickets/'.$vip->id, $data + ['tipe_tiket_id' => $ticket->tipe_tiket_id])->assertSessionHasNoErrors();
        $this->assertSame($ticket->tipe, $vip->fresh()->tipe);
        $this->get('/events/'.$ticket->event_id)->assertOk()->assertSee($ticket->tipe);
    }
}
