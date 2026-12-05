<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    // Tamu yang membuka "/" harus diarahkan ke halaman login (bukan halaman welcome Laravel)
    public function test_halaman_utama_mengarah_ke_login_untuk_tamu(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }
}
