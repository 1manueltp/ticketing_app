<?php

namespace Tests\Unit;

use App\Models\Tiket;
use App\Models\TipeTiket;
use PHPUnit\Framework\TestCase;

class TiketTest extends TestCase
{
    public function test_ticket_displays_the_current_type_name(): void
    {
        $type = new TipeTiket(['nama' => 'VIP']);
        $ticket = (new Tiket())->setRelation('tipeTiket', $type);

        $this->assertSame('VIP', $ticket->tipe);
        $type->nama = 'VIP Plus';
        $this->assertSame('VIP Plus', $ticket->tipe);
    }
}
