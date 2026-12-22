<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TipePembayaran;

class EventController extends Controller
{
    public function show(Event $event)
    {
        $event->load(['tikets', 'kategori', 'user']);

        $paymentTypes = TipePembayaran::orderBy('nama')->get();

        return view('events.show', compact('event', 'paymentTypes'));
    }
}
