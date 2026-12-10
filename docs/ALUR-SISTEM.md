# Panduan Alur Sistem NusantaraXR (AR & VR Wisata)

Dokumen ini ditulis untuk pemula yang baru pertama kali membuka proyek ini. Bacalah dari atas ke bawah: mulai dari gambaran besar, lalu peran pengguna, alur utama, dan terakhir struktur database. Semua diagram ditulis dengan [Mermaid](https://mermaid.js.org/), jadi langsung tampil sebagai gambar di GitHub.

## 1. Aplikasi ini untuk apa?

NusantaraXR adalah portal promosi destinasi wisata Indonesia. Pengunjung bisa melihat destinasi lewat **tur VR 360°**, **pratinjau model 3D AR**, brosur digital, lalu **memesan tiket** yang berupa **QR code**. Ada juga **chatbot** yang menjawab pertanyaan seputar destinasi. Di sisi pengelola, ada dashboard admin untuk mengelola destinasi, hotspot VR, verifikasi tiket di loket, dan analitik.

## 2. Teknologi yang dipakai

| Lapisan | Teknologi | Fungsinya |
|---|---|---|
| Backend | Laravel (PHP) | Routing, logika bisnis, autentikasi |
| Tampilan | Blade + Tailwind CSS | Halaman HTML yang dirender server |
| VR 360° | A-Frame + Three.js | Menampilkan panorama 360° dan hotspot |
| AR / 3D | Three.js + file `.glb` | Menampilkan model 3D destinasi |
| Peta | Leaflet | Peta lokasi destinasi |
| Tiket QR | qrcode.js dan html5-qrcode | Membuat QR di tiket dan memindainya di loket |
| Chatbot | Google Gemini API, dengan cadangan jawaban lokal | Menjawab pertanyaan pengunjung |
| Database | MySQL/MariaDB atau SQLite | Menyimpan destinasi, booking, ulasan, dll. |

## 3. Gambaran besar arsitektur

```mermaid
flowchart LR
    U["Pengunjung / Admin<br/>(browser)"] -->|"HTTP request"| R["routes/web.php"]
    R --> MW{"Middleware<br/>auth & role"}
    MW --> C["Controller<br/>PortalController<br/>AdminController<br/>AuthController<br/>ChatbotController"]
    C <--> M["Model Eloquent<br/>Destination, Booking,<br/>Review, Hotspot, User"]
    M <--> DB[("Database")]
    C --> V["View Blade<br/>resources/views"]
    V -->|"HTML + A-Frame/Three.js"| U
    C -->|"pertanyaan chatbot"| G["Google Gemini API"]
    G -->|"jawaban"| C
```

Cara membacanya: setiap klik di browser menjadi *request* yang dicocokkan oleh `routes/web.php`. Middleware memeriksa apakah pengguna sudah login dan punya peran yang sesuai. Controller mengambil atau menyimpan data lewat Model, lalu mengirim halaman (View) kembali ke browser.

## 4. Peran pengguna dan hak aksesnya

Peran disimpan di kolom `role` pada tabel `users`.

```mermaid
flowchart TB
    T["Tamu<br/>(belum login)"]
    V["visitor<br/>(pengunjung terdaftar)"]
    TO["ticket_officer<br/>(petugas loket)"]
    DM["destination_manager<br/>(pengelola destinasi)"]
    SA["super_admin"]

    T --> A1["Lihat destinasi, VR, AR, brosur"]
    T --> A2["Pesan tiket & bayar"]
    T --> A3["Tulis ulasan, tanya chatbot"]
    V --> A4["Semua akses tamu + lihat 'Tiket Saya'"]
    TO --> A5["Ubah status booking<br/>Verifikasi tiket via scan QR"]
    DM --> A6["Edit destinasi & hotspot VR<br/>Lihat analitik"]
    SA --> A7["Semua akses di atas<br/>+ tambah/hapus destinasi<br/>+ ubah peran pengguna"]
```

## 5. Alur utama

### 5a. Pengunjung memesan tiket sampai masuk lokasi

```mermaid
sequenceDiagram
    actor P as Pengunjung
    participant W as Portal Web
    participant DB as Database
    actor L as Petugas Loket

    P->>W: Buka beranda, pilih destinasi
    W->>DB: Ambil data destinasi
    P->>W: Coba tur VR 360° / AR 3D (opsional)
    P->>W: Isi form booking (nama, email, tanggal)
    W->>DB: Simpan booking + kode unik (NXR-XXXXXX)
    W-->>P: Arahkan ke halaman pembayaran
    P->>W: Klik konfirmasi pembayaran
    W->>DB: Ubah status booking menjadi "confirmed"
    W-->>P: Tampilkan e-tiket berisi QR code
    P->>L: Tunjukkan QR di lokasi
    L->>W: Scan QR di dashboard admin
    W->>DB: Cari booking berdasarkan kode
    W-->>L: Tiket valid / tidak ditemukan
```

### 5b. Chatbot menjawab pertanyaan

```mermaid
flowchart TD
    Q["Pengunjung mengetik pertanyaan"] --> API["POST /chatbot/ask<br/>(dibatasi 30 request/menit)"]
    API --> K{"Ada GEMINI API key<br/>di .env?"}
    K -->|"Ya"| G["Kirim pertanyaan + data destinasi<br/>ke Google Gemini"]
    G --> OK{"Gemini menjawab?"}
    OK -->|"Ya"| R["Kirim jawaban ke pengunjung"]
    OK -->|"Tidak"| LOC["Pakai jawaban lokal<br/>dari data destinasi"]
    K -->|"Tidak"| LOC
    LOC --> R
    R --> LOG["Simpan ke tabel chatbot_logs<br/>(untuk analitik)"]
```

### 5c. Pengelola mengatur konten destinasi

```mermaid
flowchart LR
    L["Login sebagai<br/>destination_manager"] --> D["/admin<br/>Dashboard"]
    D --> E["Edit destinasi<br/>(teks, foto, panorama 360°, file .glb)"]
    D --> H["Tambah / hapus hotspot VR<br/>(info, sejarah, tiket, foto)"]
    D --> AN["/analitik<br/>booking, ulasan, topik chatbot"]
    E --> P["Perubahan langsung tampil<br/>di portal publik"]
    H --> P
```

## 6. Struktur database (ERD)

```mermaid
erDiagram
    DESTINATIONS ||--o{ DESTINATION_HOTSPOTS : "punya"
    DESTINATIONS ||--o{ BOOKINGS : "dipesan lewat"
    DESTINATIONS ||--o{ REVIEWS : "diulas di"
    DESTINATIONS |o--o{ CHATBOT_LOGS : "ditanyakan di"

    USERS {
        string name
        string email
        string role "visitor, ticket_officer, destination_manager, super_admin"
    }
    DESTINATIONS {
        string name
        string slug
        enum category "alam, budaya, museum, desa_wisata, resor"
        string province
        decimal latitude
        decimal longitude
        string panorama_image "gambar VR 360"
        string ar_glb_file "model 3D AR"
        bool is_featured
    }
    DESTINATION_HOTSPOTS {
        int destination_id FK
        string title
        enum type "info, history, ticket, photo"
    }
    BOOKINGS {
        int destination_id FK
        string booking_code "kode di QR"
        string visitor_name
        date visit_date
        enum experience_source "portal, vr_tour, ar_preview"
        enum status "pending, confirmed"
    }
    REVIEWS {
        int destination_id FK
        string reviewer_name
        enum experience_type "kunjungan, vr_tour, ar_preview"
    }
    CHATBOT_LOGS {
        int destination_id FK "boleh kosong"
        string question
        string topic
        string mode "gemini atau local"
    }
```

## 7. Di mana mencari kodenya?

| Kalau ingin mengubah... | Buka file ini |
|---|---|
| Alamat URL / halaman baru | `routes/web.php` |
| Halaman publik, booking, tiket, analitik | `app/Http/Controllers/PortalController.php` |
| Dashboard admin, hotspot, verifikasi QR | `app/Http/Controllers/AdminController.php` |
| Login dan registrasi | `app/Http/Controllers/AuthController.php` |
| Chatbot | `app/Http/Controllers/ChatbotController.php` |
| Struktur tabel | `database/migrations/` |
| Data contoh | `database/seeders/` |
| Tampilan | `resources/views/` |

Diagram lain yang lebih formal (Use Case, DFD, ERD versi gambar) ada di folder [`docs/Diagram AR&VR`](./Diagram%20AR%26VR), dan tangkapan layar tiap halaman ada di [`docs/SC AR&VR`](./SC%20AR%26VR).

## 8. Menjalankan di komputer sendiri

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Isi `GEMINI_API_KEY` di `.env` jika ingin chatbot memakai Gemini. Tanpa key pun chatbot tetap berjalan dengan jawaban lokal.
