# Sistem Informasi Poliklinik

Aplikasi web **Sistem Informasi Manajemen Poliklinik** berbasis Laravel 10 dengan pembagian akses multi-role (**Admin**, **Dokter**, dan **Pasien**). Aplikasi ini mencakup manajemen poli, dokter, pasien, obat beserta pengelolaan stok, jadwal periksa, pendaftaran poli, antrian real-time, pemeriksaan & resep dokter, pembayaran, notifikasi, manajemen profil/ganti password, serta ekspor data ke format **Excel** dan **PDF** di seluruh role.

---

## Teknologi yang Digunakan

- **Backend:** PHP `^8.1`, Laravel `^10.10`
- **Database:** MySQL
- **Frontend:** Blade, Tailwind CSS `^4.3`, DaisyUI `^5.7`, Vite `^5.0`
- **Export Data:**
  - [Maatwebsite Laravel Excel](https://docs.laravel-excel.com/) (`maatwebsite/excel ^3.1`)
  - [Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf) (`barryvdh/laravel-dompdf`)
- **Testing:** PHPUnit `^10.1`

---

## Fitur Aplikasi Berdasarkan Role

### 1. Role Admin
- **Dashboard Admin**
- **Manajemen Poli:** CRUD data poli + Export Excel & PDF.
- **Manajemen Dokter:** CRUD data dokter beserta relasi poli + Export Excel & PDF.
- **Manajemen Pasien:** CRUD data pasien dengan pembuatan Nomor Rekam Medis (`no_rm`) otomatis + Export Excel & PDF.
- **Manajemen Obat:** CRUD data obat termasuk pengelolaan kolom **stok** dan **harga** + Export Excel & PDF.
- **Verifikasi Pembayaran:** Meninjau bukti pembayaran yang diunggah pasien dan mengonfirmasi status pembayaran menjadi `lunas` (mengirim notifikasi ke pasien) + Export Excel & PDF.

### 2. Role Dokter
- **Dashboard Dokter**
- **Jadwal Periksa:** CRUD jadwal praktik dokter lengkap dengan status (`aktif` / `tidak aktif`) + Export Excel & PDF.
- **Daftar Periksa Pasien:**
  - Melihat daftar antrian pasien yang mendaftar + Export Excel & PDF.
  - Melakukan pemeriksaan, mencatat diagnosis, dan meresepkan obat.
  - Validasi stok obat (menolak obat yang habis) serta otomatis mengurangi stok obat di dalam transaksi database dan memperbarui nomor antrian yang sedang dipanggil.
- **Riwayat Pasien:** Melihat daftar & detail pemeriksaan pasien yang pernah ditangani + Export Excel & PDF (daftar riwayat maupun detail hasil pemeriksaan).

### 3. Role Pasien
- **Dashboard Pasien:** Menampilkan **Antrian Saya Hari Ini** dan **Antrian Semua Poli (Real-Time)** melalui polling API.
- **Pendaftaran Poli:** Memilih poli dan jadwal aktif yang sesuai, mengisi keluhan, serta mendapatkan nomor antrian otomatis.
- **Riwayat Pendaftaran Poli:**
  - Menampilkan semua pendaftaran pasien yang login diurutkan dari yang terbaru (poli, dokter, jadwal, tanggal daftar, nomor antrian, status pemeriksaan).
  - Halaman **Detail** untuk pendaftaran yang sudah diperiksa (catatan dokter, daftar obat, total biaya).
  - Export Excel & PDF riwayat pendaftaran serta Export PDF detail hasil pemeriksaan.
- **Pembayaran:** Melihat daftar tagihan, mengunggah bukti pembayaran, serta Export Excel & PDF tagihan.

### 4. Fitur Umum (Admin, Dokter, Pasien)
- **Profile & Ganti Password (`/profile`):** Menampilkan informasi profil pengguna dan form ganti password (password lama, password baru, konfirmasi password baru) dengan pesan sukses dan pesan validasi per kolom.
- **Notifikasi (`/notifikasi`):** Pemberitahuan status pemeriksaan, unggahan bukti bayar, dan verifikasi pembayaran dengan fitur tandai dibaca.

---

## Struktur Database Utama

- `users`: Data akun pengguna (`admin`, `dokter`, `pasien`), relasi `id_poli` untuk dokter, serta `no_rm` untuk pasien.
- `poli`: Data poliklinik.
- `jadwal_periksa`: Jadwal praktik dokter (`hari`, `jam_mulai`, `jam_selesai`, `status`).
- `daftar_poli`: Pendaftaran pasien ke jadwal periksa (`keluhan`, `no_antrian`).
- `periksa`: Hasil pemeriksaan (`tgl_periksa`, `catatan`, `biaya_periksa`, `bukti_pembayaran`, `status_pembayaran`).
- `detail_periksa`: Relasi obat yang diresepkan pada setiap pemeriksaan.
- `obat`: Data obat (`nama_obat`, `kemasan`, `harga`, `stok`).
- `antrian_poli`: Status nomor antrian yang sedang dipanggil per poli.
- `notifications`: Tabel notifikasi Laravel.

---

## Cara Instalasi & Menjalankan Proyek

1. **Clone repository**
   ```bash
   git clone https://github.com/Hafif1010/project-poliklinik.git
   cd project-poliklinik
   ```

2. **Install dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database pada file `.env` (contoh: `DB_DATABASE=poliklinik_db`), dan pastikan database tersebut sudah dibuat di MySQL.

4. **Jalankan Migrasi, Seeder, & Storage Link**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```

5. **Build Aset Frontend & Jalankan Server**
   ```bash
   npm run build
   php artisan serve
   ```
   *(Opsional untuk mode development frontend: jalankan `npm run dev` pada terminal terpisah.)*

---

## Akun Default (Seeder)

Seeder bawaan ([UserSeeder.php](database/seeders/UserSeeder.php)) menyediakan akun berikut untuk pengujian awal:

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@gmail.com` | `admin` |
| Dokter | `dokter@gmail.com` | `dokter` |
| Pasien | `pasien@gmail.com` | `pasien` |

---

## Pengujian

Jalankan test suite dengan perintah:
```bash
php artisan test
```
