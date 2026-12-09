# 🛡️ SiagaBencana

Website **SiagaBencana** adalah aplikasi web berbasis **Laravel** untuk informasi kebencanaan, pemantauan cuaca & peringatan dini, peta evakuasi, panduan mitigasi, pelaporan kejadian, layanan darurat SOS, serta edukasi kesiapsiagaan bencana yang berfokus pada wilayah **Kota Padang, Sumatera Barat**.

Dengan **Edukasi Kesiapsiagaan Gempa Bumi & Tsunami** sebagai **fitur unggulan**, SiagaBencana dirancang bukan hanya sebagai media informasi satu arah, melainkan juga sebagai platform pembelajaran interaktif, terstruktur, terukur, dan tergamifikasi untuk membangun kesiapan nyata masyarakat menghadapi risiko gempa bumi dan tsunami.

Selain antarmuka web berbasis Blade, aplikasi ini juga menyediakan endpoint JSON (`/api/*`) berbasis autentikasi sesi yang digunakan bersama aplikasi pendamping Flutter di direktori `siagabencana_flutter/`.

---

## ⭐ Fitur Unggulan: Edukasi Kesiapsiagaan Gempa Bumi & Tsunami (`/edukasi`)

Mengingat Kota Padang berada di kawasan rawan gempa bumi dan tsunami, modul **Edukasi Bencana** menjadi inti utama SiagaBencana. Fitur ini mewajibkan login agar seluruh progres, skor, poin, *badge*, misi, dan pengingat belajar tersimpan secara personal per akun dan tersinkronisasi antara Web dan aplikasi Flutter.

### 1. Kurikulum & Konten Bawaan (`DisasterEducationSeeder`)
- **24 Materi Pembelajaran Terstruktur** (*12 Gempa Bumi* & *12 Tsunami*) dengan jenjang kesulitan **Dasar**, **Menengah**, dan **Lanjutan**, mencakup pengertian, penyebab, hubungan gempa dan tsunami, tanda alam & peringatan dini resmi BMKG, persiapan Tas Siaga Bencana, langkah penyelamatan diri (*Drop, Cover, and Hold On* di rumah, luar ruangan, sekolah, dan gedung bertingkat), prosedur evakuasi ke tempat tinggi, hal yang harus dihindari saat evakuasi, hingga penanganan bahaya ikutan pascabencana. Menyelesaikan 1 materi memberikan **25 poin**.
- **12 Simulasi Skenario Interaktif** (*6 Gempa Bumi* & *6 Tsunami*) — latihan pengambilan keputusan darurat bertahap berbasis skenario nyata:
  - *Gempa Bumi:* di dalam rumah, ruang kelas, gedung bertingkat, luar ruangan, saat berkendara, dan di tempat umum.
  - *Tsunami:* gempa kuat di wilayah pesisir, air laut surut tidak biasa, peringatan dini tsunami resmi, berada di pantai saat gempa, evakuasi bersama keluarga, dan berada di pesisir setelah peringatan dikeluarkan.
  - Mendukung penyimpanan draf/progres simulasi (`simulation_drafts`) sehingga latihan dapat dilanjutkan kembali, dilengkapi perhitungan skor di backend.
- **4 Kuis Evaluasi** (*2 Gempa Bumi* & *2 Tsunami*):
  - *Kuis Kesiapsiagaan Gempa Bumi Dasar* (Dasar)
  - *Kuis Tanggap Darurat & Pascagempa* (Menengah)
  - *Kuis Kesiapsiagaan & Tanda Bahaya Tsunami* (Dasar)
  - *Kuis Evakuasi & Keselamatan Pascatsunami* (Menengah)
- **14 Misi Siaga Kesiapsiagaan** (*7 Gempa Bumi* & *7 Tsunami*, bernilai **50–80 poin** per misi) — aksi nyata untuk diterapkan bersama keluarga, seperti mengenali tempat berlindung aman, mengamankan benda berat, menyiapkan Tas Siaga Bencana, menyusun rencana komunikasi & evakuasi keluarga, menentukan titik kumpul, mencatat kanal peringatan dini resmi, serta mengenali jalur dan lokasi evakuasi tsunami sekitar.

### 2. Sistem Gamifikasi (Validasi Backend)

