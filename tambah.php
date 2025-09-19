<?php
include "koneksi.php";
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $tgl = $_POST['tanggal'];
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    $ket = $_POST['keterangan'];

    mysqli_query($koneksi, "INSERT INTO lembur (nama_pegawai,tanggal,jam_mulai,jam_selesai,keterangan) 
    VALUES('$nama','$tgl','$mulai','$selesai','$ket')");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Lembur</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to bottom, navy, white);
            padding: 20px;
        }
        .form-box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            width: 400px;
            margin: auto;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid navy;
            border-radius: 8px;
        }
        button {
            background: navy;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Tambah Data Lembur</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama Pegawai" required>
        <input type="date" name="tanggal" required>
        <input type="time" name="jam_mulai" required>
        <input type="time" name="jam_selesai" required>
        <textarea name="keterangan" placeholder="Keterangan"></textarea>
        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>
</body>
</html>
