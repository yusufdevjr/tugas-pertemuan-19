<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Koleksi Buku Tidak Ditemukan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; text-align: center; padding-top: 80px; color: #333; }
        .error-card { max-width: 520px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #1e3799; }
        h1 { font-size: 64px; margin: 0; color: #1e3799; }
        h3 { margin-top: 10px; color: #2c3e50; }
        p { color: #666; line-height: 1.6; }
        .pesan-khusus { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #1e3799; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; }
    </style>
</head>
<body>
<div class="error-card">
    <h1>404</h1>
    <h3>Koleksi Buku atau Halaman Tidak Ditemukan</h3>

    @if ($exception->getMessage())
        <div class="pesan-khusus">
            {{ $exception->getMessage() }}
        </div>
    @else
        <p>Halaman atau katalog buku E-Perpustakaan yang Anda cari tidak tersedia.</p>
    @endif

    <a href="{{ url('/perpus-qa') }}" class="btn">&laquo; Kembali ke Katalog E-Perpustakaan</a>
</div>
</body>
</html>