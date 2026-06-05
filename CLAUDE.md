# CLAUDE.md — Website Absensi PT Mutiara Jaya Express (versi revisi)

> Panduan untuk Claude Code. Baca ini dulu sebelum mengerjakan apa pun. Tujuannya: kamu bisa
> langsung setup & jalan tanpa menebak-nebak.

## Apa ini
Aplikasi web **absensi karyawan** (Laravel 11 + SQLite + Vite/Tailwind v4). Dua peran:
- **Admin** — dashboard, manajemen karyawan, monitor absensi, laporan (Export Excel), pengaturan lokasi kantor.
- **Karyawan** — beranda, absensi (Clock In/Out berbasis GPS + jarak ke kantor), ajukan izin/cuti, profil.

Ini **salinan hasil revisi** dari project asli. Semua perubahan tercatat di `CATATAN-PERUBAHAN.md`.
Spesifikasi fitur ada di `docs/SRS.md` (dipisah: Umum / Sisi Admin / Sisi Karyawan).

## Stack & versi
- PHP **8.2+** (dikembangkan di 8.3). Repo menyertakan `php.ini` dengan ekstensi wajib aktif
  (`sqlite3, pdo_sqlite, mbstring, openssl, curl, gd, fileinfo, zip, intl`).
- Laravel 11.47, database **SQLite** (default, tanpa server DB).
- Frontend: Vite 7 + Tailwind CSS v4 (pakai arbitrary hex, mis. `bg-[#8B1A1A]`).

## Setup pertama kali (di laptop baru)
Jalankan dari root project. Butuh: `php` (8.2+), `composer`, `node`/`npm` di PATH.

```bash
composer install
cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php -c php.ini artisan key:generate
php -c php.ini artisan migrate --seed       # buat tabel + akun admin/karyawan dasar
php -c php.ini artisan db:seed --class=DummyDataSeeder --force   # 12 karyawan + ~340 riwayat absen + izin dummy
php -c php.ini artisan storage:link          # supaya foto absensi tampil
npm install
npm run build
```

Ringkasnya `composer setup` sudah mengerjakan sebagian langkah (install, .env, key, migrate, npm build),
**tapi belum** menjalankan `DummyDataSeeder` dan `storage:link` — jalankan dua itu manual seperti di atas.

> Catatan PATH PHP: kalau `php` tidak ada di PATH, panggil pakai path absolut. Selalu sertakan
> `-c php.ini` agar ekstensi (sqlite, gd, dll.) ikut termuat.

## Menjalankan
```bash
php -c php.ini artisan serve --port=8000
```
Buka http://127.0.0.1:8000

**Akun login (HP + password):**
- Admin → `081234567890` / `password`
- Karyawan → `082123457512` / `password`
- Karyawan dummy lain → `081300000001` … `081300000012` / `password`

> Login pakai **Nomor Telepon + Password** (bukan email).

## Verify command (WAJIB sebelum bilang "selesai")
```bash
php -c php.ini artisan test
```
Setelah ubah Blade/CSS: `php -c php.ini artisan view:clear` lalu `npm run build`.
Kalau ada error "view variable tidak terdefinisi", jalankan `php -c php.ini artisan optimize:clear`.

## Peta kode (yang sering disentuh)
- Rute: `routes/web.php`
- Controller admin: `app/Http/Controllers/Admin/` — karyawan: `app/Http/Controllers/Karyawan/`
- View: `resources/views/{admin,karyawan,auth,layouts}/`
- Tema warna & util CSS: `resources/css/app.css` (maroon `#8B1A1A`, hover `#6B1010`, krem ikon `#F6E3B0`)
- Seeder dummy: `database/seeders/DummyDataSeeder.php`

## Aturan penting project ini (jangan dilanggar)
- **Fitur yang sudah DIHAPUS — jangan dihidupkan lagi:** Shift, Status (absensi & karyawan),
  Overtime, Deskripsi/Keterangan, Notes, modul Posisi & Shift, foto profil karyawan.
  Kolom DB lama (`shift_id`, `status`, `keterangan`, `notes`) sengaja **dibiarkan ada tapi tidak dipakai** —
  jangan menambah migrasi yang menghapusnya (berisiko), cukup abaikan di kode/UI.
- **Tema:** hanya maroon `#8B1A1A` / krem `#F6E3B0` / putih. Hindari merah terang lama (`#D61600`).
- **Tailwind v4:** arbitrary color WAJIB pakai `#`, mis. `bg-[#8B1A1A]` (bukan `bg-[8B1A1A]`).
- Field wajib di semua form diberi **bintang merah (\*)** di label.
- Jangan commit `.env` (sudah di-`.gitignore`). Jangan hardcode secret.

## Konteks lengkap
- `CATATAN-PERUBAHAN.md` — daftar lengkap semua perubahan dari versi asli.
- `docs/SRS.md` / `docs/SRS.html` — spesifikasi kebutuhan perangkat lunak.
