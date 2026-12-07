<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_tamu_dialihkan_ke_login_saat_membuka_beranda(): void
    {
        $response = $this->get('/beranda');

        $response->assertRedirect('/login');
    }
}
