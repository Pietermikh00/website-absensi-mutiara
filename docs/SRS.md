# Software Requirements Specification (SRS)
## Sistem Absensi PT Mutiara Jaya Express

> Kebutuhan fungsional dipisahkan menurut **sisi pengguna**: Umum (dipakai admin & karyawan),
> Sisi Admin, dan Sisi Karyawan. Kode modul pada SRS-ID: `UMM` (umum), `ADM` (admin), `KRY` (karyawan).
> Daftar mencerminkan kondisi aplikasi saat ini — fitur yang sudah dihapus/diubah tidak dicantumkan.

---

## A. Logika Pembuatan SRS (cara membedah dari format tabel)

Format acuan punya 4 kolom: **No** (urut), **Fitur** (kategori), **SRS-ID** (kode unik untuk pelacakan,
pola `SRS-<KODE>-<NNN>`), dan **Keterangan** (pernyataan kebutuhan dengan pola
*"Aplikasi [memiliki/menampilkan/memungkinkan] … yang …"*).

Langkah: (1) tetapkan kode modul; (2) inventarisasi fitur nyata dari route/controller/view;
(3) pecah jadi requirement atomik & dapat diuji (1 kemampuan = 1 baris); (4) kelompokkan;
(5) tulis Keterangan sesuai pola; (6) beri SRS-ID berurutan; (7) buang fitur yang dihapus,
sesuaikan yang diubah ke keadaan terbaru.

**Dikecualikan** (tidak ada / sudah dihapus): registrasi mandiri, *reset password*, autentikasi *email*,
"Ingat saya", *overtime*, modul Posisi & Shift, unggah foto profil, edit data pribadi oleh karyawan,
grafik & ringkasan izin di *dashboard*, kartu lokasi kantor di Monitor, dan ekspor laporan PDF.

---

## B.1 Umum (Admin & Karyawan)

| No | Fitur | SRS-ID | Keterangan |
|----|-------|--------|------------|
| 1 | Autentikasi | SRS-UMM-001 | Aplikasi memiliki sistem autentikasi yang memungkinkan pengguna masuk menggunakan *nomor telepon* dan *password*. |
| 2 | Autentikasi | SRS-UMM-002 | Aplikasi membatasi proses masuk hanya untuk akun berstatus aktif dan mengarahkan pengguna sesuai perannya (*admin* atau karyawan). |
| 3 | Autentikasi | SRS-UMM-003 | Aplikasi memiliki sistem *logout* yang memungkinkan pengguna keluar dari aplikasi dan mengakhiri sesi. |

## B.2 Sisi Admin

| No | Fitur | SRS-ID | Keterangan |
|----|-------|--------|------------|
| 1 | Dashboard | SRS-ADM-001 | Aplikasi menampilkan *dashboard* admin berisi statistik kehadiran hari ini (hadir, terlambat, dan izin menunggu) yang diperbarui secara otomatis. |
| 2 | Manajemen Karyawan | SRS-ADM-002 | Aplikasi menampilkan daftar seluruh data karyawan kepada admin. |
| 3 | Manajemen Karyawan | SRS-ADM-003 | Aplikasi memungkinkan admin untuk menambah data karyawan dengan posisi yang diisi secara manual. |
| 4 | Manajemen Karyawan | SRS-ADM-004 | Aplikasi memungkinkan admin untuk menyunting data karyawan yang telah tersimpan. |
| 5 | Manajemen Karyawan | SRS-ADM-005 | Aplikasi menampilkan detail karyawan beserta sisa kuota cuti tahunannya. |
| 6 | Manajemen Karyawan | SRS-ADM-006 | Aplikasi memungkinkan admin untuk menghapus data karyawan. |
| 7 | Monitoring | SRS-ADM-007 | Aplikasi menampilkan monitor kehadiran *real-time* hari ini berisi status, jam masuk/keluar, foto, dan lokasi absensi karyawan. |
| 8 | Manajemen Izin/Cuti | SRS-ADM-008 | Aplikasi memungkinkan admin untuk menyetujui atau menolak pengajuan izin/cuti karyawan. |
| 9 | Manajemen Izin/Cuti | SRS-ADM-009 | Aplikasi memungkinkan admin untuk menyetujui atau menolak permintaan pembatalan izin/cuti. |
| 10 | Laporan | SRS-ADM-010 | Aplikasi memungkinkan admin untuk mengekspor laporan kehadiran dan rekap izin/cuti per periode dalam bentuk berkas *Excel*. |
| 11 | Pengaturan | SRS-ADM-011 | Aplikasi memungkinkan admin untuk mengelola lokasi kantor (tambah, sunting, hapus) beserta titik koordinat dan radius absensi. |

## B.3 Sisi Karyawan

| No | Fitur | SRS-ID | Keterangan |
|----|-------|--------|------------|
| 1 | Absensi | SRS-KRY-001 | Aplikasi memungkinkan karyawan untuk melakukan *clock in* dengan mengambil foto melalui kamera dan merekam lokasi GPS yang divalidasi terhadap radius kantor. |
| 2 | Absensi | SRS-KRY-002 | Aplikasi memungkinkan karyawan untuk melakukan *clock out* dengan mengambil foto dan merekam lokasi GPS. |
| 3 | Absensi | SRS-KRY-003 | Aplikasi memungkinkan karyawan untuk menambahkan catatan harian (*notes*) pada absensinya. |
| 4 | Riwayat Absensi | SRS-KRY-004 | Aplikasi menampilkan riwayat absensi karyawan yang dapat ditelusuri per bulan. |
| 5 | Riwayat Absensi | SRS-KRY-005 | Aplikasi memungkinkan karyawan untuk mengunduh slip kehadiran dalam bentuk berkas *Excel*. |
| 6 | Manajemen Izin/Cuti | SRS-KRY-006 | Aplikasi memungkinkan karyawan untuk mengajukan izin/cuti berbagai jenis disertai tanda tangan digital dan dokumen pendukung. |
| 7 | Manajemen Izin/Cuti | SRS-KRY-007 | Aplikasi menampilkan daftar dan status pengajuan izin/cuti milik karyawan. |
| 8 | Manajemen Izin/Cuti | SRS-KRY-008 | Aplikasi memungkinkan karyawan untuk membatalkan atau menghapus pengajuan izin/cuti. |
| 9 | Profil & Keamanan | SRS-KRY-009 | Aplikasi menampilkan informasi pribadi karyawan secara hanya-baca (*read-only*). |
| 10 | Profil & Keamanan | SRS-KRY-010 | Aplikasi memungkinkan karyawan untuk memperbarui *password* akunnya sendiri. |
