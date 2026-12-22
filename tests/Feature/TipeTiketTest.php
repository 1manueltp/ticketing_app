<?php

namespace Tests\Feature;

use App\Models\Tiket;
use App\Models\TipeTiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TipeTiketTest extends TestCase
{
    use RefreshDatabase;

    public function test_reseeding_respects_renamed_types_and_restores_missing_defaults(): void
    {
        TipeTiket::where('kode_awal', 'reguler')->delete();
        TipeTiket::where('kode_awal', 'premium')->update(['nama' => 'VIP']);
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('tipe_tikets', 2);
        $this->assertDatabaseCount('tikets', 4);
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
        $type = TipeTiket::create(['nama' => 'VIP']);
        $ticket = Tiket::firstOrFail();
        $this->get('/admin/events/'.$ticket->event_id)->assertOk()->assertSee('VIP');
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
