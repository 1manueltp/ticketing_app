<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Tiket;
use App\Models\TipePembayaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TipePembayaranTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/admin/payment-types';

    public function test_access_is_limited_to_admins(): void
    {
        $this->get(self::URL)->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->post(self::URL, ['nama' => 'QRIS'])->assertRedirect('/login');
        $this->assertDatabaseMissing('tipe_pembayarans', ['nama' => 'QRIS']);
    }

    public function test_admin_can_manage_unique_payment_types(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(self::URL)->assertOk()->assertSee('Transfer Bank')->assertSee('E-Wallet')->assertSee('Cash');
        foreach ([' ', ' Cash ', str_repeat('a', 101)] as $invalid) {
            $this->post(self::URL, ['nama' => $invalid])->assertSessionHasErrors('nama');
        }
        $this->post(self::URL, ['nama' => 'QRIS'])->assertRedirect(self::URL);
        $type = TipePembayaran::where('nama', 'QRIS')->sole();
        $url = self::URL.'/'.$type->id;
        $this->get(self::URL.'?edit='.$type->id)->assertSee('Simpan perubahan')->assertSee('QRIS');
        $this->put($url, ['nama' => 'Cash'])->assertSessionHasErrors('nama');
        $this->put($url, ['nama' => 'Kartu Debit'])->assertRedirect(self::URL);
        $this->get(self::URL)->assertSee('Kartu Debit');
        $this->delete($url)->assertRedirect(self::URL);
        $this->assertModelMissing($type);
    }

    public function test_checkout_records_the_method_and_prevents_deletion(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'user')->firstOrFail());
        $this->get('/orders/'.Order::firstOrFail()->id)->assertOk()->assertSee('Tidak tercatat');
        $ticket = Tiket::firstOrFail();
        $type = TipePembayaran::create(['nama' => 'QRIS']);
        $this->get('/events/'.$ticket->event_id)->assertOk()->assertSee('QRIS');
        $data = [
            'event_id' => $ticket->event_id,
            'items' => [['tiket_id' => $ticket->id, 'jumlah' => 1]],
        ];
        $this->postJson('/orders', $data)->assertJsonValidationErrors('tipe_pembayaran_id');
        $this->postJson('/orders', $data + ['tipe_pembayaran_id' => 999])->assertJsonValidationErrors('tipe_pembayaran_id');
        $this->assertSame($ticket->stok, $ticket->fresh()->stok);
        $id = $this->postJson('/orders', $data + ['tipe_pembayaran_id' => $type->id])
            ->assertOk()->json('order_id');
        $this->assertDatabaseHas('orders', ['id' => $id, 'tipe_pembayaran_id' => $type->id]);
        $this->get('/orders/'.$id)->assertOk()->assertSee('QRIS');
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $this->get('/admin/histories/'.$id)->assertOk()->assertSee('QRIS');
        $this->delete(self::URL.'/'.$type->id)->assertSessionHasErrors('hapus');
        $this->assertModelExists($type);
    }

    public function test_checkout_explains_empty_payment_list(): void
    {
        $this->seed();
        TipePembayaran::query()->delete();
        $this->actingAs(User::where('role', 'user')->firstOrFail());
        $this->get('/events/'.Tiket::firstOrFail()->event_id)->assertOk()->assertSee('Belum ada metode pembayaran');
    }
}
