<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_home_page_redirects_to_the_apotek_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('backend.login'));

        $this->get(route('backend.login'))
            ->assertOk()
            ->assertSee('Masukkan username');
    }
}
