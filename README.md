# Bank Sampah Digital (SDG 12)

Aplikasi web manajemen operasional **Bank Sampah Digital** berbasis **Laravel 13** dan **MySQL** untuk mendukung pencapaian **Sustainable Development Goals (SDG) 12: Responsible Consumption and Production** (*Konsumsi dan Produksi yang Bertanggung Jawab*). Sistem ini mendigitalkan pencatatan sampah anorganik, konversi berat sampah menjadi saldo poin otomatis, serta penukaran poin dengan kebutuhan pokok (*sembako*).

---

## Identitas Kelompok & Dokumen Proyek

- **Kelompok:** Kelompok 2 — Kelas 2A
- **Program Studi:** Sistem Informasi, Fakultas Teknik dan Ilmu Komputer, Universitas Nusantara PGRI Kediri
- **Mata Kuliah:** Pemrograman Web Full Stack (Proyek Akhir Semester)
- **Repositori GitHub:** [https://github.com/nadinesafwabillasugiarto-ctr/tubes-kelompok2-2A](https://github.com/nadinesafwabillasugiarto-ctr/tubes-kelompok2-2A)
- **Dokumen Proposal Proyek:** [📄 Buka Proposal Proyek (PDF)](docs/Proposal-Proyek-Bank-Sampah-SDG12.pdf)
- **Dokumen Laporan Teknis:** [📘 Buka Laporan Teknis (PDF)](docs/Laporan-Teknis-Bank-Sampah-SDG12.pdf)

---

## Latar Belakang & Keselarasan SDG 12

Pengelolaan bank sampah konvensional yang masih bergantung pada buku catatan fisik sering menimbulkan selisih perhitungan poin, keterlambatan rekapitulasi berat sampah terkelola, serta kurangnya transparansi saldo nasabah.

Aplikasi **Bank Sampah Digital** menjawab tantangan tersebut dengan menyelaraskan fitur sistem terhadap target **SDG 12**:
- **Target 12.5 (Pengurangan Limbah melalui Daur Ulang):** Mendorong pemilahan dan penyetoran sampah anorganik bernilai ekonomi (plastik PET, kardus, kaleng aluminium, kertas HVS, botol kaca) secara terukur dalam satuan kilogram (`kg`).
- **Target 12.8 (Edukasi & Kesadaran Berkelanjutan):** Memberikan insentif langsung berupa poin transparan setiap kali nasabah menyetorkan sampah terpilah dan menukarkannya dengan kebutuhan harian.

---

## Business Value (Nilai Bisnis & Dampak)

1. **Akurasi & Transparansi Saldo Poin:** Konversi berat setoran (`weight_kg`) dikalikan tarif poin per kategori (`points_per_kg`) dihitung otomatis oleh sistem sehingga meminimalkan kesalahan pencatatan manual.
2. **Efisiensi Operasional Pengelola:** Rekapitulasi total sampah terkumpul, stok katalog barang penukaran, dan riwayat transaksi tersimpan terpusat dalam basis data relasional.
3. **Peningkatan Partisipasi Masyarakat (Circular Economy):** Skema penukaran poin ke barang sembako menciptakan siklus ekonomi sirkular di tingkat komunitas/kampus.
4. **Siap Diaudit & Skalabel:** Setiap transaksi setoran (`deposits`) dan penukaran (`redemptions`) tercatat dengan jejak waktu (*timestamp*) dan validasi stok serta saldo otomatis.

---

## Fitur Utama Sistem (MVP)

- **Autentikasi Pengguna (`Login` & `Logout`):** Menggunakan tabel `users` dan `AuthController` (`GET /login`, `POST /login`, `POST /logout`). Akses ke halaman utama (`/`) ketika belum terautentikasi langsung diarahkan ke `/login`, dan setelah masuk status pengguna serta tombol **Keluar** tampil di navbar.
- **Dashboard Ringkasan:** Menampilkan ringkasan alur sistem dan navigasi cepat antarmodul setelah pengguna masuk.
- **Manajemen Kategori Sampah (`waste_categories`):** CRUD jenis sampah anorganik beserta nilai konversi poin per kilogram (`poin/kg`) dan data awal (*seeder*).
- **Pencatatan Setoran Sampah (`deposits`):** Input transaksi setoran sampah nasabah, kalkulasi poin otomatis, pembaruan saldo poin nasabah, serta riwayat setoran.
- **Katalog Sembako & Penukaran Poin (`reward_items` & `redemptions`):** Pengelolaan daftar item hadiah/sembako beserta stok, validasi kecukupan poin nasabah dan stok barang, pencatatan transaksi menggunakan kolom `total_points`, serta pengurangan dan pengembalian saldo/stok otomatis.

---

## Business Model Canvas (BMC)

| Blok Komponen BMC | Implementasi pada Bank Sampah Digital (SDG 12) |
| :--- | :--- |
| **Customer Segments** | • **Nasabah / Warga / Mahasiswa:** Penyetor sampah anorganik terpilah yang menukarkan poin dengan kebutuhan pokok.<br>• **Pengelola / Admin Bank Sampah:** Petugas yang mencatat timbangan sampah, mengelola katalog sembako, dan memproses penukaran poin. |
| **Value Propositions** | • **Konversi Poin Otomatis & Akurat:** Kalkulasi `weight_kg × points_per_kg` otomatis tanpa salah hitung manual.<br>• **Transparansi Saldo Real-Time:** Riwayat setoran (`deposits`) dan penukaran (`redemptions`) tercatat digital.<br>• **Dampak SDG 12 Terukur:** Mendukung pengurangan limbah daur ulang (Target 12.5) dan edukasi insentif berkelanjutan (Target 12.8). |
| **Channels** | • Aplikasi web manajemen operasional berbasis **Laravel 13**.<br>• Titik penimbangan fisik bank sampah komunitas/kampus untuk penyerahan sampah dan pengambilan sembako. |
| **Customer Relationships** | • Insentif langsung berupa poin yang dapat ditukar kebutuhan pokok (*sembako*).<br>• Visibilitas riwayat transaksi per nasabah dan ketersediaan stok barang. |
| **Revenue Streams** | • Penjualan sampah anorganik terpilah (plastik PET, kardus, kaleng aluminium, kertas HVS, botol kaca) ke mitra pengepul/daur ulang.<br>• Dukungan kemitraan/CSR penyediaan barang sembako komunitas. |
| **Key Resources** | • Aplikasi web **Laravel 13** & database **MySQL** (`users`, `waste_categories`, `deposits`, `reward_items`, `redemptions`).<br>• Data master tarif poin kategori sampah, katalog item sembako beserta stok, dan tim pengelola. |
| **Key Activities** | • Pemilahan, penimbangan, dan pencatatan transaksi setoran sampah nasabah.<br>• Pembaruan tarif poin kategori sampah dan pengelolaan stok katalog sembako.<br>• Validasi dan pemrosesan transaksi penukaran poin. |
| **Key Partnerships** | • Mitra pengepul besar dan industri pengolahan/daur ulang sampah anorganik.<br>• Pemasok/toko bahan sembako lokal serta pengurus komunitas/kampus. |
| **Cost Structure** | • Pengadaan stok barang sembako untuk katalog penukaran poin.<br>• Biaya operasional penimbangan, penyimpanan sementara, dan pemeliharaan sistem/server. |

---

## Ringkasan Pengujian MVP (Black-Box Testing)

| Kode Uji | Modul / Entitas | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :--- |
| **TC-01** | `auth` | Mengakses `/` saat belum login lalu login dengan akun valid | Terarah ke `/login`, lalu masuk ke Dashboard dan nama user muncul di navbar. | **Pass** |
| **TC-02** | `waste_categories` | Menambah kategori sampah baru (`Plastik PET`, `1500` poin/kg) | Data tersimpan dan tampil di daftar kategori sampah. | **Pass** |
| **TC-03** | `waste_categories` | Mengubah tarif poin kategori (`1500` -> `1800` poin/kg) | Tarif terbarui tanpa mengubah riwayat setoran lama. | **Pass** |
| **TC-04** | `deposits` | Mencatat setoran sampah valid (`2.5` kg × `1800` poin/kg) | Sistem menghitung `4500` poin dan menambah `points_balance` nasabah menjadi `4500`. | **Pass** |
| **TC-05** | `deposits` | Validasi input berat setoran tidak valid (`0` atau `-1` kg) | Sistem menolak penyimpanan dan menampilkan pesan validasi berat. | **Pass** |
| **TC-06** | `reward_items` | Menambah item sembako baru (`Beras 2.5 kg`, `3000` poin, stok `10`) | Item tampil di katalog sembako dengan stok `10` unit. | **Pass** |
| **TC-07** | `redemptions` | Penukaran poin saat saldo (`4500`) & stok (`10`) mencukupi | Penukaran tersimpan dengan `total_points` sesuai; saldo nasabah menjadi `1500` dan stok berkurang menjadi `9`. | **Pass** |
| **TC-08** | `redemptions` | Penolakan penukaran saat saldo poin nasabah kurang | Transaksi ditolak dengan pesan poin tidak cukup; saldo dan stok tetap. | **Pass** |
| **TC-09** | `redemptions` | Penolakan penukaran saat stok barang katalog habis (`0`) | Transaksi ditolak dengan pesan stok habis; saldo poin nasabah tetap utuh. | **Pass** |

---

## Arsitektur Database & ERD

![Diagram ERD Bank Sampah Digital](docs/erd-bank-sampah.png)

Aplikasi menggunakan database MySQL (`bank_sampah_sdg12`) dengan 5 entitas utama yang saling berelasi:

| Tabel | Deskripsi | Kolom Kunci |
| :--- | :--- | :--- |
| `users` | Data pengguna sistem (admin/pengelola & nasabah) | `id`, `name`, `email`, `password`, `role`, `points_balance` |
| `waste_categories` | Master jenis sampah dan tarif poin per kg | `id`, `name`, `description`, `points_per_kg` |
| `deposits` | Transaksi penyetoran sampah oleh nasabah | `id`, `user_id`, `waste_category_id`, `weight_kg`, `points_earned`, `notes` |
| `reward_items` | Katalog sembako/barang penukaran dan stok | `id`, `name`, `description`, `points_required`, `stock` |
| `redemptions` | Transaksi penukaran poin nasabah dengan item | `id`, `user_id`, `reward_item_id`, `quantity`, `total_points`, `status` |

### Ringkasan Relasi Antar-Entitas
- **One-to-Many (`users` -> `deposits`):** Satu nasabah dapat melakukan banyak transaksi setoran sampah (`deposits.user_id`).
- **One-to-Many (`waste_categories` -> `deposits`):** Satu kategori sampah dapat digunakan pada banyak transaksi setoran (`deposits.waste_category_id`).
- **One-to-Many (`users` -> `redemptions`):** Satu nasabah dapat melakukan banyak transaksi penukaran poin (`redemptions.user_id`).
- **One-to-Many (`reward_items` -> `redemptions`):** Satu item katalog sembako dapat dipilih pada banyak transaksi penukaran (`redemptions.reward_item_id`).

### Profil Tim & Pemetaan Detail SDG 12
- **Institusi:** Program Studi Sistem Informasi, Fakultas Teknik dan Ilmu Komputer, Universitas Nusantara PGRI Kediri (Kelas 2A — Kelompok 2).
- **Pemetaan SDG 12.5:** Fitur `waste_categories` dan `deposits` mencatat secara kuantitatif total sampah anorganik terpilah (`kg`) yang berhasil dialihkan dari TPA untuk didaur ulang.
- **Pemetaan SDG 12.8:** Fitur `reward_items` dan `redemptions` membangun mekanisme insentif berkelanjutan yang mengedukasi masyarakat mengenai nilai ekonomi dan lingkungan dari pemilahan sampah harian.

---

## Matriks Pembagian Tugas Tim

**Kelompok 2 — Kelas 2A | Program Studi Sistem Informasi, Fakultas Teknik dan Ilmu Komputer, Universitas Nusantara PGRI Kediri**

| Anggota Tim | Peran & Fokus Modul | Cakupan Deliverable |
| :--- | :--- | :--- |
| **Nadine Safwabilla Al Khalifi Sugiarto (2513020002)** | Arsitektur Proyek, Modul `WasteCategory`, Integrasi Git & Dokumentasi | Pondasi Laravel & MySQL, layout utama, CRUD & seeder `waste_categories`, review & integrasi PR (`develop`), penyusunan `README.md`, BMC, skenario pengujian MVP, proposal, dan laporan teknis. |
| **Inez Eriana (2513020008)** | Modul Setoran Sampah (`Deposits`), Autentikasi (`Login`/`Logout`) & Analitik Riwayat | Migration & model `Deposit`, CRUD setoran sampah, kalkulasi poin otomatis & pembaruan saldo nasabah, fitur login/logout (`AuthController`), seeder & filter riwayat setoran. |
| **Titania Tirta Cahya Putri (2513020080)** | Modul Katalog Hadiah & Penukaran Poin (`RewardItem` & `Redemption`) | Migration & model `RewardItem` & `Redemption`, CRUD katalog sembako, transaksi penukaran poin (`total_points`), diagram ERD, serta validasi kecukupan poin & stok otomatis. |

---

## Panduan Instalasi Lokal

### Prasyarat Sistem
- **PHP** >= 8.2 (diuji pada PHP 8.5)
- **Composer** >= 2.x
- **MySQL / MariaDB** (melalui XAMPP / Laragon)
- **Node.js & NPM** (opsional jika melakukan kompilasi aset frontend)

### Langkah-Langkah Instalasi

1. **Clone repositori dan masuk ke direktori proyek:**
   `git clone https://github.com/nadinesafwabillasugiarto-ctr/tubes-kelompok2-2A.git`
   `cd tubes-kelompok2-2A`

2. **Pindah ke cabang `develop` (cabang integrasi aktif):**
   `git checkout develop`

3. **Instal dependensi PHP melalui Composer:**
   `composer install`

4. **Salin file konfigurasi `.env` dan buat *application key*:**
   `cp .env.example .env`
   `php artisan key:generate`

5. **Konfigurasi koneksi database MySQL pada file `.env`:**
   Buat database baru di phpMyAdmin/MySQL bernama `bank_sampah_sdg12`, lalu sesuaikan baris berikut di `.env`:
   `DB_CONNECTION=mysql`
   `DB_HOST=127.0.0.1`
   `DB_PORT=3306`
   `DB_DATABASE=bank_sampah_sdg12`
   `DB_USERNAME=root`
   `DB_PASSWORD=`

6. **Jalankan migrasi tabel dan seeder data awal:**
   `php artisan migrate --seed`
   `php artisan optimize:clear`

7. **Jalankan server pengembangan lokal:**
   `php artisan serve`
   Buka browser dan akses `http://127.0.0.1:8000` (akan mengarah ke `/login` jika belum terautentikasi).

### Contoh Akun Seeder
Password default untuk akun contoh seeder: `password`

- **Inez Eriana**: `inez.eriana@example.com`
- **Nadine Safwabilla**: `nadine.safwabilla@example.com`
- **Titania Putri**: `titania.putri@example.com`

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
