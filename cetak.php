<?php
include "koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM calon_siswa ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Bukti Pendaftaran</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #e3f2fd;
      padding: 40px;
    }
    .bukti {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 8px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #1565c0;
    }
    p {
      font-size: 16px;
    }
    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #1976d2;
      color: white;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      cursor: pointer;
    }
    .btn:hover {
      background-color: #0d47a1;
    }
  </style>
</head>
<body>
  <div class="bukti">
    <h2>Bukti Pendaftaran</h2>
    <p><strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
    <p><strong>Alamat:</strong> <?= htmlspecialchars($data['alamat']) ?></p>
    <button class="btn" onclick="window.print()">Cetak Bukti</button>
    <a href="index.php" class="btn">Kembali ke Beranda</a>
  </div>
</body>
</html>