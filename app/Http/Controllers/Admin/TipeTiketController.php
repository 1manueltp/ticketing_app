<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeTiket;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TipeTiketController extends Controller
{
    public function index(Request $request)
    {
        $types = TipeTiket::withCount('tikets')->orderBy('nama')->get();

        $editing = $types->firstWhere('id', $request->integer('edit'));
        $editing?->load('tikets.event:id,judul');

        return view('admin.ticket-types.index', compact('types', 'editing'));
    }

    public function updateTicket(Request $request, Tiket $ticket)
    {
        $data = $request->validate([
            'tipe_tiket_id' => 'required|integer|exists:tipe_tikets,id',
            'tambahan' => 'required|integer|min:0',
        ]);

        return DB::transaction(function () use ($ticket, $data) {
            $ticket = Tiket::lockForUpdate()->findOrFail($ticket->id);
            if ($data['tambahan'] > 2147483647 - $ticket->stok) {
                return back()->withErrors(['tambahan' => 'Jumlah stok terlalu besar.']);
            }
            $ticket->update([
                'tipe_tiket_id' => $data['tipe_tiket_id'],
                'stok' => $ticket->stok + $data['tambahan'],
            ]);

            return to_route('admin.ticket-types.index', ['edit' => $ticket->tipe_tiket_id])
                ->with('success', 'Tiket '.$ticket->event->judul.' diperbarui. Stok sekarang '.$ticket->stok.'.');
        });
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
