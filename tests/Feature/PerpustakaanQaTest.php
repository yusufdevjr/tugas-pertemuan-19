<?php

namespace Tests\Feature;

use Tests\TestCase;

class PerpustakaanQaTest extends TestCase
{
    public function test_halaman_katalog_perpus_dapat_diakses(): void
    {
        $response = $this->get('/perpus-qa');

        $response->assertStatus(200);
        $response->assertSee('Panel Simulasi QA, Error Handling & Debugging E-Perpustakaan', false);
        $response->assertSee('Pemrograman Web Lanjut dengan Laravel');
    }

    public function test_peminjaman_buku_stok_tersedia_berhasil(): void
    {
        $response = $this->get('/perpus-qa/pinjam/BK-001?jumlah=2');

        $response->assertStatus(200);
        $response->assertSee('Peminjaman Berhasil Diproses!');
        $response->assertSee('3 Eksemplar');
    }

    public function test_error_handling_saat_stok_buku_habis(): void
    {
        $response = $this->get('/perpus-qa/pinjam/BK-003?jumlah=1');

        $response->assertStatus(200);
        $response->assertSee('sedang kosong (0 eksemplar)');
    }

    public function test_error_handling_saat_pinjam_melebihi_stok(): void
    {
        $response = $this->get('/perpus-qa/pinjam/BK-002?jumlah=10');

        $response->assertStatus(200);
        $response->assertSee('melebihi sisa stok tersedia');
    }

    public function test_kode_buku_tidak_terdaftar_menampilkan_404(): void
    {
        $response = $this->get('/perpus-qa/pinjam/BK-999');

        $response->assertStatus(404);
    }
}