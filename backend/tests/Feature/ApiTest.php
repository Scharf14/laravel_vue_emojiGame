<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */
//    public function test_example(): void
//    {
//        $response = $this->get('/api/game/data');
//
//        $response->assertStatus(200);
//    }

    public function test_environment()
    {
        $response = $this->withHeaders(['Authorization' => 'asdf'])
            ->get('/api/game/statistics/me');
        $response->assertStatus(200);
    }
}
