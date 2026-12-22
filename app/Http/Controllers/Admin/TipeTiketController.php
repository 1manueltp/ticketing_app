<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeTiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TipeTiketController extends Controller
{
    public function index()
    {
        $types = TipeTiket::withCount('tikets')->orderBy('nama')->get();

        return view('admin.ticket-types.index', compact('types'));
    }

    public function store(Request $request)
    {
        TipeTiket::create($this->validated($request));

        return to_route('admin.ticket-types.index')->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    public function update(Request $request, TipeTiket $ticketType)
    {
        $ticketType->update($this->validated($request, $ticketType));

        return to_route('admin.ticket-types.index')->with('success', 'Nama tipe tiket berhasil diperbarui.');
    }

    public function destroy(TipeTiket $ticketType)
    {
        return DB::transaction(function () use ($ticketType) {
            $type = TipeTiket::lockForUpdate()->findOrFail($ticketType->id);
            if ($type->tikets()->exists()) {
                return back()->withErrors(['hapus' => 'Tipe ini masih digunakan oleh tiket event.']);
            }

            $type->delete();

            return to_route('admin.ticket-types.index')->with('success', 'Tipe tiket berhasil dihapus.');
        });
    }

    private function validated(Request $request, ?TipeTiket $type = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('tipe_tikets')->ignore($type?->id)],
        ], [
            'nama.required' => 'Masukkan nama tipe tiket.',
            'nama.max' => 'Nama tipe tiket maksimal 100 karakter.',
            'nama.unique' => 'Nama tipe tiket sudah digunakan.',
        ]);
    }
}
