<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Peminjaman {{ $buku['judul'] }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; padding: 40px; }
        .card { max-width: 580px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1e3799; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 15px; }
        .btn { display: inline-block; margin-top: 20px; padding: 9px 16px; background: #1e3799; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Hasil Validasi Peminjaman Buku</h2>

    @if ($pesan_error)
        <div class="alert-error">
            <b>Transaksi Ditolak (Tertangkap Blok Try-Catch):</b><br>
            {{ $pesan_error }}
        </div>
    @endif

    <p><b>Kode Buku:</b> {{ $kode_buku }}</p>
    <p><b>Judul Buku:</b> {{ $buku['judul'] }}</p>
    <p><b>Penulis:</b> {{ $buku['penulis'] }}</p>
    <p><b>Jumlah Diminta:</b> {{ $jumlah_pinjam }} Eksemplar</p>

    @if (!$pesan_error)
        <div class="alert-sukses">
            <b>Peminjaman Berhasil Diproses!</b><br>
            Sisa Stok Buku di Perpustakaan: <b>{{ $sisa_stok }} Eksemplar</b>
        </div>
    @endif

    <a href="{{ url('/perpus-qa') }}" class="btn">&laquo; Kembali ke Panel Katalog E-Perpustakaan</a>
</div>
</body>
</html>