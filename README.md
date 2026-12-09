# LaporKampus - Sistem Pengaduan Fasilitas Kampus
PHP + MySQL tanpa framework.

## Menjalankan di Visual Studio Code (Windows + XAMPP)
1. File > Open Folder > `lapor-kampus`.
2. XAMPP Control Panel: Start **MySQL**.
3. Terminal > New Terminal, lalu import database:

       C:\xampp\mysql\bin\mysql.exe -u root -e "source database.sql"

4. Jalankan versi revisi:

       C:\xampp\php\php.exe -S localhost:8000 -t revisi

   Versi awal: ganti `revisi` menjadi `awal`. Import ulang database saat berpindah versi.
5. Buka http://localhost:8000

Akun simulasi: `admin` / `admin123`, `mahasiswa` / `mhs123`.

## Unit test
    C:\xampp\php\php.exe revisi/tests/run.php
Jika muncul "could not find driver", aktifkan `extension=pdo_sqlite` di `C:\xampp\php\php.ini`.

## Fitur versi revisi
Daftar dan login, dashboard statistik, buat laporan dengan foto, pencarian, filter, urutan,
paginasi, detail dengan riwayat, tanggapan, dukungan, notifikasi, penilaian, hapus laporan,
kelola kategori (admin), ekspor CSV, ganti password, mode gelap, tampilan HP, cetak.

## Perbandingan untuk laporan
| Versi awal | Versi revisi |
|---|---|
| Form kosong / terlalu pendek diterima | Divalidasi |
| Status bisa diubah bebas (selesai kembali ke dikirim) | Alur status dibatasi |
| Tanpa pencarian dan filter | Ada |
| Tanpa token CSRF | Ada |
| Logika bercampur tampilan | Dipisah ke `src/` |

## Bahan perancangan
- Aktor: Mahasiswa, Admin.
- Tabel: users, kategori, pengaduan, tanggapan, dukungan, notifikasi.
- Status: dikirim -> diproses -> selesai; dikirim/diproses -> ditolak.
- Class: Database, Validator, PengaduanRepository, PengaduanService, Notifikasi.
- Design pattern: Singleton (Database), Repository (PengaduanRepository).
- SOLID: SRP pada class di `src/`; dependency injection lewat constructor
  (belum DIP penuh karena belum memakai interface).
- White-box: `Validator::pengaduan`, `PengaduanService::ubahStatus`.

## Keterbatasan
- Diuji dengan SQLite; wajib dicoba ulang di MySQL.
- Pembatasan percobaan login hanya per sesi browser.
- Tidak ada lupa password dan kelola pengguna.
- Persentase coverage belum diukur.
- `php -S` hanya untuk demo lokal; `.htaccess` hanya berlaku di Apache.
