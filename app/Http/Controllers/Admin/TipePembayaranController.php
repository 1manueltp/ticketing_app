<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TipePembayaranController extends Controller
{
    public function index()
    {
        $types = TipePembayaran::withCount('orders')->orderBy('nama')->get();

        return view('admin.payment-types.index', compact('types'));
    }

    public function store(Request $request)
    {
        TipePembayaran::create($this->validated($request));

        return to_route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, TipePembayaran $paymentType)
    {
        $paymentType->update($this->validated($request, $paymentType));

        return to_route('admin.payment-types.index')->with('success', 'Nama tipe pembayaran berhasil diperbarui.');
    }

    public function destroy(TipePembayaran $paymentType)
    {
        return DB::transaction(function () use ($paymentType) {
            $type = TipePembayaran::lockForUpdate()->findOrFail($paymentType->id);
            if ($type->orders()->exists()) {
                return back()->withErrors(['hapus' => 'Tipe ini masih digunakan oleh pesanan.']);
            }

            $type->delete();

            return to_route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil dihapus.');
        });
    }

    private function validated(Request $request, ?TipePembayaran $type = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('tipe_pembayarans')->ignore($type?->id)],
        ], [
            'nama.required' => 'Masukkan nama tipe pembayaran.',
            'nama.max' => 'Nama tipe pembayaran maksimal 100 karakter.',
            'nama.unique' => 'Nama tipe pembayaran sudah digunakan.',
        ]);
    }
}
