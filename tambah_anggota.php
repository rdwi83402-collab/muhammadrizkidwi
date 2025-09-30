<?php
include "config.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $tgl  = $_POST['tanggal_lahir'];
    $jk   = $_POST['jenis_kelamin'];

    $sql = "INSERT INTO nama_anggota (nama, tanggal_lahir, jenis_kelamin) 
            VALUES ('$nama', '$tgl', '$jk')";

    if (mysqli_query($conn, $sql)) {
        $msg = "✅ Data anggota berhasil disimpan!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Tambah Anggota Keluarga</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="laki-laki">Laki-laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                </div>
                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                <a href="lihat_silsilah.php" class="btn btn-secondary">Lihat Silsilah</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
