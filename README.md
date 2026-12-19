# The Emerald Sovereign — Hotel Booking System

Aplikasi web pemesanan hotel mewah (**The Emerald Sovereign**) yang dibangun dengan **Laravel 13**, **Tailwind CSS v4**, database **MySQL (TiDB)**, dan integrasi pembayaran **Midtrans**. Dilengkapi dengan portal **Customer**, **Admin**, dan **Resepsionis**.

**Live Demo:** [https://www.emeraldsovereign.biz.id/](https://www.emeraldsovereign.biz.id/)

## Fitur Utama

### 1. Customer (Publik & Tamu)

- **Halaman Informasi Hotel & Katalog Kamar** (`/`, `/rooms`) lengkap dengan `sitemap.xml`.
- **Pemesanan Kamar** (`/booking`) dengan pengecekan ketersediaan.
- **Pembayaran Online via Midtrans** (redirect pages + webhook server-to-server `/midtrans/callback` dengan verifikasi signature SHA512).
- **Cek Status Booking** (`/booking/status/{code}`) dengan AJAX polling real-time dan rate-limiting.
- **Ganti Metode Pembayaran** (`/booking/reset-payment/{code}`).
- **Invoice & Receipt** (`/booking/invoice/{code}`, `/booking/receipt/{code}`).
- **Pembatalan & Refund** (`/booking/cancel/{code}`).
- **Reschedule (Perubahan Jadwal)** (`/booking/reschedule/{code}`).

### 2. Admin Panel (`/admin`)

- **Dashboard & Manajemen Reservasi** (termasuk proses check-in dan check-out).
- **Manajemen Kamar (CRUD)** (`/admin/rooms`).
- **Riwayat Pembayaran** (read-only, sinkron dari webhook Midtrans).
- **Persetujuan Pembatalan & Refund** (`/admin/cancellations`, `/admin/refunds`).
- **Audit Log Reschedule** (`/admin/reschedules`).
- **Riwayat Pengiriman Email (Email Logs)** (`/admin/email-logs`).

### 3. Portal Resepsionis (`/receptionist`)

- Dashboard operasional harian.
- Daftar reservasi, detail reservasi, proses **check-in / check-out**.
- Monitoring kamar, pembatalan, dan reschedule.

### 4. Otomatisasi (Cron Jobs)

- Command `php artisan booking:cleanup` untuk membersihkan booking yang kedaluwarsa.
- Endpoint cron webhook `/cron/booking-cleanup/{secret}` (dilindungi token `CRON_SECRET_TOKEN`) untuk dijalankan secara berkala menggunakan layanan cron eksternal (seperti `cron-job.org`).

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade, Tailwind CSS v4, Vite 8
- **Database:** MySQL (TiDB Cloud)
- **Payment Gateway:** Midtrans (`midtrans/midtrans-php` ^2.6)
- **Scheduler / Automation:** Cron Jobs (`/cron/booking-cleanup/{secret}`)
- **Testing:** PHPUnit 12

## Instalasi Lokal

1. **Clone repository**

    ```bash
    git clone https://github.com/USERNAME/REPO-NAME.git
    cd REPO-NAME
    ```

2. **Install dependensi PHP & Node.js**

    ```bash
    composer install
    npm install
    ```

3. **Konfigurasi environment**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    Sesuaikan konfigurasi database MySQL/TiDB, mail, Midtrans, dan `CRON_SECRET_TOKEN` di file `.env`.

4. **Migrasi database & build asset**

    ```bash
    php artisan migrate
    npm run build
    ```

5. **Jalankan server pengembangan**
    ```bash
    composer run dev
    ```
    _(Atau jalankan `php artisan serve` dan `npm run dev` secara terpisah.)_

## Timeline Pengerjaan

### Minggu 1 (1–7 Nov) — Analisis & Pengembangan Sistem Pembayaran

**PJ:** Muhammad Nur Ilham

- Memeriksa struktur database dan alur reservasi yang sudah berjalan.
- Menentukan alur pembayaran dan status transaksi.
- Mengintegrasikan payment gateway Midtrans.
- Membuat proses pembuatan transaksi pembayaran.
- Mengimplementasikan callback/webhook untuk memperbarui status pembayaran.
- Melakukan pengujian pembayaran berhasil, gagal, dan pending.
- **Output:** Sistem pembayaran terintegrasi dan status transaksi dapat diperbarui.

### Minggu 2 (8–14 Nov) — Cancellation, Refund, & Reschedule

**PJ:** Rakha Aufar Ayyasy & Achmad Satrio

- Mengembangkan fitur pembatalan reservasi.
- Membuat aturan pembatalan dan kelayakan refund.
- Mengembangkan proses pengajuan dan pencatatan refund.
- Mengembangkan fitur reschedule reservasi.
- Memvalidasi ketersediaan kamar pada tanggal baru.
- Menghubungkan perubahan status reservasi dengan pembayaran.
- Menguji skenario pembatalan, refund, dan perubahan jadwal.
- **Output:** Pengguna dapat mengajukan pembatalan, refund, dan perubahan jadwal sesuai ketentuan.

### Minggu 3 (15–21 Nov) — Email & Fitur Administrasi

**PJ:** Fatimah Az-Zahra & Nasywa Gita Amelia

- Mengintegrasikan layanan pengiriman email otomatis.
- Membuat template email konfirmasi reservasi dan pembayaran.
- Membuat email pemberitahuan pembatalan dan perubahan jadwal.
- Mengembangkan pencatatan check-in dan check-out pada halaman admin.
- Memperbarui status reservasi berdasarkan aktivitas check-in/check-out.
- Memperbaiki fitur download kwitansi dan invoice dalam format PDF.
- Melakukan pengujian pengiriman email dan proses administrasi.
- **Output:** Email otomatis berjalan dan admin dapat mencatat aktivitas tamu.

### Minggu 4 (22–30 Nov) — Hosting & Pengujian Akhir

**PJ:** Bersama (Seluruh Tim)

- Memastikan informasi transaksi dan reservasi tampil dengan benar.
- Melakukan integration testing seluruh fitur dan system testing (reservasi hingga check-out).
- Melakukan User Acceptance Testing (UAT).
- Memperbaiki bug dan melakukan pengujian ulang.
- Hosting dan deployment pada domain.
- Finalisasi sistem dan dokumentasi pengujian.
- **Output:** Seluruh fitur terintegrasi, teruji, dan siap digunakan.

## Kontributor

| Nama                   | Kontribusi                                                                                                                                                                                                                                                                                             |
| :--------------------- | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Achmad Satrio**      | Pengembangan fitur pembatalan (cancellation), aturan pembatalan & kelayakan refund, proses pengajuan & pencatatan refund, fitur reschedule & validasi ketersediaan kamar, integrasi status reservasi dengan pembayaran, pengujian skenario, serta pengujian akhir (bersama).                           |
| **Fatimah Az-Zahra**   | Integrasi layanan email otomatis, pembuatan template email (konfirmasi reservasi/pembayaran, pembatalan, reschedule), pencatatan check-in/check-out & pembaruan status reservasi di admin, perbaikan download kwitansi & invoice PDF, pengujian email & administrasi, serta pengujian akhir (bersama). |
| **Muhammad Nur Ilham** | Analisis database & alur reservasi, perancangan alur & status transaksi, integrasi payment gateway Midtrans (pembuatan transaksi & callback/webhook), pengujian pembayaran (berhasil/gagal/pending), hosting dan deployment pada domain, serta pengujian akhir (bersama).                              |
| **Nasywa Gita Amelia** | Integrasi layanan email otomatis, pembuatan template email (konfirmasi reservasi/pembayaran, pembatalan, reschedule), pencatatan check-in/check-out & pembaruan status reservasi di admin, perbaikan download kwitansi & invoice PDF, pengujian email & administrasi, serta pengujian akhir (bersama). |
| **Rakha Aufar Ayyasy** | Pengembangan fitur pembatalan (cancellation), aturan pembatalan & kelayakan refund, proses pengajuan & pencatatan refund, fitur reschedule & validasi ketersediaan kamar, integrasi status reservasi dengan pembayaran, pengujian skenario, serta pengujian akhir (bersama).                           |

## Lisensi

Proyek ini menggunakan lisensi [MIT](LICENSE).
