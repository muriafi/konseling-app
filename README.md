# Konseling

Aplikasi web untuk manajemen dan penjadwalan sesi konseling, menghubungkan **client**, **admin**, dan **counselor** dalam satu sistem.

## Fitur Utama

**Client**
- Registrasi & login
- Mengajukan jadwal konseling
- Melihat status pengajuan jadwal
- Melihat riwayat konseling
- Edit profil

**Admin**
- Approve / reject / cancel pengajuan jadwal
- Kelola data client
- Kelola data konselor (tambah, update, nonaktifkan)
- Kelola hari libur
- Melihat log aktivitas
- Membuat & mengelola laporan, export ke Excel dan PDF

**Counselor**
- Melihat jadwal konseling miliknya
- Melihat detail klien yang dijadwalkan
- Mengisi catatan konseling setelah sesi selesai

## Tech Stack

- **Backend**: PHP native (pola MVC sederhana)
- **Database**: MySQL
- **Local server**: MAMP / XAMPP

## Struktur Folder

```
Konseling/
  app/
    Controllers/   # Menerima request, validasi input, memilih view
    Models/        # Akses database dan query utama
    Views/         # Template halaman
    Core/          # Router, base controller, koneksi database, middleware
  config/          # Konfigurasi aplikasi & database
  database/        # File dump skema dan data MySQL
  public/          # Entry point aplikasi (index.php) dan asset
  routes/          # Definisi routing web
```

## Cara Instalasi

1. **Clone repository**
   ```
   git clone https://github.com/USERNAME/konseling-app.git
   ```

2. **Copy file environment**

   Salin `.env.example` menjadi `.env`, lalu sesuaikan dengan konfigurasi database di komputer kamu:
   ```
   DB_HOST=localhost
   DB_PORT=8889
   DB_SOCKET=/Applications/MAMP/tmp/mysql/mysql.sock
   DB_DATABASE=konseling_app
   DB_USERNAME=root
   DB_PASSWORD=root
   ```

3. **Import database**

   Buat database baru di MySQL, lalu import file `database/konseling.sql` ke dalamnya.

4. **Jalankan dengan MAMP / XAMPP**

   Arahkan document root ke folder `public/`, lalu akses melalui browser (misal `http://localhost:8888`).

## Author

Muhammad Rizqi Hafifi
