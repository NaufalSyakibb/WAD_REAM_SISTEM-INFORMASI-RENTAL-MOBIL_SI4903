<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
<<<<<<< HEAD
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
=======
    public function test_halaman_utama_diarahkan_ke_daftar_armada(): void
    {
        $this->get('/')->assertRedirect(route('armada.index'));
>>>>>>> a836a352de8defeed1fa590fba9b3426f06cad7d
    }
}
