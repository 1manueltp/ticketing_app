<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_the_event_catalog_without_seed_data(): void
    {
        $this->get('/')->assertOk()->assertViewIs('home')->assertViewHas('events');
    }
}
