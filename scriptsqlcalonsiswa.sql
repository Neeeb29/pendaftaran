CREATE DATABASE IF NOT EXISTS db_pendaftaran;
USE db_pendaftaran;

CREATE TABLE calon_siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  alamat TEXT,
  jenis_kelamin VARCHAR(20),
  agama VARCHAR(50),
  asal_sekolah VARCHAR(100)
);