<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM lembur");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Lembur</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to bottom, navy, white);
            padding: 20px;
            color: navy;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        a {
            text-decoration: none;
            color: white;
            background: navy;
            padding: 8px 15px;
            border-radius: 8px;
            margin: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid navy;
            padding: 10px;
            text-align: center;
        }
        th {
            background: navy;
            color: white;
        }
        tr:nth-child(even) {
            background: #f4f8ff;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Lembur</h2>
    <a href="tambah.php">Tambah Data</a>
    <a href="logout.php">Logout</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Pegawai</th>
            <th>Tanggal</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
        <?php while($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?= $d['id_lembur'] ?></td>
            <td><?= $d['nama_pegawai'] ?></td>
            <td><?= $d['tanggal'] ?></td>
            <td><?= $d['jam_mulai'] ?></td>
            <td><?= $d['jam_selesai'] ?></td>
            <td><?= $d['keterangan'] ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id_lembur'] ?>">Edit</a>
                <a href="hapus.php?id=<?= $d['id_lembur'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
