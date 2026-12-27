Buatkan aplikasi web full-stack bernama **ServisinID** — platform layanan **maintenance, perbaikan, dan instalasi barang elektronik** panggilan.

### 1. Konsep & Branding
- **Nama Brand:** ServisinID
- **Tagline:** Solusi Maintenance, Perbaikan & Instalasi Elektronik Terpercaya
- **Fokus:** Menjual jasa perbaikan dan instalasi elektronik (AC, kulkas, TV, mesin cuci, instalasi perangkat rumah/kantor, dll.). Fitur peta/GIS (**Leaflet.js**) hanya digunakan sebagai pendukung visual (menampilkan lokasi workshop, jangkauan area layanan, dan titik lokasi pelanggan), bukan sebagai fokus utama branding.

### 2. Tech Stack & Arsitektur
- **Framework:** Laravel 11 atau 12 (WAJIB kompatibel dengan **PHP 8.2**).
- **Database:** MySQL.
- **Frontend:** Blade Template + Tailwind CSS (atau Bootstrap 5) dengan aset CSS/JS yang rapi dan terpisah di folder `public/assets/`.
- **Peta (GIS):** Leaflet.js + OpenStreetMap (tanpa API key).
- **Nota & Notifikasi:** Menggunakan tautan **WhatsApp (`https://wa.me/...`)** manual dengan format pesan otomatis (TIDAK perlu library generate/cetak PDF).
- **Autentikasi:** Sistem login bawaan Laravel dengan middleware pemisah role (`admin` dan `teknisi`).

### 3. Pembagian Role & Akses

#### A. Publik (Tanpa Login)
- **Landing Page:** Hero section pengenalan ServisinID, daftar kategori layanan (`maintenance` & `instalasi`) beserta **tarif estimasi awal**, keunggulan usaha, dan peta jangkauan area layanan menggunakan **Leaflet.js**.
- **Form Order Servis:** Pelanggan mengisi nama, no. WhatsApp, alamat lengkap, pilih jenis layanan/kerusakan (otomatis menampilkan **tarif estimasi awal**), deskripsi keluhan, dan **pilih titik koordinat lokasi (`latitude` & `longitude`)** langsung dengan klik di peta Leaflet.js.

#### B. Admin (`/admin`)
- Login khusus role `admin`.
- **Dashboard Ringkasan:** Statistik order masuk (`pending`), terbuka (`open`), sedang dikerjakan (`on_progress`/`repairing`), dibawa pulang (`workshop_check`), selesai (`completed`), dikembalikan/batal (`returned`/`cancelled`), serta total omzet & bagian usaha (**30%**) bulan berjalan.
- **Manajemen Order Masuk:** Melihat order berstatus `pending`, melihat titik lokasi pelanggan di peta Leaflet.js, lalu tombol **"Teruskan ke Teknisi"** (mengubah status ke `open` agar bisa diambil oleh teknisi).
- **Halaman Pengecekan Harian (Barang Dibawa Pulang):** Khusus menampilkan order berstatus `workshop_check`. Admin melihat laporan kerusakan, estimasi waktu pengerjaan, dan estimasi biaya asli dari teknisi.
  - Tombol **"Kirim Estimasi ke WhatsApp"**: membuka link `https://wa.me/{nomor_wa}?text={pesan_terformat}` berisi rincian kerusakan, estimasi durasi, dan estimasi biaya untuk dikonfirmasi manual ke customer.
  - Aksi keputusan customer:
    - **"Customer Setuju (Lanjut Perbaikan)"** → ubah status ke `repairing`.
    - **"Customer Cancel (Kembalikan Barang)"** → ubah status ke `returned` (biaya & komisi Rp 0).
- **Kirim Nota Selesai via WhatsApp (Pengganti Cetak PDF):**
  - Pada orderan berstatus `completed`, sediakan tombol **"Kirim Nota ke WhatsApp"** yang membuka link `https://wa.me/{nomor_wa}?text={pesan_terformat}` berisi kode order, nama pelanggan, jenis layanan, rincian kerusakan/sparepart, nama teknisi, tanggal selesai, dan total biaya akhir (`final_price`).
  - *Helper Normalisasi Nomor WA:* Buat fungsi/helper PHP untuk otomatis mengubah awalan `0` atau `+62` pada nomor HP pelanggan menjadi `62` (hanya angka) sebelum disisipkan ke URL `wa.me`.
- **Manajemen Layanan & Teknisi:** CRUD daftar layanan/tarif estimasi awal dan CRUD akun teknisi.
- **Laporan Bulanan & Rekap Gaji:** Filter per bulan/tahun dan per teknisi. Menampilkan daftar order `completed`, total nilai servis (`final_price`), total gaji teknisi (**70%**), dan total pendapatan usaha (**30%**).

#### C. Teknisi (`/teknisi`)
- Login khusus role `teknisi`.
- **Dashboard Orderan:**
  - **Tab Order Tersedia (`open`):** Melihat daftar orderan yang sudah diteruskan admin lengkap dengan lokasi/titik peta Leaflet.js, lalu tombol **"Ambil Orderan"** (otomatis mengisi `technician_id` dan mengubah status ke `on_progress`).
  - **Tab Orderan Saya (`on_progress` / `repairing`):** Daftar pekerjaan yang sedang dipegang teknisi yang login.
- **Form Laporan Pengecekan di Lokasi (saat status `on_progress`):**
  Teknisi memilih salah satu hasil pengecekan:
  - **Opsi A — Selesai di Tempat:** Isi laporan kerusakan & sparepart yang diganti (`damage_report`), serta masukkan **biaya asli (`final_price`)**. Nilai `estimated_price` otomatis diset `0` (tidak dipakai lagi). Status langsung menjadi `completed`, `completed_at` terisi, dan sistem otomatis menghitung:
    - `technician_fee` = **70% × `final_price`**
    - `company_fee` = **30% × `final_price`**
  - **Opsi B — Tidak Bisa Selesai di Tempat (Dibawa Pulang):** Isi laporan kerusakan & rincian sparepart (`damage_report`), **estimasi pengerjaan (`estimated_duration`)**, dan **estimasi biaya asli (`workshop_estimate_price`)**. Status berubah menjadi `workshop_check` agar masuk ke halaman Pengecekan Harian di Admin.
- **Selesaikan Perbaikan Workshop (saat status `repairing`):** Setelah customer setuju di admin, teknisi bisa menandai orderan selesai dan mengonfirmasi `final_price` akhir → status `completed`, `completed_at` terisi, dan otomatis hitung `technician_fee` (**70%**) & `company_fee` (**30%**).
- **Laporan Bulanan & Gaji Pribadi:** Terfilter otomatis hanya untuk `auth()->id()` milik teknisi yang sedang login. Menampilkan jumlah job selesai per bulan, riwayat orderan, dan total **gaji/komisi (70%)**.

### 4. Format Pesan WhatsApp Otomatis

**A. Pesan Estimasi Biaya (saat status `workshop_check`):**
```text
Halo {customer_name},

Kami dari *ServisinID* ingin menginformasikan hasil pengecekan perangkat Anda:

No. Order: {order_code}
Layanan: {service_name}
Kerusakan / Sparepart: {damage_report}
Estimasi Pengerjaan: {estimated_duration}
*Estimasi Biaya: Rp {workshop_estimate_price}*

Mohon konfirmasinya apakah perbaikan ingin dilanjutkan atau dibatalkan (dikembalikan). Terima kasih!