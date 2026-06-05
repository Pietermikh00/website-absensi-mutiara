# Catatan Perubahan — Website Absensi PT Mutiara Jaya Express

> Salinan ini adalah versi **hasil revisi** dari project asli `absensi-mutiara-main`.
> Folder asli dibiarkan apa adanya. Dokumen ini mencatat **semua perubahan** yang dilakukan
> terhadap aplikasi aslinya.

---

## 0. Setup & Perbaikan Awal
- **Runtime**: dijalankan lokal dengan **PHP 8.3** + **SQLite** (default project). Aset di-build via Vite (Tailwind v4).
- **Perbaikan bug seeder**: `database/seeders/DatabaseSeeder.php` — pemanggilan `UsersTableSeeder` yang keliru berada **di dalam** loop `foreach` (menyebabkan `FOREIGN KEY constraint failed`) dipindah ke **luar** loop.

## 1. Halaman Login
- Menghapus checkbox **"Ingat saya"**.
- Menghapus filter login `status = aktif` (semua akun bisa login; konsep status karyawan dihapus).
- Menambah tanda **bintang merah (\*)** pada field wajib: Nomor Telepon, Password.
- Login memakai **Nomor Telepon + Password** (bukan email).

## 2. Sisi Karyawan
### Beranda
- Menghapus **foto profil** pada kartu profil.
- Teks kartu profil **rata kiri** dan **semua berwarna putih**.

### Absensi
- Menghapus fitur **Overtime** (tombol, modal, route, logika controller).
- Menghapus seksi **Notes/Catatan** (form, JS, route `attendance.notes`, method `updateNotes`).
- Tombol **CLOCK IN** diubah dari hitam → **krem** (`#F6E3B0`) dengan ikon maroon; ikon (jam masuk/keluar, tanggal, clock out, selesai) dibuat konsisten (kotak krem + glyph maroon).
- **Baru**: teks **"Jarak dari Kantor"** di bawah tombol — menampilkan jarak karyawan ke kantornya dalam **meter** + status dalam/luar radius.
- **Logika ping GPS**: berjalan **setiap 2 detik** dan **hanya selama halaman Absensi terbuka** (otomatis berhenti saat pindah halaman). Jika karyawan tidak punya kantor → tampil "bebas absen dari mana saja".
- Logika clock-in/out disederhanakan: tidak lagi memberi label status (hadir/terlambat) dan tidak memakai shift.

### Izin / Cuti
- Fungsi tidak diubah.
- Menambah bintang merah (\*) pada field wajib form ajukan izin: Jenis Pengajuan, Mulai Tanggal, Sampai Tanggal, Alasan Pengajuan.

### Profil
- Menghapus **foto** + fitur crop.
- Kartu **Informasi Pribadi dijadikan read-only** (hanya bisa dilihat, tidak bisa diedit karyawan).
- Kartu **Keamanan (ganti password)** tetap berfungsi; field wajib diberi bintang merah (\*).

## 3. Sisi Admin
### Dashboard
- Menghapus: **Ringkasan Izin Hari Ini**, **Grafik Kehadiran Bulanan**, kartu **Izin/Cuti Hari Ini**, serta tile **Posisi** & **Shift**.
- Kartu statistik kini: **Hadir Hari Ini**, **Total Karyawan**, **Izin Menunggu** (3 kartu).
- Header **di-center**; grid kartu disesuaikan jumlahnya (4 quick-action, 3 statistik) agar seimbang.

### Manajemen Karyawan
- Form tambah/edit: menghapus **Shift** & **Status**; field **Posisi diketik manual** (bukan dropdown).
- Tabel daftar karyawan: menghapus kolom **Shift** & **Status**.
- Halaman detail karyawan: menghapus **Shift** & **Status**.
- Field wajib (Nama Lengkap, Nomor Telepon, Password) diberi bintang merah (\*).

### Modul Posisi & Shift — DIHAPUS TOTAL
- Route, controller (`AdminPositionController`, `AdminShiftController`), view, dan menu navigasi dihapus seluruhnya.

### Monitor Absensi
- Menghapus kartu **Informasi Lokasi Kantor**.
- Menghapus kolom **Shift, Status Hari Ini, Notes, Overtime, Deskripsi** (sisa: Nama, Posisi, Jam Masuk, Lokasi/Foto Masuk, Jam Keluar, Lokasi/Foto Keluar).

### Laporan
- Hanya menampilkan fitur **Export Excel** (tabel data, filter, dan tombol PDF dihapus).
- Halaman dibuat **kartu terpusat**: ikon, periode, **preview kolom isi Excel**, dan **tombol Export besar** (tidak kosong, tanpa menambah CRUD/statistik).
- Kolom Excel disederhanakan: **Tanggal, Nama, Posisi, Jam Masuk, Jam Keluar** + rekap izin/cuti.

### Pengaturan
- Field wajib lokasi kantor (Nama Kantor, Latitude, Longitude, Radius) diberi bintang merah (\*).

## 4. Penghapusan Fitur Global (UI + Logika)
Dihapus dari seluruh aplikasi: **Shift, Status (absensi & karyawan), Overtime, Deskripsi (keterangan), Notes**.
- Kolom database (`shift_id`, `status`, `keterangan`, `notes`) **dibiarkan ada** namun tidak lagi dipakai di kode/UI (menghindari migrasi berisiko).
- Status izin/cuti (approved/pending/rejected) **tetap** karena itu konsep persetujuan, bukan field yang dihapus.

## 5. Tema Warna
| Peran | Lama | Baru |
|---|---|---|
| Maroon utama | `#D61600` → `#800000` | **`#8B1A1A`** |
| Maroon gelap (hover) | `#b01200`/`#5C0000` | **`#6B1010`** |
| Kotak ikon | putih pucat | **`#F6E3B0`** (krem) |
| Glyph ikon | emas | **`#8B1A1A`** (maroon) |

- Background putih/abu muda (sesuai referensi).
- **Tabel** diberi **garis penuh per sel** (`resources/css/app.css`).

## 6. Dokumen & Data
- **SRS**: `docs/SRS.md`, `docs/SRS.html`, `docs/SRS.doc` — Software Requirements Specification (dipisah Umum / Sisi Admin / Sisi Karyawan).
- **Data dummy** (`database/seeders/DummyDataSeeder.php`): 12 karyawan + ~340 record riwayat absensi (20 hari kerja) + 15 pengajuan izin. Foto absensi memakai **gambar hitam** (`storage/app/public/absensi/black.jpg`).

---

## Cara Menjalankan Salinan Ini
```powershell
cd C:\Users\User\Downloads\Website-Absensi-Mutiara-Revisi
php artisan serve --port=8000
```
Lalu buka http://127.0.0.1:8000

**Login:**
- Admin → HP `081234567890`, password `password`
- Karyawan → HP `082123457512`, password `password`

> Catatan: `node_modules` tidak disertakan (aset frontend sudah ter-build di `public/build`, jadi aplikasi tetap jalan). Jika ingin membangun ulang aset: `npm install` lalu `npm run build`.
