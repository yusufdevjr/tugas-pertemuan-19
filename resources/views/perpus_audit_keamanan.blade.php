<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Keamanan E-Perpustakaan (Anti-XSS &amp; Anti-SQLi)</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; padding: 24px; color: #1e293b; }
        .banner { max-width: 1100px; margin: 0 auto 20px; background: #1e3799; color: #fff; padding: 18px 24px; border-radius: 8px; }
        .grid { display: flex; gap: 20px; max-width: 1100px; margin: auto; flex-wrap: wrap; align-items: flex-start; }
        .card { flex: 1; min-width: 340px; background: #fff; padding: 22px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h3 { margin-top: 0; color: #1e3799; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
        input, select, textarea { width: 100%; padding: 9px; margin: 6px 0 12px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        button { background: #1e3799; color: #fff; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 9px; text-align: left; font-size: 14px; }
        th { background: #1e3799; color: #fff; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 14px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 14px; }
        .ulasan-item { background: #f8fafc; border: 1px solid #cbd5e1; padding: 12px; border-radius: 6px; margin-top: 10px; }
        .hint { font-size: 12px; color: #475569; background: #f1f5f9; padding: 8px; border-radius: 5px; margin-top: 12px; }
    </style>
</head>
<body>
<div class="banner">
    <h2 style="margin:0;">Audit Keamanan E-Perpustakaan Kampus (Mitigasi XSS &amp; SQL Injection)</h2>
    <p style="margin:5px 0 0; font-size:13px;">Penguji / Auditor: Ahmad Yusuf Syaifullah (231011400799)</p>
</div>

<div class="grid">
    <!-- PANEL 1: PENCARIAN KATALOG BUKU ANTI-SQL INJECTION -->
    <div class="card">
        <h3>1. Pencarian Katalog Buku (Eloquent Binding + Whitelist)</h3>
        <form method="GET" action="{{ url('/perpus-keamanan') }}">
            <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari Kode / Judul Buku...">
            <select name="sort">
                <option value="kode_buku" {{ $sort === 'kode_buku' ? 'selected' : '' }}>Urutkan: Kode Buku</option>
                <option value="judul_buku" {{ $sort === 'judul_buku' ? 'selected' : '' }}>Urutkan: Judul Buku</option>
                <option value="stok" {{ $sort === 'stok' ? 'selected' : '' }}>Urutkan: Jumlah Stok</option>
            </select>
            <button type="submit">Cari Koleksi</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarBuku as $buku)
                    <tr>
                        <td><b>{{ $buku->kode_buku }}</b></td>
                        <td>{{ $buku->judul_buku }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->stok }} Eks</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Koleksi tidak ditemukan (Payload SQL Injection berhasil ditangkal).</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="hint">
            <b>Payload Uji SQLi:</b> Masukkan <code>' OR '1'='1</code> atau <code>' UNION SELECT 1,2,3 --</code> pada kotak pencarian di atas.
        </div>
    </div>

    <!-- PANEL 2: ULASAN BUKU ANTI-XSS & CSRF -->
    <div class="card">
        <h3>2. Forum Ulasan Pembaca (Blade Auto-Escaping &amp; @csrf)</h3>

        @if (session('sukses'))
            <div class="alert-ok">{{ session('sukses') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err">
                @foreach ($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ url('/perpus-keamanan/ulasan') }}">
            @csrf
            <input type="text" name="nama_pembaca" value="{{ old('nama_pembaca') }}" placeholder="Nama Pembaca" required>
            <input type="text" name="judul_buku_diulas" value="{{ old('judul_buku_diulas') }}" placeholder="Judul Buku yang Diulas" required>
            <textarea name="isi_ulasan" rows="3" placeholder="Tulis ulasan atau uji payload XSS..." required>{{ old('isi_ulasan') }}</textarea>
            <button type="submit">Kirim Ulasan</button>
        </form>

        <div class="hint">
            <b>Payload Uji XSS:</b> Masukkan <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code> atau <code>&lt;img src=x onerror=alert(1)&gt;</code>.
        </div>

        @foreach ($daftarUlasan as $ulasan)
            <div class="ulasan-item">
                <b>{{ $ulasan->nama_pembaca }}</b> — <i>{{ $ulasan->judul_buku_diulas }}</i><br>
                <span>{{ $ulasan->isi_ulasan }}</span>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>