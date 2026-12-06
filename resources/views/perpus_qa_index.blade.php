<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengujian QA & Error Handling E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; padding: 30px; }
        .container { max-width: 920px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #1e3799; margin-top: 0; border-bottom: 2px solid #1e3799; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #1e3799; color: white; }
        .btn { padding: 6px 12px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 4px; display: inline-block; }
        .btn-warn { background: #e67e22; }
        .btn-debug { background: #8e44ad; }
    </style>
</head>
<body>
<div class="container">
    <h2>Panel Simulasi QA, Error Handling & Debugging E-Perpustakaan</h2>
    <p>Pilih skenario pengujian transaksi peminjaman buku pada tabel berikut:</p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Skenario Uji Coba</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftar_buku as $kode => $item)
            <tr>
                <td><b>{{ $kode }}</b></td>
                <td>{{ $item['judul'] }}</td>
                <td>{{ $item['penulis'] }}</td>
                <td>{{ $item['stok'] }} Eks</td>
                <td>
                    <a href="{{ url('/perpus-qa/pinjam/' . $kode . '?jumlah=1') }}" class="btn">Pinjam Normal (1)</a>
                    <a href="{{ url('/perpus-qa/pinjam/' . $kode . '?jumlah=10') }}" class="btn btn-warn">Uji Over-Stok (10)</a>
                    <a href="{{ url('/perpus-qa/pinjam/' . $kode . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 20px; font-size: 14px;">
        <b>Uji Error 404 (Negative Test):</b> <a href="{{ url('/perpus-qa/pinjam/BK-999') }}">Klik di sini untuk mengakses Kode Buku tidak terdaftar (BK-999)</a>
    </p>
</div>
</body>
</html>