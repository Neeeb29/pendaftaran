<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pendaftaran</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #e0f7fa, #b2ebf2);
      padding: 40px;
      margin: 0;
    }
    .form-container {
      max-width: 600px;
      margin: auto;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #00796b;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #333;
    }
    input, textarea, select {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
    }
    textarea {
      resize: vertical;
    }
    .btn-submit {
      margin-top: 25px;
      background-color: #0097a7;
      color: white;
      padding: 14px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
    }
    .btn-submit:hover {
      background-color: #00796b;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Formulir Pendaftaran Calon Siswa</h2>
    <form action="proses-daftar.php" method="POST">
      <label for="nama">Nama Lengkap</label>
      <input type="text" name="nama" id="nama" required>

      <label for="alamat">Alamat</label>
      <textarea name="alamat" id="alamat" rows="3" required></textarea>

      <label for="jenis_kelamin">Jenis Kelamin</label>
      <select name="jenis_kelamin" id="jenis_kelamin" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>

      <label for="agama">Agama</label>
      <select name="agama" id="agama" required>
        <option value="">-- Pilih --</option>
        <option value="Islam">Islam</option>
        <option value="Kristen">Kristen</option>
        <option value="Katolik">Katolik</option>
        <option value="Hindu">Hindu</option>
        <option value="Buddha">Buddha</option>
        <option value="Konghucu">Konghucu</option>
      </select>

      <label for="asal_sekolah">Asal Sekolah</label>
      <input type="text" name="asal_sekolah" id="asal_sekolah" required>

      <button type="submit" class="btn-submit">Kirim Pendaftaran</button>
    </form>
  </div>
</body>
</html>