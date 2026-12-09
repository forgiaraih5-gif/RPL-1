-- Mengimpor file ini akan MERESET database lapor_kampus. Seluruh data adalah simulasi.
DROP DATABASE IF EXISTS lapor_kampus;
CREATE DATABASE lapor_kampus CHARACTER SET utf8mb4;
USE lapor_kampus;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'mahasiswa'
);
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(60) NOT NULL UNIQUE
);
CREATE TABLE pengaduan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kategori_id INT NOT NULL,
  judul VARCHAR(120) NOT NULL,
  lokasi VARCHAR(100) NOT NULL,
  deskripsi TEXT NOT NULL,
  prioritas VARCHAR(10) NOT NULL DEFAULT 'sedang',
  status VARCHAR(10) NOT NULL DEFAULT 'dikirim',
  foto VARCHAR(100) NULL,
  rating INT NULL,
  dibuat DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);
CREATE TABLE tanggapan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pengaduan_id INT NOT NULL,
  user_id INT NOT NULL,
  isi TEXT NOT NULL,
  status VARCHAR(10) NULL,
  dibuat DATETIME NOT NULL,
  FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE dukungan (
  pengaduan_id INT NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (pengaduan_id, user_id),
  FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE notifikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  pengaduan_id INT NOT NULL,
  pesan VARCHAR(200) NOT NULL,
  dibaca INT NOT NULL DEFAULT 0,
  dibuat DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE
);

INSERT INTO users (id, nama, username, password, role) VALUES
(1, 'Admin Sarpras', 'admin', '$2y$10$k2v0mumdCBJ1eOXULXiL7.vU9iRD4mXfYvLZwDsuzIYkEefZ84HG6', 'admin'),
(2, 'Mahasiswa Contoh', 'mahasiswa', '$2y$10$hSV8KJPn61vwPPfFF.GSJOpiqLz0prhEiH1j1l.ZmNmfS/fcOaoNC', 'mahasiswa');
INSERT INTO kategori (id, nama) VALUES (1,'Kelistrikan'),(2,'Jaringan & WiFi'),(3,'Ruang Kelas'),(4,'Toilet & Air'),(5,'Lainnya');
INSERT INTO pengaduan (id,user_id,kategori_id,judul,lokasi,deskripsi,prioritas,status,dibuat) VALUES
(1,2,2,'WiFi sering terputus','Gedung A lantai 2','Koneksi WiFi terputus setiap beberapa menit saat jam kuliah.','tinggi','dikirim','2026-11-30 09:15:00'),
(2,2,3,'Proyektor buram','Ruang A.201','Tampilan proyektor buram sehingga materi sulit dibaca.','sedang','diproses','2026-11-28 10:00:00'),
(3,2,4,'Keran air bocor','Toilet lantai 1','Keran terus menetes walaupun sudah ditutup rapat.','rendah','selesai','2026-11-20 14:30:00'),
(4,2,1,'Stop kontak rusak','Lab Komputer','Stop kontak dekat pintu longgar dan tidak mengalirkan listrik.','tinggi','dikirim','2026-12-01 08:45:00');
