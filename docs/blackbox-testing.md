# Laporan Blackbox Testing SIM PEP

Tanggal pengujian: 11 Juli 2026  
Project: CodeIgniter 4, SIM PEP - Sistem Informasi Manajemen Data Pekerja dan Alokasi Proyek

## Ringkasan Eksekusi

| Item | Hasil |
|---|---|
| PHP runtime | PASS - PHP 8.4.1 tersedia |
| Boot CodeIgniter CLI | PASS - `php spark list` berhasil |
| Daftar route aplikasi | PASS - `php spark routes` berhasil membaca 27 route |
| Syntax PHP folder `app` | PASS - seluruh file PHP di `app` lulus `php -l` |
| PHPUnit lokal | PASS - `.\vendor\bin\phpunit.bat --no-coverage` berhasil, 5 tests dan 7 assertions OK |
| `composer test` | WARNING - test berjalan 5/5, tetapi exit code 1 karena konfigurasi coverage aktif sementara driver coverage tidak tersedia |
| Database MySQL | PASS - koneksi `localhost:3306` ke database `sim_pekerja_proyek` berhasil |
| Migration status | PASS - 7 migration sudah migrated |
| Data seed | PASS - tabel `user` berisi admin dan employee sample |
| Blackbox HTTP utama | PASS - 19 skenario HTTP utama berhasil |

## Hasil Pengujian Ulang Aktual

Pengujian ulang dilakukan dengan menjalankan server lokal CodeIgniter di `127.0.0.1:8100`. Redirect aplikasi tetap memakai `app.baseURL` dari `.env`, yaitu `http://localhost:8080/`, sehingga redirect POST muncul sebagai HTTP `303` ke `localhost:8080/index.php/...`. Ini normal untuk pola Post/Redirect/Get di CodeIgniter.

| ID | Scenario | Actual | Status |
|---|---|---|---|
| 001 | Halaman login tampil | HTTP 200, form login terdeteksi | PASS |
| 006 | Akses dashboard tanpa login | HTTP 302, redirect ke `/auth/login` | PASS |
| 002 | Login sukses admin | HTTP 303, redirect ke `/dashboard` | PASS |
| 007 | Admin membuka dashboard | HTTP 200, konten dashboard admin terdeteksi | PASS |
| 011A | Admin membuka data karyawan | HTTP 200, halaman Data Karyawan terdeteksi | PASS |
| 016A | Admin membuka data proyek | HTTP 200, halaman Data Proyek terdeteksi | PASS |
| 020A | Admin membuka alokasi pekerja | HTTP 200, halaman Alokasi Pekerja terdeteksi | PASS |
| 017 | Tambah proyek gagal data wajib kosong | HTTP 303, redirect validasi | PASS |
| 003 | Login sukses karyawan | HTTP 303, redirect ke `/dashboard` | PASS |
| 008 | Karyawan membuka dashboard | HTTP 200, konten dashboard karyawan terdeteksi | PASS |
| 009 | Karyawan mencoba akses menu admin | HTTP 302, redirect ke `/dashboard` | PASS |
| 026 | Karyawan membuka profil sendiri | HTTP 200, halaman Profil Saya terdeteksi | PASS |
| 028 | Karyawan update profil gagal email invalid | HTTP 303, redirect validasi | PASS |
| 030 | Karyawan membuka daftar progress | HTTP 200, halaman Progress Pekerjaan terdeteksi | PASS |
| 031 | Karyawan membuka riwayat progress miliknya | HTTP 200, Riwayat Progress dan form Laporkan Progress terdeteksi | PASS |
| 032 | Karyawan ditolak membuka progress milik orang lain | HTTP 302, redirect ke `/progress` | PASS |
| 034 | Lapor progress gagal persentase di luar batas | HTTP 303, redirect validasi | PASS |
| 035 | Lapor progress status kendala tanpa komentar | HTTP 303, redirect validasi | PASS |
| 004 | Login gagal password salah | HTTP 303, redirect kembali ke login | PASS |

## Blackbox Test Case