**Level Kesiapsiagaan** dihitung otomatis dari total poin tervalidasi pengguna:

| Level | Gelar Kesiapsiagaan | Rentang Poin |
| --- | --- | --- |
| 1 | Pemula Siaga | 0 – 199 poin |
| 2 | Warga Tanggap | 200 – 499 poin |
| 3 | Relawan Muda | 500 – 999 poin |
| 4 | Penjaga Keselamatan | 1.000 – 1.599 poin |
| 5 | Duta Siaga Bencana | ≥ 1.600 poin |

**Badge Pencapaian** dievaluasi dan diberikan otomatis ketika syarat terpenuhi:

| Badge | Kategori | Bonus Poin | Kriteria |
| --- | --- | --- | --- |
| **Siaga Gempa** | Gempa Bumi | +100 | Minimal 3 materi, 1 simulasi, dan 1 kuis Gempa Bumi |
| **Siaga Tsunami** | Tsunami | +100 | Minimal 3 materi, 1 simulasi, dan 1 kuis Tsunami |
| **Ahli Evakuasi** | Evakuasi | +120 | Minimal 2 simulasi skenario dengan skor ≥ 80 |
| **Pembelajar Aktif** | Umum | +150 | Minimal 6 materi pembelajaran dan 2 kuis |
| **Keluarga Siaga** | Misi Siaga | +150 | Minimal 3 Misi Siaga selesai |

