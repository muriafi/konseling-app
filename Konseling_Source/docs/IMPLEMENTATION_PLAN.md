# Rencana Implementasi Project Konseling

## 1. Prinsip Arsitektur

Aplikasi dibuat dengan PHP dan MySQL menggunakan pola MVC sederhana agar mudah dipelajari:

- `public/`: entry point aplikasi, file asset, dan `.htaccess`.
- `app/Controllers/`: menerima request, validasi input, memilih view.
- `app/Models/`: akses database dan query utama.
- `app/Views/`: template halaman.
- `app/Core/`: router, base controller, koneksi database, middleware auth.
- `config/`: konfigurasi database dan aplikasi.
- `database/`: dump skema dan data MySQL.

Contoh struktur awal:

```text
Konseling/
  app/
    Controllers/
      AuthController.php
      ClientDashboardController.php
      AppointmentController.php
      AdminDashboardController.php
      CounselorDashboardController.php
      CounselorController.php
      HolidayController.php
    Core/
      App.php
      Controller.php
      Database.php
      Middleware.php
      Session.php
    Models/
      User.php
      Counselor.php
      Appointment.php
      CounselingNote.php
      Holiday.php
      AppSetting.php
    Views/
      layouts/
      auth/
      client/
      admin/
      counselor/
  config/
    app.php
    database.php
  database/
    konseling.sql
  public/
    index.php
    assets/
```

## 2. Role dan Hak Akses

Role utama:

- `client`: registrasi, login, melihat dashboard, mengajukan jadwal, melihat catatan jika jadwal selesai.
- `admin`: approval jadwal, menolak pengajuan, setup hari libur, kelola master konselor.
- `counselor`: melihat jadwal sendiri, melihat detail klien yang dijadwalkan, mengisi catatan setelah waktu konseling lewat.

Middleware wajib:

- Belum login hanya boleh akses landing page, login, register.
- Client hanya masuk dashboard client.
- Admin hanya masuk dashboard admin.
- Counselor hanya masuk dashboard counselor.

## 3. Modul Implementasi

### Landing Page

Fitur:

- Informasi singkat layanan.
- Tombol login dan daftar.
- Email CS dari table `app_settings`, dipakai untuk bantuan lupa password.

Controller:

- `HomeController@index`

Model:

- `AppSetting`

### Auth

Fitur:

- Register client dengan `name`, `username`, `password`.
- Login semua role.
- Logout.
- Password disimpan menggunakan `password_hash()`.
- Login diverifikasi menggunakan `password_verify()`.

Controller:

- `AuthController@showLogin`
- `AuthController@login`
- `AuthController@showRegister`
- `AuthController@register`
- `AuthController@logout`

### Dashboard Client

Fitur:

- Menampilkan daftar jadwal milik client.
- Status yang tampil: `pending`, `active`, `rejected`, `completed`, `expired`, `cancelled`.
- Item status `completed` dapat dibuka untuk melihat catatan konseling.
- Jika tidak ada jadwal `pending` atau `active`, client dapat mengajukan jadwal baru.

Controller:

- `ClientDashboardController@index`
- `AppointmentController@create`
- `AppointmentController@store`
- `AppointmentController@show`

Aturan:

- Satu client hanya boleh punya satu jadwal `pending` atau `active`.
- Jadwal baru default 1 jam.
- Slot hanya tersedia pada hari kerja dan jam 08:00-16:00.
- Slot tidak tersedia jika masuk hari libur global atau hari libur konselor.
- Slot yang sudah dipakai oleh konselor tertentu dengan status `pending` atau `active` tidak bisa dipilih lagi.

### Dashboard Admin

Fitur:

- Melihat daftar pengajuan jadwal.
- Approve pengajuan.
- Reject pengajuan dengan catatan.
- Mengelola hari libur.
- Mengelola master konselor.

Controller:

- `AdminDashboardController@index`
- `AppointmentApprovalController@approve`
- `AppointmentApprovalController@reject`
- `HolidayController@index`
- `HolidayController@store`
- `HolidayController@destroy`
- `CounselorController@index`
- `CounselorController@store`
- `CounselorController@update`
- `CounselorController@deactivate`

Aturan:

- Saat approval, sistem cek ulang slot agar tidak bentrok.
- Jika valid, status menjadi `active`, `approved_by` dan `approved_at` diisi.
- Jika ditolak, status menjadi `rejected`, `rejected_by` dan `rejected_at` diisi.
- Semua perubahan penting dicatat ke `appointment_logs`.

### Dashboard Counselor

Fitur:

- Menampilkan jadwal hari ini.
- Menampilkan konseling yang sudah lewat.
- Menampilkan konseling yang akan datang.
- Melihat detail client pada jadwalnya.
- Mengisi catatan konseling hanya setelah waktu jadwal lewat.
- Setelah catatan disimpan, appointment dapat diubah menjadi `completed`.

Controller:

- `CounselorDashboardController@index`
- `CounselorAppointmentController@show`
- `CounselingNoteController@store`
- `CounselingNoteController@update`

Aturan:

- Counselor hanya bisa melihat appointment yang assigned ke dirinya.
- Catatan hanya bisa dibuat untuk appointment milik counselor tersebut.
- Catatan hanya bisa dibuat ketika `appointment_date + end_time` sudah lewat.

## 4. Alur Status Jadwal

```text
pending -> active -> completed
pending -> rejected
active  -> expired
active  -> cancelled
```

Keterangan:

- `pending`: client sudah submit, menunggu admin.
- `active`: admin sudah approve, menunggu waktu konseling.
- `completed`: sesi selesai dan catatan konseling sudah tersedia.
- `rejected`: admin menolak, client boleh mengajukan jadwal baru.
- `expired`: jadwal aktif sudah lewat tapi belum diselesaikan.
- `cancelled`: dibatalkan oleh admin.

Status `expired` bisa diproses otomatis saat dashboard dibuka atau lewat job sederhana:

```sql
UPDATE appointments
SET status = 'expired'
WHERE status = 'active'
  AND TIMESTAMP(appointment_date, end_time) < NOW();
```

## 5. Query Penting

Slot kosong per konselor:

```sql
SELECT c.id, c.display_name
FROM counselors c
WHERE c.is_active = 1
  AND NOT EXISTS (
    SELECT 1
    FROM appointments a
    WHERE a.counselor_id = c.id
      AND a.appointment_date = :appointment_date
      AND a.start_time = :start_time
      AND a.end_time = :end_time
      AND a.status IN ('pending', 'active')
  )
  AND NOT EXISTS (
    SELECT 1
    FROM holidays h
    WHERE h.holiday_date = :appointment_date
      AND (h.counselor_id IS NULL OR h.counselor_id = c.id)
  );
```

Jadwal client yang masih terbuka:

```sql
SELECT *
FROM appointments
WHERE client_id = :client_id
  AND status IN ('pending', 'active')
LIMIT 1;
```

Dashboard counselor:

```sql
SELECT a.*, u.name AS client_name
FROM appointments a
JOIN users u ON u.id = a.client_id
WHERE a.counselor_id = :counselor_id
  AND a.status IN ('active', 'completed', 'expired')
ORDER BY a.appointment_date, a.start_time;
```

