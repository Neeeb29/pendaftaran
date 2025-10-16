<?php
include "koneksi.php";

$nama          = $_POST['nama'];
$alamat        = $_POST['alamat'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$agama         = $_POST['agama'];
$asal_sekolah  = $_POST['asal_sekolah'];

$sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, asal_sekolah)
        VALUES ('$nama', '$alamat', '$jenis_kelamin', '$agama', '$asal_sekolah')";

if (mysqli_query($conn, $sql)) {
  echo "
  <!DOCTYPE html>
  <html lang='id'>
  <head>
    <meta charset='UTF-8'>
    <title>Pendaftaran Berhasil</title>
    <style>
      body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right, #e0f7fa, #b2ebf2);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
      }
      .container {
        background-color: #ffffff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        text-align: center;
        max-width: 500px;
      }
      h2 {
        color: #00796b;
        margin-bottom: 10px;
      }
      p {
        font-size: 16px;
        color: #555;
        margin-bottom: 30px;
      }
      .btn {
        display: inline-block;
        margin: 10px;
        padding: 12px 24px;
        background-color: #0097a7;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        text-decoration: none;
        cursor: pointer;
      }
      .btn:hover {
        background-color: #00796b;
      }
    </style>
  </head>
  <body>
    <div class='container'>
      <h2>Pendaftaran Berhasil!</h2>
      <p>Terima kasih, data Anda telah disimpan.</p>
      <a href='form-daftar.php' class='btn'>Kembali ke Formulir</a>
      <a href='index.php' class='btn'>Kembali ke Beranda</a>
    </div>
  </body>
  </html>
  ";
} else {
  echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>