### 3. Pengingat Belajar, Keamanan & Keandalan Data
- **Pengingat Belajar Personal:** Pengguna dapat mengatur status aktif, jam pengingat, frekuensi (**Harian**, **Setiap 3 Hari**, **Mingguan**), serta cakupan pengingat (materi belum selesai, misi tertunda, atau tidak aktif belajar). Proses pengecekan berjalan terjadwal setiap jam melalui `edukasi:dispatch-reminders` dengan jeda minimum untuk mencegah spam.
- **Keamanan & Isolasi Akun:** Seluruh endpoint `/api/edukasi/*` mewajibkan autentikasi dan dilindungi middleware `education.own` (`RejectCrossAccountAccess`) yang menolak upaya akses atau manipulasi data akun lain melalui parameter `user_id`, `target_user_id`, maupun `account_id`.
- **Riwayat Aktivitas & Arsip Aman (*Soft Delete*):** Setiap aktivitas belajar tercatat pada `learning_activity_logs`. Penghapusan materi, simulasi, kuis, dan misi oleh petugas menggunakan *soft delete* (arsip) agar riwayat dan capaian pengguna tetap utuh.
- **Backup & Restore Ber-Checksum SHA-256:** Seluruh 18 tabel Edukasi Bencana dapat dicadangkan secara otomatis tiap hari pukul `02:00` (`edukasi:backup`) dan dipulihkan dengan verifikasi integritas checksum SHA-256 (`edukasi:restore`).
- **Panel Manajemen & Analitik Petugas:** Melalui `/petugas/edukasi` dan `/api/admin/edukasi/*` (`overview`, `progres`, `analytics`), petugas dapat mengelola CRUD serta status *draft*/*published* untuk materi, simulasi, kuis, misi, dan *badge*, sekaligus memantau pengguna aktif 7 & 30 hari, distribusi skor kuis, materi terpopuler/jarang dipelajari/belum selesai, tingkat penyelesaian simulasi & misi, hingga tren aktivitas 14 hari terakhir.

---

## ✨ Fitur Pendukung Lainnya

### 1. Beranda & Informasi Kebencanaan (`/`)
- Pintasan cepat menuju peta evakuasi dan modul unggulan Edukasi Gempa Bumi & Tsunami.
- **Cuaca Kota Padang** (suhu, kelembapan, kecepatan angin) menggunakan Open-Meteo Forecast API.
- **Estimasi Kualitas Udara (AQI)** beserta nilai PM2.5 dan PM10 menggunakan Open-Meteo Air Quality API.
- **Peringatan Dini BMKG** yang diambil dari feed *nowcast* resmi BMKG melalui endpoint `/api/peringatan-bencana` (di-cache 5 menit dan diperbarui otomatis di halaman tiap 5 menit), lengkap dengan klasifikasi cakupan Kota Padang.
- Peta ringkas Kota Padang berbasis OpenStreetMap serta sorotan berita terkini.

### 2. Peta Evakuasi Interaktif (`/evakuasi`)
- Peta berbasis **Leaflet 1.9.4** dengan pilihan *basemap*: **OpenStreetMap**, **CartoDB Voyager**, dan **Esri World Imagery (Satelit)**.
- Pencarian lokasi di Indonesia melalui **Nominatim (OpenStreetMap)**.
- Visualisasi pembagian zona risiko Kota Padang:
  - **Zona Bahaya (Merah):** Wilayah pesisir pantai Kota Padang (risiko tinggi tsunami & gelombang pasang).
  - **Zona Waspada (Kuning):** Wilayah tengah Kota Padang (dampak gempa bumi & limpasan tsunami).
  - **Zona Aman (Hijau):** Wilayah koridor Bypass & dataran tinggi Kota Padang (tujuan pengungsian akhir).
- Jalur evakuasi utama (*Jalur Evakuasi Utara* dan *Jalur Evakuasi Tengah*).
- Penanda titik evakuasi & instansi darurat: **Kantor BPBD Kota Padang**, **RSUP Dr. M. Djamil**, **Kantor Gubernur Sumbar**, dan **Polresta Padang**.
- Pengecekan status zona berdasarkan koordinat pengguna (`/api/evakuasi/cek-lokasi`).

### 3. Panduan Mitigasi Bencana (`/mitigasi`)
- Halaman panduan cepat mengenai tanda alam bahaya tsunami, langkah penyelamatan diri saat gempa bumi dan tsunami, serta *checklist* kesiapsiagaan.

### 4. Portal Berita Kebencanaan (`/berita`)
- Daftar berita publik dengan dukungan artikel unggulan (*headline*), filter kategori (**Bencana**, **Peringatan Dini**, **Edukasi Kebencanaan**), serta halaman detail berita (`/berita/{slug}`).

### 5. Pelaporan Bencana (`/laporan`)
- Daftar laporan kejadian bencana yang dapat dipantau publik.
- Warga yang sudah login dapat mengirimkan laporan bencana melalui `/laporan/buat`.
- Mendukung status verifikasi (`pending`, `verified`, `rejected`) dan jenis sumber (`community`, `official`, `staff`).

### 6. Bantuan Darurat SOS
- Endpoint bagi pengguna terautentikasi untuk mengirim permintaan bantuan darurat beserta koordinat & alamat (`/api/sos`) dan melihat riwayat permintaan (`/api/sos/riwayat`).
- Status penanganan terdiri dari `menunggu`, `diproses`, dan `selesai`.

### 7. Autentikasi, Profil & Panel Petugas
- Dua peran pengguna:
  - **`warga`** (default): registrasi di `/daftar`, masuk di `/masuk`, dan kelola tampilan profil di `/profil`.
  - **`petugas`**: masuk di `/petugas/masuk`, dilindungi middleware `report.staff` (`EnsureReportStaff`).
- Pembatasan percobaan (*rate limiting*) sebanyak **5 kali per menit** per kombinasi email dan alamat IP pada rute login dan registrasi.
- Panel pengelolaan khusus petugas di web:
  - **Verifikasi & Edit Laporan Bencana** (`/laporan/{disasterReport}/edit`, verifikasi & pembaruan data).
  - **Dashboard SOS** (`/petugas/sos`) untuk memantau dan mengubah status permintaan darurat.
  - **Kelola Berita** (`/petugas/berita`) untuk CRUD berita, pengaturan *headline*, dan status publikasi (*draft*/*published*).
  - **Kelola Edukasi** (`/petugas/edukasi`) untuk CRUD serta publikasi materi, simulasi, kuis, misi, dan pembaruan *badge*.

---

## 🛠️ Teknologi yang Digunakan

