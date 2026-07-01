<?php

namespace Tests\Feature;

use Tests\TestCase;
//use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/api/game/data');

        $response->assertStatus(200);
    }

}
