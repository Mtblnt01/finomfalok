<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class finomfaloktest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $this->seed(\Database\Seeders\DishSeeder::class);
        $response = $this->get('api/dishes');
        $response->assertStatus(200)->assertJsonCount(10);
    }
}