| Komponen | Teknologi |
| --- | --- |
| **Backend** | PHP `^8.3`, Laravel `^13.17` |
| **Frontend Web** | Blade Templates, CSS kustom, Tailwind CSS `^4.0`, Vite `^8.0` |
| **Peta Interaktif** | Leaflet `1.9.4`, OpenStreetMap, CartoDB Voyager, Esri World Imagery, Nominatim |
| **Database** | SQLite (default di `.env.example`), kompatibel dengan database relasional lain yang didukung Laravel |
| **Layanan Data Eksternal** | BMKG Nowcast Alerts RSS, Open-Meteo Forecast API, Open-Meteo Air Quality API |
| **Testing & Code Style** | PHPUnit `^12.5`, Laravel Pint `^1.27` |
| **Klien Mobile Pendamping** | Flutter (Dart SDK `^3.13.5`, `flutter_map`, `http`, `latlong2`, `url_launcher`) |

---

## 📁 Struktur Direktori

```text
.
├── app/
│   ├── Console/Commands/    # Command backup, restore, dan pengingat edukasi
│   ├── Http/
│   │   ├── Controllers/     # Controller web & JSON API
│   │   └── Middleware/      # EnsureReportStaff & RejectCrossAccountAccess
│   ├── Models/              # Model Eloquent (User, DisasterReport, SosRequest, NewsArticle, modul edukasi)
│   ├── Providers/           # Konfigurasi service & rate limiter
│   └── Services/            # EducationProgressService
├── config/                  # Konfigurasi Laravel (termasuk CORS)
├── database/
│   ├── factories/           # Factory untuk pengujian
│   ├── migrations/          # Skema tabel aplikasi
│   └── seeders/             # DatabaseSeeder & DisasterEducationSeeder (+ dataset JSON/PHP)
├── resources/
│   ├── css/                 # Aset stylesheet Vite
│   ├── js/                  # Aset JavaScript Vite
│   └── views/               # Template Blade publik, auth, edukasi, peta, dan panel petugas
├── routes/
│   ├── web.php              # Definisi seluruh rute web & JSON API berbasis sesi
│   └── console.php          # Penjadwalan task Artisan
├── tests/                   # Feature & unit test PHPUnit
└── siagabencana_flutter/    # Aplikasi klien Flutter pendamping
```

---

## 🧭 Ringkasan Rute Utama

### Halaman Web

| Akses | Metode & Path | Keterangan |
| --- | --- | --- |
| Publik | `GET /` | Beranda (cuaca, AQI, peringatan dini BMKG, peta ringkas, berita) |
| Publik | `GET /evakuasi` | Peta evakuasi, zona risiko, jalur, dan titik darurat |
| Publik | `GET /mitigasi` | Panduan mitigasi & kesiapsiagaan bencana |
| Publik | `GET /berita`, `GET /berita/{slug}` | Daftar dan detail berita kebencanaan |
| Publik | `GET /laporan` | Daftar laporan bencana |
| Publik | `GET /profil` | Halaman profil pengguna |
| Tamu | `GET /masuk`, `GET /daftar` | Halaman login dan registrasi warga |
| Tamu | `GET /petugas/masuk` | Halaman login petugas |
| Warga (Login) | `GET /laporan/buat`, `POST /laporan` | Form dan pengiriman laporan bencana |
| Warga (Login) | `GET /edukasi` | Dashboard edukasi (materi, simulasi, kuis, misi, pengingat) |
| Petugas | `GET /laporan/{disasterReport}/edit` | Sunting dan verifikasi laporan bencana |
| Petugas | `GET /petugas/sos` | Dashboard permintaan bantuan darurat SOS |
| Petugas | `GET /petugas/berita` | Manajemen berita, *headline*, dan publikasi |
| Petugas | `GET /petugas/edukasi` | Manajemen materi, simulasi, kuis, misi, dan *badge* |

### Kelompok JSON API (`routes/web.php`)

- **Peringatan & Evakuasi (Publik):** `/api/peringatan-bencana`, `/api/evakuasi`, `/api/evakuasi/zona`, `/api/evakuasi/titik`, `/api/evakuasi/cek-lokasi`
- **Berita (Publik):** `/api/berita`, `/api/berita/{slug}`, `/api/berita/gambar/{newsArticle}`
- **Laporan (Publik & Login):** `GET /api/laporan`, `POST /api/laporan` (wajib login)
- **Autentikasi & Profil:** `/api/auth/csrf`, `/api/auth/status`, `/api/auth/register`, `/api/auth/login`, `/api/auth/logout`, `/api/profile`
- **SOS Warga (Wajib Login):** `POST /api/sos`, `GET /api/sos/riwayat`
- **Edukasi Warga (Wajib Login + `education.own`):** `/api/edukasi/*` (ringkasan, progres, riwayat, *badge*, pengingat, materi, simulasi, kuis, misi)
- **Admin/Petugas (Wajib Login + `report.staff`):** `/api/admin/berita/*`, `/api/admin/sos/*`, `/api/admin/edukasi/*`
- **Health Check:** `GET /up`

