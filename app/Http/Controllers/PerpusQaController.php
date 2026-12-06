<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusQaController extends Controller
{
    private $katalog_buku = [
        'BK-001' => [
            'judul' => 'Pemrograman Web Lanjut dengan Laravel',
            'penulis' => 'Septa, S.Kom., M.Kom.',
            'stok' => 5
        ],
        'BK-002' => [
            'judul' => 'Arsitektur Perangkat Lunak Modern',
            'penulis' => 'Dr. Budi Santoso',
            'stok' => 2
        ],
        'BK-003' => [
            'judul' => 'Algoritma & Struktur Data Dasar',
            'penulis' => 'Rina Wijaya, M.T.',
            'stok' => 0
        ]
    ];

    public function index()
    {
        return view('perpus_qa_index', [
            'daftar_buku' => $this->katalog_buku
        ]);
    }

    public function prosesPinjam(Request $request, $kode_buku)
    {
        // 1. Pengecekan keberadaan kode buku (Error 404)
        if (!isset($this->katalog_buku[$kode_buku])) {
            Log::warning("Percobaan peminjaman kode buku tidak terdaftar: {$kode_buku}");
            abort(404, "Buku dengan kode {$kode_buku} tidak terdaftar di katalog E-Perpustakaan.");
        }

        $buku = $this->katalog_buku[$kode_buku];
        $jumlah_pinjam = (int) $request->query('jumlah', 1);

        // 2. Fitur Debugging dd() untuk inspeksi variabel
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Inspeksi data buku & parameter peminjaman',
                'kode_buku' => $kode_buku,
                'detail_buku' => $buku,
                'jumlah_diminta' => $jumlah_pinjam
            ]);
        }

        // 3. Penanganan Error (Try-Catch) untuk mencegah Logical/Runtime Error stok minus
        try {
            if ($jumlah_pinjam <= 0) {
                throw new \Exception("Jumlah buku yang dipinjam minimal harus 1 eksemplar (tidak boleh 0 atau negatif).");
            }

            if ($buku['stok'] <= 0) {
                throw new \Exception("Stok buku '{$buku['judul']}' saat ini sedang kosong (0 eksemplar). Tidak dapat dipinjam.");
            }

            if ($jumlah_pinjam > $buku['stok']) {
                throw new \Exception("Jumlah pinjam ({$jumlah_pinjam} eks) melebihi sisa stok tersedia ({$buku['stok']} eks).");
            }

            $sisa_stok = $buku['stok'] - $jumlah_pinjam;

            Log::info("Peminjaman berhasil untuk buku {$kode_buku}", [
                'jumlah_pinjam' => $jumlah_pinjam,
                'sisa_stok' => $sisa_stok
            ]);

            return view('perpus_qa_hasil', [
                'kode_buku' => $kode_buku,
                'buku' => $buku,
                'jumlah_pinjam' => $jumlah_pinjam,
                'sisa_stok' => $sisa_stok,
                'pesan_error' => null
            ]);

        } catch (\Throwable $e) {
            Log::error("Gagal memproses peminjaman buku {$kode_buku}: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'baris' => $e->getLine()
            ]);

            return view('perpus_qa_hasil', [
                'kode_buku' => $kode_buku,
                'buku' => $buku,
                'jumlah_pinjam' => $jumlah_pinjam,
                'sisa_stok' => $buku['stok'],
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}