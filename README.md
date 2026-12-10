<p align="center">
  <img src="docs/banner.svg" alt="NusantaraXR" width="100%">
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white">
  <img alt="A-Frame" src="https://img.shields.io/badge/A--Frame-VR-EF2D5E?style=for-the-badge&logo=aframe&logoColor=white">
  <img alt="Three.js" src="https://img.shields.io/badge/Three.js-3D-000000?style=for-the-badge&logo=threedotjs&logoColor=white">
  <img alt="Gemini" src="https://img.shields.io/badge/Gemini-AI-8E75B2?style=for-the-badge&logo=googlegemini&logoColor=white">
  <img alt="Lisensi" src="https://img.shields.io/badge/Lisensi-MIT-16A34A?style=for-the-badge">
    <img alt="Studi Kasus" src="https://img.shields.io/badge/Studi%20Kasus-BUKU%20SIM-0F766E?style=for-the-badge&logo=bookstack&logoColor=white">
</p>

<p align="center">
  <b>Portal promosi destinasi wisata Indonesia berbasis Augmented Reality & Virtual Reality, lengkap dengan pemesanan e-tiket QR dan chatbot AI.</b>
</p>

<p align="center">
  <a href="docs/ALUR-SISTEM.md">📘 Panduan Alur Sistem</a> ·
  <a href="#-fitur-utama">✨ Fitur</a> ·
  <a href="#️-tampilan-aplikasi">🖼️ Tampilan</a> ·
  <a href="#-menjalankan-secara-lokal">🚀 Instalasi</a> ·
  <a href="#-sitasi">📚 Sitasi</a>
</p>

---

## 📖 Tentang

**NusantaraXR** mengajak calon wisatawan *merasakan* destinasi sebelum berkunjung. Pengunjung bisa menjelajah panorama **VR 360°** dengan hotspot informasi, melihat **model 3D (AR)**, membaca brosur digital, lalu **memesan tiket** yang langsung terbit sebagai **QR code**. Petugas loket memindai QR untuk verifikasi, sedangkan pengelola memantau analitik pemasaran dan topik pertanyaan chatbot.

> [!TIP]
> **Baru belajar?** Mulailah dari [**Panduan Alur Sistem**](docs/ALUR-SISTEM.md). Panduan ini menjelaskan arsitektur, peran pengguna, alur proses, dan struktur database lewat diagram yang mudah diikuti.

## ✨ Fitur Utama

- **Tur VR 360°**: panorama interaktif dengan hotspot info, sejarah, tiket, dan foto
- **Pratinjau AR / 3D**: model `.glb` destinasi yang bisa diputar dan diperbesar
- **Booking & e-tiket QR**: pemesanan, konfirmasi pembayaran, lalu tiket QR siap dipindai
- **Verifikasi di loket**: petugas memindai QR langsung dari kamera perangkat
- **Chatbot AI**: menjawab pertanyaan pengunjung dengan Google Gemini, dengan cadangan jawaban lokal
- **Analitik pemasaran**: booking per sumber pengalaman (portal/VR/AR), ulasan, dan topik chatbot
- **Dwibahasa**: antarmuka Indonesia dan Inggris

## 👥 Peran Pengguna

| Peran | Yang bisa dilakukan |
|---|---|
| Tamu / `visitor` | Menjelajah destinasi, VR, AR, memesan tiket, menulis ulasan, melihat *Tiket Saya* |
| `ticket_officer` | Memverifikasi tiket lewat scan QR dan mengubah status booking |
| `destination_manager` | Mengedit destinasi dan hotspot VR, melihat analitik |
| `super_admin` | Semua akses, menambah/menghapus destinasi, mengatur peran pengguna |

## 🖼️ Tampilan Aplikasi

<table>
<tr><td width="50%" align="center"><img src="docs/SC%20AR%26VR/01_guest_beranda.png" alt="Beranda portal"><br><sub><b>Beranda portal</b></sub></td><td width="50%" align="center"><img src="docs/SC%20AR%26VR/04_guest_vr_360.png" alt="Tur VR 360°"><br><sub><b>Tur VR 360°</b></sub></td></tr>
<tr><td width="50%" align="center"><img src="docs/SC%20AR%26VR/05_guest_ar_3d_model.png" alt="Pratinjau model 3D (AR)"><br><sub><b>Pratinjau model 3D (AR)</b></sub></td><td width="50%" align="center"><img src="docs/SC%20AR%26VR/07_guest_tiket_qr.png" alt="E-tiket QR"><br><sub><b>E-tiket QR</b></sub></td></tr>
<tr><td width="50%" align="center"><img src="docs/SC%20AR%26VR/15_loket_dashboard_verifikasi_qr.png" alt="Verifikasi QR di loket"><br><sub><b>Verifikasi QR di loket</b></sub></td><td width="50%" align="center"><img src="docs/SC%20AR%26VR/14_pengelola_analitik.png" alt="Analitik pemasaran"><br><sub><b>Analitik pemasaran</b></sub></td></tr>
</table>

