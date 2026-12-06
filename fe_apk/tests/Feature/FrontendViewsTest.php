<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendViewsTest extends TestCase
{
    /**
     * Test that the catalog page loads successfully.
     */
    public function test_catalog_page_is_accessible(): void
    {
        $response = $this->get(route('catalog'));

        $response->assertStatus(200);
        $response->assertSee('Katalog Produk');
        $response->assertSee('api-base-url');
    }

    /**
     * Test that the login page loads successfully.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');
        $response->assertSee('Masuk Sekarang');
    }

    /**
     * Test that the register page loads successfully.
     */
    public function test_register_page_is_accessible(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Buat Akun Baru');
        $response->assertSee('Daftar Akun');
    }

    /**
     * Test that the orders page loads successfully.
     */
    public function test_orders_page_is_accessible(): void
    {
        $response = $this->get(route('orders'));

        $response->assertStatus(200);
        $response->assertSee('Riwayat Pesanan Anda');
    }

    /**
     * Test that the admin dashboard page loads successfully.
     */
    public function test_admin_page_is_accessible(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Manajemen Produk');
        $response->assertSee('Total Produk');
    }
}
