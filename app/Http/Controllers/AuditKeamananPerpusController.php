<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BukuPerpus;
use App\Models\UlasanBuku;

class AuditKeamananPerpusController extends Controller
{
    public function index(Request $request)
    {
        // Seeding otomatis data awal jika tabel masih kosong
        if (BukuPerpus::count() === 0) {
            $koleksiAwal = [
                ['kode_buku' => 'BK-101', 'judul_buku' => 'Keamanan Aplikasi Web Modern', 'penulis' => 'Septa, S.Kom., M.Kom.', 'stok' => 7],
                ['kode_buku' => 'BK-102', 'judul_buku' => 'Rekayasa Perangkat Lunak Laravel', 'penulis' => 'Ahmad Yusuf Syaifullah', 'stok' => 5],
                ['kode_buku' => 'BK-103', 'judul_buku' => 'Pertahanan Basis Data & SQL', 'penulis' => 'Dr. Rina Wijaya', 'stok' => 4],
            ];

            foreach ($koleksiAwal as $item) {
                BukuPerpus::firstOrCreate(['kode_buku' => $item['kode_buku']], $item);
            }
        }

        // 1. Validasi Input Pencarian di Sisi Server
        $request->validate([
            'q' => 'nullable|string|max:100',
            'sort' => 'nullable|string|max:30',
        ]);

        // 2. Whitelist Kolom Pengurutan (Mitigasi SQLi pada Order By)
        $kolomValid = ['kode_buku', 'judul_buku', 'stok'];
        $sortInput = $request->query('sort', 'kode_buku');
        $sort = in_array($sortInput, $kolomValid, true) ? $sortInput : 'kode_buku';

        // 3. Query Pencarian Aman menggunakan Eloquent Parameter Binding
        $keyword = $request->query('q');
        $query = BukuPerpus::query();

        if (!empty($keyword)) {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('kode_buku', 'like', '%' . $keyword . '%')
                    ->orWhere('judul_buku', 'like', '%' . $keyword . '%')
                    ->orWhere('penulis', 'like', '%' . $keyword . '%');
            });
        }

        $daftarBuku = $query->orderBy($sort, 'asc')->get();
        $daftarUlasan = UlasanBuku::latest()->get();

        return view('perpus_audit_keamanan', [
            'daftarBuku' => $daftarBuku,
            'daftarUlasan' => $daftarUlasan,
            'keyword' => $keyword,
            'sort' => $sort,
        ]);
    }

    public function simpanUlasan(Request $request)
    {
        // Validasi Ketat Server-Side & Anti Mass Assignment
        $validated = $request->validate([
            'nama_pembaca' => 'required|string|max:60',
            'judul_buku_diulas' => 'required|string|max:120',
            'isi_ulasan' => 'required|string|max:300',
        ]);

        UlasanBuku::create($validated);

        return redirect('/perpus-keamanan')
            ->with('sukses', 'Ulasan berhasil disimpan! Seluruh tag HTML/Script otomatis dinetralkan oleh Blade {{ }}.');
    }
}