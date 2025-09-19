<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM lembur WHERE id_lembur='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $tgl = $_POST['tanggal'];
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    $ket = $_POST['keterangan'];

    mysqli_query($koneksi, "UPDATE lembur SET nama_pegawai='$nama', tanggal='$tgl', jam_mulai='$mulai', jam_selesai='$selesai', keterangan='$ket' WHERE id_lembur='$id'");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Lembur</title>
    <style>
        body {font-family: Arial; background: linear-gradient(to bottom, navy, white); padding: 20px;}
        .form-box {background: white; padding: 20px; border-radius: 15px; width: 400px; margin: auto;}
        input, textarea {width: 100%; padding: 10px; margin: 8px 0; border: 1px solid navy; border-radius: 8px;}
        button {background: navy; color: white; border: none; padding: 10px 20px; border-radius: 10px;}
    </style>
</head>
<body>
<div class="form-box">
    <h2>Edit Data Lembur</h2>
    <form method="post">
        <input type="text" name="nama" value="<?= $d['nama_pegawai'] ?>" required>
        <input type="date" name="tanggal" value="<?= $d['tanggal'] ?>" required>
        <input type="time" name="jam_mulai" value="<?= $d['jam_mulai'] ?>" required>
        <input type="time" name="jam_selesai" value="<?= $d['jam_selesai'] ?>" required>
        <textarea name="keterangan"><?= $d['keterangan'] ?></textarea>
        <button type="submit" name="update">Update</button>
    </form>
</div>
</body>
</html>

