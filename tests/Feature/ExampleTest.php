<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_halaman_utama_diarahkan_ke_daftar_armada(): void
    {
        $this->get('/')->assertRedirect(route('armada.index'));
    }
}
