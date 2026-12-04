<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLayoutAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_uses_root_relative_favicon(): void
    {
        $response = $this->get('/admin/login');

        $response->assertSuccessful();

        // Root-relative: tidak boleh terikat APP_URL, kalau tidak favicon
        // menunjuk ke localhost saat aplikasi berjalan di domain lain.
        $response->assertSee('<link rel="icon" href="/favicon.ico" />', false);
        $response->assertDontSee('localhost/favicon.ico', false);
    }

    public function test_admin_login_page_has_offline_overlay_and_script(): void
    {
        $response = $this->get('/admin/login');

        $response->assertSuccessful();

        $response->assertSee('data-offline', false);
        $response->assertSee('lottie/offline.json', false);
        $response->assertSee('lottie/dotlottie-player.wasm', false);
        $response->assertSee('admin-', false);
    }
}