Tangkapan layar lain ada di folder [`docs/SC AR&VR`](docs/SC%20AR%26VR). Diagram formal (Use Case, Flowchart, DFD, ERD) ada di [`docs/Diagram AR&VR`](docs/Diagram%20AR%26VR).

## 🧭 Gambaran Arsitektur

```mermaid
flowchart LR
    P["Pengunjung"] --> PORTAL["Portal destinasi"]
    PORTAL --> VR["Tur VR 360°"]
    PORTAL --> AR["Model 3D AR"]
    PORTAL --> BK["Booking"] --> PAY["Konfirmasi bayar"] --> QR["E-tiket QR"]
    QR --> LKT["Scan di loket"]
    PORTAL --> BOT["Chatbot"] --> GEM["Google Gemini"]
    ADM["Pengelola & admin"] --> DASH["Dashboard: destinasi, hotspot, analitik"]
```

Penjelasan lengkap setiap alur, beserta diagram status dan ERD, ada di [**docs/ALUR-SISTEM.md**](docs/ALUR-SISTEM.md).

## 🛠️ Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Tampilan | Blade, Tailwind CSS 4 |
| VR / 3D | A-Frame 1.6, Three.js |
| Peta | Leaflet |
| QR | qrcode.js (membuat), html5-qrcode (memindai) |
| AI | Google Gemini API |
| Database | MySQL/MariaDB atau SQLite |

## 🚀 Menjalankan Secara Lokal

**Prasyarat:** PHP 8.3+, Composer 2, Node.js 20 atau lebih baru, dan MySQL/MariaDB (misalnya lewat XAMPP). SQLite juga bisa dipakai untuk mencoba.

```bash
git clone https://github.com/yeriksinggalen/ar-vr.git
cd ar-vr
composer install
npm install
cp .env.example .env          # sesuaikan koneksi database
php artisan key:generate
php artisan migrate --seed    # membuat tabel dan data contoh
php artisan storage:link
npm run build
php artisan serve             # buka http://127.0.0.1:8000
```

Isi `GEMINI_API_KEY` di `.env` jika ingin chatbot memakai Gemini. Tanpa key pun chatbot tetap menjawab dengan data lokal.


**Akun demo** (dibuat oleh seeder, hanya untuk komputer lokal):

| Peran | Login | Kata sandi |
|---|---|---|
| Super admin | `admin@nusantaraxr.id` | `1234567890` |
| Pengelola destinasi | `pengelola@nusantaraxr.id` | `1234567890` |
| Petugas loket | `loket@nusantaraxr.id` | `1234567890` |
| Wisatawan | `wisatawan@nusantaraxr.id` | `1234567890` |

## 📁 Struktur Proyek

```
app/
├── Http/Controllers/   # logika halaman
├── Models/             # model Eloquent (tabel database)
routes/web.php           # daftar URL
database/
├── migrations/         # struktur tabel
└── seeders/            # data contoh
resources/views/        # tampilan Blade
docs/
├── ALUR-SISTEM.md      # panduan alur sistem untuk pemula
├── Diagram AR&VR/      # Use Case, DFD, ERD (PNG/PDF/draw.io)
├── SC AR&VR/           # tangkapan layar per peran
└── banner.svg
```

## 📚 Sitasi

Repositori ini dipakai sebagai studi kasus dalam buku **Sistem Informasi Manajemen (BUKU SIM)**. Jika Anda merujuknya, gunakan format berikut:

```text
Yerik Afrianto Singgalen. (2026). NusantaraXR: Portal Promosi Destinasi Wisata Berbasis AR dan VR [Perangkat lunak]. GitHub. https://github.com/yeriksinggalen/ar-vr
```

## ⚖️ Lisensi

Dirilis di bawah [Lisensi MIT](LICENSE). Anda bebas memakai, memodifikasi, dan membagikan kode ini, termasuk untuk pembelajaran, asalkan mencantumkan nama pengembang dan menyertakan teks lisensi.

## 👤 Pengembang

**Yerik Afrianto Singgalen**. Karya inovasi sistem informasi pariwisata.

Lihat juga karya lain dalam seri ini: [GeoTour](https://github.com/yeriksinggalen/geotour) · [TourCom](https://github.com/yeriksinggalen/tourcom) · [TourDev](https://github.com/yeriksinggalen/tourdev) · [TourLink](https://github.com/yeriksinggalen/tourlink) · [Tourism360](https://github.com/yeriksinggalen/tourism360) · [UrbanCap](https://github.com/yeriksinggalen/urbancap)

---

<p align="center"><sub>Dibuat dengan Laravel · Dokumentasi alur sistem ada di <a href="docs/ALUR-SISTEM.md">docs/ALUR-SISTEM.md</a></sub></p>
