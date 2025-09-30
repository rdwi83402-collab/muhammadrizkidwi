<?php
include "config.php";

// Ambil data anggota untuk pilihan dropdown
$anggota = mysqli_query($conn, "SELECT * FROM nama_anggota");

if (isset($_POST['simpan'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_relasi  = $_POST['id_relasi'];
    $tipe       = $_POST['tipe_relasi'];

    $sql = "INSERT INTO tabel_relasi (id_anggota, id_relasi, tipe_relasi) 
            VALUES ('$id_anggota', '$id_relasi', '$tipe')";

    if (mysqli_query($conn, $sql)) {
        $msg = "✅ Relasi berhasil disimpan!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Relasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4>Tambah Relasi Keluarga</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Anggota</label>
                    <select name="id_anggota" class="form-select" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php while ($row = mysqli_fetch_assoc($anggota)) { ?>
                            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nama']) ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Relasi Dengan</label>
                    <select name="id_relasi" class="form-select" required>
                        <option value="">-- Pilih Relasi Dengan --</option>
                        <?php
                        $anggota2 = mysqli_query($conn, "SELECT * FROM nama_anggota");
                        while ($row2 = mysqli_fetch_assoc($anggota2)) { ?>
                            <option value="<?= $row2['id'] ?>"><?= htmlspecialchars($row2['nama']) ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipe Relasi</label>
                    <select name="tipe_relasi" class="form-select" required>
                        <option value="ayah">Ayah</option>
                        <option value="ibu">Ibu</option>
                        <option value="anak">Anak</option>
                        <option value="pasangan">Pasangan</option>
                    </select>
                </div>

                <button type="submit" name="simpan" class="btn btn-success">💾 Simpan Relasi</button>
                <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
