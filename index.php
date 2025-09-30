<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Silsilah Keluarga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .app-title {
            font-weight: bold;
            font-size: 2.2rem;
            color: #0d6efd;
        }
        .app-subtitle {
            font-size: 1.1rem;
            color: #6c757d;
        }
        .card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
        }
        .icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .btn-custom {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 18px;
        }
    </style>
</head>
<body>

<div class="container text-center mt-5">
    <h1 class="app-title">🌳 Aplikasi Silsilah Keluarga</h1>
    <p class="app-subtitle">Kelola anggota keluarga dan hubungan dengan mudah</p>

    <div class="row justify-content-center mt-4">
        <!-- Tambah Anggota -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-4">
                <div class="icon text-primary">👤</div>
                <h5 class="fw-bold">Tambah Anggota</h5>
                <p class="text-muted">Masukkan data anggota keluarga baru.</p>
                <a href="tambah_anggota.php" class="btn btn-primary btn-custom">➕ Buka</a>
            </div>
        </div>

        <!-- Tambah Relasi -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-4">
                <div class="icon text-warning">🔗</div>
                <h5 class="fw-bold">Tambah Relasi</h5>
                <p class="text-muted">Atur hubungan antar anggota keluarga.</p>
                <a href="tambah_relasi.php" class="btn btn-warning btn-custom">🔧 Buka</a>
            </div>
        </div>

        <!-- Lihat Silsilah -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-4">
                <div class="icon text-success">📜</div>
                <h5 class="fw-bold">Lihat Silsilah</h5>
                <p class="text-muted">Lihat daftar relasi anggota keluarga.</p>
                <a href="lihat_silsilah.php" class="btn btn-success btn-custom">👀 Buka</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
