<?php
include "config.php";

$sql = "SELECT a.nama AS anggota, b.nama AS relasi, r.tipe_relasi 
        FROM tabel_relasi r
        JOIN nama_anggota a ON r.id_anggota = a.id
        JOIN nama_anggota b ON r.id_relasi = b.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lihat Silsilah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4>Daftar Relasi Keluarga</h4>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Anggota</th>
                        <th>Relasi Dengan</th>
                        <th>Tipe Relasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['anggota']) ?></td>
                            <td><?= htmlspecialchars($row['relasi']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['tipe_relasi']) ?></span></td>
                        </tr>
                    <?php } // <-- INI WAJIB ADA, MENUTUP while ?>
                </tbody>
            </table>
            <a href="tambah_anggota.php" class="btn btn-primary">Tambah Anggota</a>
            <a href="tambah_relasi.php" class="btn btn-warning">Tambah Relasi</a>
        </div>
    </div>
</div>

</body>
</html>
