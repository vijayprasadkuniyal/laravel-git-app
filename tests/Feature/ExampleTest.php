<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
   public function test_homepage_contains_welcome_text(): void
{
    $response = $this->get('/');

    $response->assertStatus(200);

    $response->assertSee('Welcome');
}

}