---

## 🚀 Instalasi & Menjalankan Secara Lokal

### Prasyarat
- **PHP** >= 8.3 (beserta ekstensi standar Laravel seperti `sqlite3`/`pdo_sqlite` atau `pdo_mysql`, `mbstring`, `xml`, `curl`)
- **Composer**
- **Node.js** dan **npm**

### 1. Clone Repositori
```bash
git clone https://github.com/Kouga-Kun/ProjectSiagaBencana.git
cd ProjectSiagaBencana
```

### 2. Setup Dependensi & Environment

Anda dapat menjalankan skrip bawaan Composer:
```bash
composer setup
```

Atau jalankan secara manual langkah demi langkah:
```bash
composer install
cp .env.example .env
php artisan key:generate
```

Jika menggunakan **SQLite** (default di `.env.example`), pastikan file `database/database.sqlite` tersedia. Jika menggunakan **MySQL/MariaDB** (misalnya melalui Laragon), sesuaikan variabel `DB_*` di file `.env`.

### 3. Migrasi, Seeding, dan Build Frontend
```bash
php artisan migrate
php artisan db:seed
npm install
npm run build
```

`DatabaseSeeder` akan mengisi:
- 1 akun contoh warga (`test@example.com`) menggunakan `UserFactory`.
- Data awal modul **Edukasi Bencana** melalui `DisasterEducationSeeder` (kategori Gempa Bumi & Tsunami, materi, simulasi, kuis, misi, dan *badge*).

> **Tips membuat akun petugas:** Anda dapat mengubah kolom `role` pengguna di database menjadi `petugas`, misalnya melalui Artisan Tinker:
> ```bash
> php artisan tinker --execute '$u = App\Models\User::where("email", "test@example.com")->first(); $u->role = "petugas"; $u->save();'
> ```

### 4. Menjalankan Aplikasi
```bash
composer dev
```
Atau jalankan secara terpisah di dua terminal:
```bash
php artisan serve
npm run dev
```
Aplikasi web dapat diakses melalui `http://localhost:8000` (sesuai `APP_URL` pada `.env`).

---

## ⏰ Perintah Artisan & Scheduler

Aplikasi ini memiliki tiga perintah Artisan khusus untuk modul Edukasi Bencana:

| Perintah | Jadwal (`routes/console.php`) | Fungsi |
| --- | --- | --- |
| `php artisan edukasi:backup {--path=}` | Harian pukul `02:00` | Membuat backup JSON ber-checksum SHA-256 untuk 18 tabel Edukasi Bencana (default di `storage/app/private/backups/education`). |
| `php artisan edukasi:restore {file} {--force}` | Manual | Memulihkan data 18 tabel Edukasi Bencana dari file backup JSON setelah verifikasi checksum SHA-256. |
| `php artisan edukasi:dispatch-reminders` | Setiap jam | Memeriksa dan menjadwalkan pengingat belajar bagi pengguna aktif tanpa mengirim ulang terlalu cepat. |

Untuk menjalankan scheduler di lingkungan pengembangan:
```bash
php artisan schedule:work
```

---

## 🧪 Pengujian & Formatting Kode

Menjalankan seluruh *test suite* PHPUnit:
```bash
composer test
```
Atau langsung menggunakan Artisan:
```bash
php artisan test --compact
```

Merapikan gaya penulisan kode PHP menggunakan Laravel Pint:
```bash
vendor/bin/pint
```

---

## 📱 Aplikasi Pendamping Flutter (Opsional)

Repositori ini juga menyertakan proyek klien mobile/multiplatform Flutter di folder `siagabencana_flutter/` yang terhubung ke endpoint JSON Laravel di atas:

```bash
cd siagabencana_flutter
flutter pub get
flutter run
```

---

## 📄 Lisensi

Proyek ini dirilis menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