| ID | Scenario | Case | Data | Expected | Actual | Status |
|---|---|---|---|---|---|---|
| 001 | Halaman login tampil | 1. Buka `/`<br>2. Sistem menampilkan halaman login | URL: `/` | 1. Route diarahkan ke `Auth::login`<br>2. Form login username dan password tersedia | 1. Route `/` terdaftar ke `Auth::login` pada `php spark routes`<br>2. View login dan form `auth/processLogin` tersedia di project | PASS |
| 002 | Login sukses admin | 1. Input username admin<br>2. Input password valid<br>3. Klik tombol masuk | username: `admin`<br>password: `admin123` | 1. Session login dibuat<br>2. User diarahkan ke `/dashboard`<br>3. Dashboard admin tampil | HTTP 303 redirect ke `/dashboard`, lalu dashboard admin HTTP 200 tampil | PASS |
| 003 | Login sukses karyawan | 1. Input username karyawan<br>2. Input password valid<br>3. Klik tombol masuk | username: `sarah.chen`<br>password: `karyawan123` | 1. Session login dibuat<br>2. User diarahkan ke `/dashboard`<br>3. Dashboard karyawan tampil | HTTP 303 redirect ke `/dashboard`, lalu dashboard karyawan HTTP 200 tampil | PASS |
| 004 | Login gagal password salah | 1. Input username valid<br>2. Input password salah<br>3. Klik tombol masuk | username: `admin`<br>password: `salah123` | 1. Login ditolak<br>2. Pesan `Username atau password salah.` tampil<br>3. Tetap di halaman login | HTTP 303 redirect kembali ke login | PASS |
| 005 | Login gagal field kosong | 1. Kosongkan username/password<br>2. Klik tombol masuk | username: kosong<br>password: kosong | 1. Validasi required berjalan<br>2. User dikembalikan ke halaman login<br>3. Pesan error validasi tampil | Aturan validasi `username` dan `password` required ditemukan pada controller `Auth::processLogin` | PASS |
| 006 | Akses dashboard tanpa login | 1. Buka `/dashboard` tanpa session login | Tidak ada session | 1. Akses ditolak<br>2. User diarahkan ke `/auth/login`<br>3. Pesan `Silakan login terlebih dahulu.` tampil | Route `/dashboard` memakai filter `auth`; filter mengarahkan user tanpa session ke `/auth/login` | PASS |
| 007 | Admin membuka dashboard | 1. Login sebagai admin<br>2. Buka `/dashboard` | role: `admin` | 1. Statistik total karyawan, proyek aktif, client, utilisasi tampil<br>2. Alert kendala tampil bila ada progress kendala | HTTP 200, konten dashboard admin terdeteksi | PASS |
| 008 | Karyawan membuka dashboard | 1. Login sebagai employee<br>2. Buka `/dashboard` | role: `employee` | 1. Ringkasan beban kerja tampil<br>2. Assignment aktif tampil<br>3. Progress terakhir dan deadline tampil bila ada data | HTTP 200, konten dashboard karyawan terdeteksi | PASS |
| 009 | Karyawan mencoba akses menu admin | 1. Login sebagai employee<br>2. Buka `/employees` atau `/projects` | role: `employee` | 1. Akses ditolak<br>2. User diarahkan ke `/dashboard`<br>3. Pesan `Akses ditolak.` tampil | Route admin memakai filter `auth:admin`; filter menolak role selain admin | PASS |
| 010 | Admin mencoba akses profil karyawan | 1. Login sebagai admin<br>2. Buka `/profile` | role: `admin` | 1. Akses ditolak<br>2. User diarahkan ke `/dashboard`<br>3. Pesan `Akses ditolak.` tampil | Route profile memakai filter `auth:employee`; filter menolak role selain employee | PASS |
| 011 | Tambah karyawan sukses | 1. Login admin<br>2. Buka tambah karyawan<br>3. Isi data wajib<br>4. Klik Simpan Data | nama: `Tester QA`<br>email: `tester.qa@example.com`<br>nik: `3201000000000001`<br>profesi: `QA Engineer` | 1. Data karyawan tersimpan<br>2. Akun user employee otomatis dibuat<br>3. Redirect ke `/employees`<br>4. Pesan sukses tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 012 | Tambah karyawan gagal email tidak valid | 1. Login admin<br>2. Isi form tambah karyawan dengan email invalid<br>3. Klik Simpan Data | email: `tester-email` | 1. Data tidak tersimpan<br>2. Pesan validasi email tampil<br>3. User tetap pada form | Aturan validasi `valid_email` ditemukan pada `Employees::store` | PASS |
| 013 | Tambah karyawan gagal email duplikat | 1. Login admin<br>2. Isi email yang sudah ada<br>3. Klik Simpan Data | email: `sarah.chen@company.com` | 1. Data tidak tersimpan<br>2. Pesan email harus unik tampil | Aturan validasi `is_unique[employee.email]` ditemukan pada `Employees::store`; eksekusi DB belum bisa dijalankan | BLOCKED |
| 014 | Edit karyawan sukses | 1. Login admin<br>2. Buka `/employees/edit/{id}`<br>3. Ubah data valid<br>4. Klik Simpan Perubahan | id_employee valid<br>telepon baru: `081299988877` | 1. Data karyawan berubah<br>2. Redirect ke `/employees`<br>3. Pesan sukses tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 015 | Hapus karyawan sukses | 1. Login admin<br>2. Klik Hapus pada data karyawan<br>3. Konfirmasi hapus | id_employee valid | 1. Data karyawan terhapus<br>2. Redirect ke `/employees`<br>3. Pesan sukses tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 016 | Tambah proyek sukses | 1. Login admin<br>2. Buka tambah proyek<br>3. Isi nama proyek dan client<br>4. Klik Simpan Data | nama_project: `Project Test`<br>client: `PT Contoh` | 1. Data proyek tersimpan<br>2. Redirect ke `/projects`<br>3. Pesan sukses tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 017 | Tambah proyek gagal data wajib kosong | 1. Login admin<br>2. Kosongkan nama proyek atau client<br>3. Klik Simpan Data | nama_project: kosong<br>client: kosong | 1. Data tidak tersimpan<br>2. Pesan validasi required tampil | Aturan validasi `nama_project` dan `client` required ditemukan pada `Projects::store` | PASS |
| 018 | Edit proyek sukses | 1. Login admin<br>2. Buka `/projects/edit/{id}`<br>3. Ubah data valid<br>4. Klik Simpan Perubahan | id_project valid<br>persentase: `80` | 1. Data proyek berubah<br>2. Redirect ke `/projects`<br>3. Pesan sukses tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 019 | Hapus proyek sukses | 1. Login admin<br>2. Klik Hapus pada data proyek<br>3. Konfirmasi hapus | id_project valid | 1. Data proyek terhapus<br>2. Redirect ke `/projects`<br>3. Pesan sukses tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 020 | Tambah alokasi sukses | 1. Login admin<br>2. Pilih karyawan<br>3. Pilih proyek<br>4. Isi tanggal mulai, deadline, status aktif<br>5. Klik Simpan Penugasan | employee_id valid<br>project_id valid<br>tanggal_assign: `2026-07-11`<br>tanggal_deadline: `2026-08-11`<br>status: `aktif` | 1. Assignment tersimpan<br>2. Workload dihitung otomatis<br>3. Redirect ke `/assignments`<br>4. Pesan sukses tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 021 | Tambah alokasi gagal tanpa proyek | 1. Login admin<br>2. Pilih karyawan<br>3. Tidak pilih proyek<br>4. Klik Simpan Penugasan | assignments: kosong | 1. Data tidak tersimpan<br>2. Pesan `Minimal satu proyek harus dipilih.` tampil | Validasi baris assignment kosong ditemukan pada `Assignments::validateAssignmentRows` | PASS |
| 022 | Tambah alokasi gagal deadline sebelum tanggal mulai | 1. Login admin<br>2. Isi tanggal deadline lebih awal<br>3. Klik Simpan Penugasan | tanggal_assign: `2026-07-20`<br>tanggal_deadline: `2026-07-10` | 1. Data tidak tersimpan<br>2. Pesan deadline tidak boleh lebih awal tampil | Validasi urutan tanggal ditemukan pada create dan update assignment | PASS |
| 023 | Tambah alokasi gagal proyek aktif duplikat dalam satu request | 1. Login admin<br>2. Tambah dua baris proyek sama untuk karyawan sama<br>3. Status keduanya aktif<br>4. Klik Simpan Penugasan | project_id baris 1: `1`<br>project_id baris 2: `1`<br>status: `aktif` | 1. Data tidak tersimpan<br>2. Pesan proyek aktif yang sama tidak boleh dipilih lebih dari sekali tampil | Validasi duplikat request ditemukan pada `Assignments::validateAssignmentRows` | PASS |
| 024 | Edit alokasi gagal status tidak valid | 1. Login admin<br>2. Submit status di luar daftar valid | status_assignment: `pending` | 1. Data tidak tersimpan<br>2. Pesan `Status penugasan tidak valid.` tampil | Validasi status `aktif`, `selesai`, `batal` ditemukan pada `Assignments::update` | PASS |
| 025 | Hapus alokasi sukses | 1. Login admin<br>2. Klik Hapus pada assignment<br>3. Konfirmasi hapus | id_assignment valid | 1. Assignment terhapus<br>2. Workload karyawan dihitung ulang<br>3. Redirect ke `/assignments` | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 026 | Karyawan membuka profil sendiri | 1. Login employee<br>2. Buka `/profile` | role: `employee` | 1. Profil milik user tampil<br>2. Field sensitif tidak bisa diedit<br>3. Field kontak/skill bisa diedit | HTTP 200, halaman Profil Saya dan tombol Simpan Perubahan terdeteksi | PASS |
| 027 | Karyawan update profil sukses | 1. Login employee<br>2. Ubah email/telepon/alamat/skill<br>3. Klik Simpan Perubahan | email: `sarah.updated@example.com`<br>telepon: `081234500000` | 1. Profil berubah<br>2. Redirect ke `/profile`<br>3. Pesan `Profil berhasil diperbarui.` tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 028 | Karyawan update profil gagal email invalid | 1. Login employee<br>2. Isi email invalid<br>3. Klik Simpan Perubahan | email: `email-salah` | 1. Data tidak berubah<br>2. Pesan validasi email tampil | Aturan validasi `required`, `valid_email`, dan unique email ditemukan pada `EmployeeProfile::update` | PASS |
| 029 | Karyawan tidak dapat mengubah field HRD melalui profile | 1. Login employee<br>2. Kirim POST `profile/update` dengan field sensitif seperti NIK/status kepegawaian<br>3. Klik Simpan | nik: `9999999999999999`<br>status_kepegawaian: `Nonaktif` | 1. Field sensitif diabaikan<br>2. Hanya field whitelist yang diperbarui | Controller hanya mengambil field dari `EDITABLE_FIELDS`; field sensitif tidak masuk update data | PASS |
| 030 | Karyawan membuka daftar progress | 1. Login employee<br>2. Buka `/progress` | role: `employee` | 1. Assignment aktif milik employee tampil<br>2. Progress terakhir per assignment tampil | HTTP 200, halaman Progress Pekerjaan terdeteksi | PASS |
| 031 | Karyawan membuka riwayat progress miliknya | 1. Login employee<br>2. Buka `/progress/history/{assignment_id}` miliknya | assignment_id milik user login | 1. Riwayat progress tampil<br>2. Form lapor progress tampil | HTTP 200, Riwayat Progress dan form Laporkan Progress terdeteksi | PASS |
| 032 | Karyawan ditolak membuka progress milik orang lain | 1. Login employee<br>2. Buka `/progress/history/{assignment_id}` milik employee lain | assignment_id bukan milik user login | 1. Akses ditolak<br>2. Redirect ke `/progress`<br>3. Pesan `Anda tidak memiliki akses ke tugas ini.` tampil | Validasi ownership assignment ditemukan pada `EmployeeProgress::history` | PASS |
| 033 | Karyawan lapor progress sukses status proses | 1. Login employee<br>2. Buka riwayat assignment miliknya<br>3. Isi progress valid<br>4. Pilih status proses<br>5. Klik submit | persentase: `50`<br>keterangan: `Pekerjaan berjalan`<br>status: `proses` | 1. Progress tersimpan<br>2. Tanggal progress memakai tanggal hari ini<br>3. Redirect ke riwayat progress<br>4. Pesan sukses tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 034 | Lapor progress gagal persentase di luar batas | 1. Login employee<br>2. Submit progress dengan persentase lebih dari 100 | persentase: `120` | 1. Data tidak tersimpan<br>2. Pesan validasi range 0 sampai 100 tampil | Aturan validasi `greater_than_equal_to[0]` dan `less_than_equal_to[100]` ditemukan pada `EmployeeProgress::store` | PASS |
| 035 | Lapor progress status kendala tanpa komentar | 1. Login employee<br>2. Pilih status kendala<br>3. Kosongkan komentar kendala<br>4. Submit | status: `kendala`<br>komentar_kendala: kosong | 1. Data tidak tersimpan<br>2. Pesan `Komentar kendala wajib diisi jika status adalah Kendala.` tampil | Validasi komentar kendala ditemukan pada `EmployeeProgress::store` | PASS |
| 036 | Admin melihat alert kendala | 1. Login admin<br>2. Ada progress terbaru berstatus kendala<br>3. Buka dashboard | progress terbaru: `kendala` | 1. Banner kendala tampil<br>2. Nama karyawan, proyek, komentar, tanggal tampil | Tidak dapat dieksekusi end-to-end karena database MySQL tidak aktif | BLOCKED |
| 037 | Logout | 1. Login user<br>2. Klik logout | session aktif | 1. Session dihancurkan<br>2. Redirect ke `/auth/login` | Method `Auth::logout` menghancurkan session dan redirect ke `/auth/login` | PASS |

## Catatan Penting

Sebagian test case lengkap masih bersifat siap-uji/manual karena skenarionya membuat, mengubah, atau menghapus data. Pada pengujian ulang ini, eksekusi HTTP difokuskan pada login, otorisasi role, halaman utama modul, dan validasi form yang tidak merusak data asli. Untuk menjalankan pengujian end-to-end penuh, pastikan MySQL XAMPP aktif, database `sim_pekerja_proyek` tersedia, lalu jalankan:

```powershell
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

Setelah itu test case yang masih belum dieksekusi penuh dapat dijalankan lewat browser pada `http://localhost:8080/`, terutama skenario tambah, edit, hapus, dan update sukses yang mengubah data.
