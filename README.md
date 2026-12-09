# 🛡️ SiagaBencana

Website **SiagaBencana** adalah aplikasi web berbasis **Laravel** untuk informasi kebencanaan, pemantauan cuaca & peringatan dini, peta evakuasi, panduan mitigasi, pelaporan kejadian, layanan darurat SOS, serta edukasi kesiapsiagaan gempa bumi dan tsunami yang berfokus pada wilayah **Kota Padang, Sumatera Barat**.

Selain antarmuka web berbasis Blade, aplikasi ini juga menyediakan endpoint JSON (`/api/*`) berbasis autentikasi sesi yang digunakan bersama aplikasi pendamping Flutter di direktori `siagabencana_flutter/`.

---

## ✨ Fitur Utama

### 1. Beranda & Informasi Kebencanaan (`/`)
- Pintasan cepat menuju peta evakuasi dan modul edukasi Gempa Bumi & Tsunami.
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

### 4. Edukasi Gempa Bumi & Tsunami (`/edukasi` — Wajib Login)
- **Materi Pembelajaran** terstruktur berdasarkan kategori **Gempa Bumi** dan **Tsunami** dengan pelacakan status selesai.
- **Simulasi Skenario Interaktif** bertahap beserta dukungan penyimpanan progres/draf dan evaluasi hasil.
- **Kuis Evaluasi** dengan perhitungan skor dan riwayat pengerjaan.
- **Misi Kesiapsiagaan** untuk melatih kesiapan mandiri/keluarga dengan pembaruan status progres.
- **Badge Pencapaian** dan **Riwayat Aktivitas Belajar**.
- **Pengingat Belajar** yang dapat dikonfigurasi preferensi frekuensinya oleh masing-masing pengguna.
- Proteksi anti akses lintas akun melalui middleware `education.own` (`RejectCrossAccountAccess`).

### 5. Portal Berita Kebencanaan (`/berita`)
- Daftar berita publik dengan dukungan artikel unggulan (*headline*), filter kategori (**Bencana**, **Peringatan Dini**, **Edukasi Kebencanaan**), serta halaman detail berita (`/berita/{slug}`).

### 6. Pelaporan Bencana (`/laporan`)
- Daftar laporan kejadian bencana yang dapat dipantau publik.
- Warga yang sudah login dapat mengirimkan laporan bencana melalui `/laporan/buat`.
- Mendukung status verifikasi (`pending`, `verified`, `rejected`) dan jenis sumber (`community`, `official`, `staff`).

### 7. Bantuan Darurat SOS
- Endpoint bagi pengguna terautentikasi untuk mengirim permintaan bantuan darurat beserta koordinat & alamat (`/api/sos`) dan melihat riwayat permintaan (`/api/sos/riwayat`).
- Status penanganan terdiri dari `menunggu`, `diproses`, dan `selesai`.

### 8. Autentikasi, Profil & Panel Petugas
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
