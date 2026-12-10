import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';

const outDir = '/Volumes/Data/KARYA INOVASI/DOK AR&VR/Diagram AR&VR';
if (!fs.existsSync(outDir)) fs.mkdirSync(outDir, { recursive: true });

const CHROME = '/Users/estonia/.cache/puppeteer/chrome/mac_arm-127.0.6533.88/chrome-mac-arm64/Google Chrome for Testing.app/Contents/MacOS/Google Chrome for Testing';

const diagrams = [
  {
    name: '01_Use_Case_Diagram',
    title: 'Use Case Diagram — NusantaraXR Portal PraWisata AR & VR',
    mermaid: `flowchart LR
      subgraph Actors_Left["Aktor Pengunjung"]
        Guest(("Pengunjung<br/>(Guest)"))
        Visitor(("Wisatawan<br/>(Login)"))
      end

      subgraph System["Sistem NusantaraXR (Portal PraWisata AR & VR)"]
        UC1(["Jelajah & Filter Destinasi (ID/EN)"])
        UC2(["Tur VR 360° & Hotspot"])
        UC3(["Preview AR 3D (.glb) & Brosur AR"])
        UC4(["Tanya Chatbot PraWisata AI"])
        UC5(["Booking Tiket & Pembayaran"])
        UC6(["Lihat E-Tiket QR & Tiket Saya"])
        UC7(["Kirim Ulasan Pengalaman"])
        UC8(["Kelola Destinasi & Upload Media"])
        UC9(["Kelola Hotspot VR 360°"])
        UC10(["Lihat Analitik & Chatbot Logs"])
        UC11(["Verifikasi QR & Status Booking"])
        UC12(["Tambah / Hapus Destinasi"])
        UC13(["Kelola User & RBAC"])
      end

      subgraph Actors_Right["Aktor Pengelola & Sistem"]
        Manager(("Pengelola<br/>Destinasi"))
        Officer(("Petugas<br/>Loket"))
        Admin(("Super<br/>Admin"))
      end

      Guest --- UC1
      Guest --- UC2
      Guest --- UC3
      Guest --- UC4
      Guest --- UC5

      Visitor --- UC5
      Visitor --- UC6
      Visitor --- UC7

      UC8 --- Manager
      UC9 --- Manager
      UC10 --- Manager
      UC11 --- Officer
      UC12 --- Admin
      UC13 --- Admin
      UC8 -.-> Admin
      UC10 -.-> Admin
      UC11 -.-> Admin`
  },
  {
    name: '02_Flowchart_Alur_Pengunjung',
    title: 'Flowchart — Alur Pengunjung & Pemesanan Tiket NusantaraXR',
    mermaid: `flowchart TD
      A(["Mulai"]) --> B["Buka Beranda NusantaraXR<br/>Pilih Bahasa ID/EN & Filter Kategori"]
      B --> C["Buka Halaman Detail Destinasi<br/>Info, Harga Tiket, Peta, Ulasan"]
      C --> D{"Pilih Fitur Pra-Wisata"}
      D -->|"VR 360°"| E["Tur Panorama 360° & Hotspot"]
      D -->|"AR 3D / Brosur"| F["Preview WebAR .glb / Brosur AR"]
      D -->|"Chatbot AI"| G["Tanya Asisten AI<br/>Rute Google Maps, Tiket, FAQ"]
      E --> H{"Ingin Booking Tiket?"}
      F --> H
      G --> H
      D -->|"Langsung Booking"| H
      H -->|"Tidak"| Z(["Selesai"])
      H -->|"Ya"| I["Isi Form Booking<br/>Tanggal, Jumlah, Data Pengunjung"]
      I --> J["Halaman Pembayaran & Konfirmasi"]
      J --> K["Terbit E-Tiket QR Code"]
      K --> L["Verifikasi QR oleh Petugas Loket"]
      L --> Z`
  },
  {
    name: '03_DFD_Level_0_Context',
    title: 'DFD Level 0 (Context Diagram) — NusantaraXR',
    mermaid: `flowchart LR
      Visitor["Pengunjung &<br/>Wisatawan"]
      Manager["Pengelola<br/>Destinasi"]
      Officer["Petugas<br/>Loket"]
      Admin["Super<br/>Admin"]

      Sys(("0<br/>Sistem Portal<br/>PraWisata AR & VR<br/>NusantaraXR"))

      Gemini["Gemini AI API"]
      Maps["Google Maps<br/>Eksternal"]

      Visitor -->|"Request VR/AR, Booking, Chat"| Sys
      Sys -->|"Panorama, 3D Model, E-Tiket QR, Jawaban AI"| Visitor

      Manager -->|"Data Destinasi, 360°, .glb, Hotspot"| Sys
      Sys -->|"Laporan Analitik & Status Konten"| Manager

      Officer -->|"Scan / Kode QR E-Tiket"| Sys
      Sys -->|"Status Validasi Tiket"| Officer

      Admin -->|"Kelola User, RBAC, Destinasi"| Sys
      Sys -->|"Dashboard & Analitik Sistem"| Admin

      Sys -->|"Prompt Konteks Destinasi"| Gemini
      Gemini -->|"Respons Asisten AI"| Sys

      Sys -->|"Koordinat Lat/Long"| Maps
      Maps -->|"Link Rute Navigasi"| Sys`
  },
  {
    name: '04_DFD_Level_1',
    title: 'DFD Level 1 — NusantaraXR',
    mermaid: `flowchart LR
      User["Pengunjung /<br/>Wisatawan"]
      Staff["Pengelola / Loket /<br/>Super Admin"]

      P1(("1.0<br/>Autentikasi &<br/>RBAC"))
      P2(("2.0<br/>Portal & Viewer<br/>VR 360° / AR 3D"))
      P3(("3.0<br/>Booking, Bayar<br/>& E-Tiket QR"))
      P4(("4.0<br/>Chatbot<br/>PraWisata AI"))
      P5(("5.0<br/>Manajemen Konten<br/>& Analitik"))

      D1[(D1: users)]
      D2[(D2: destinations & hotspots)]
      D3[(D3: bookings)]
      D4[(D4: chatbot_logs & reviews)]
      D5[(D5: Public Storage<br/>360° / .glb / img)]

      User --> P1
      Staff --> P1
      P1 <--> D1

      User --> P2
      P2 <--> D2
      P2 <--> D5

      User --> P3
      Staff --> P3
      P3 <--> D3

      User --> P4
      P4 <--> D2
      P4 --> D4

      Staff --> P5
      P5 <--> D2
      P5 <--> D3
      P5 <--> D4
      P5 <--> D5`
  },
  {
    name: '05_ERD_Database',
    title: 'Entity Relationship Diagram (ERD) — Database NusantaraXR',
    mermaid: `erDiagram
      USERS {
        bigint id PK
        string name
        string email UK
        string role
        string password
      }
      DESTINATIONS {
        bigint id PK
        string name
        string slug UK
        string category
        string province
        string city
        decimal latitude
        decimal longitude
        integer ticket_domestic
        integer ticket_foreign
        string panorama_image
        string ar_glb_file
        string thumbnail_image
        integer view_count
        integer vr_sessions_count
        integer ar_sessions_count
      }
      BOOKINGS {
        bigint id PK
        bigint destination_id FK
        string booking_code UK
        string visitor_name
        string visitor_email
        string visitor_phone
        date visit_date
        integer quantity
        integer total_price
        string experience_source
        string status
      }
      REVIEWS {
        bigint id PK
        bigint destination_id FK
        string reviewer_name
        integer rating
        string experience_type
        text comment
      }
      CHATBOT_LOGS {
        bigint id PK
        bigint destination_id FK
        text question
        string topic
        string mode
        string language
      }

      DESTINATIONS ||--o{ BOOKINGS : "memiliki"
      DESTINATIONS ||--o{ REVIEWS : "memiliki"
      DESTINATIONS ||--o{ CHATBOT_LOGS : "dicatat_untuk"`
  }
];

(async () => {
  const browser = await puppeteer.launch({
    headless: true,
    executablePath: CHROME,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  });
  for (const d of diagrams) {
    const page = await browser.newPage();
    await page.setViewport({ width: 1600, height: 1100, deviceScaleFactor: 2 });
    const html = `<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { margin: 0; padding: 32px; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #ffffff; }
  h1 { font-size: 20px; color: #0f172a; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #f59e0b; }
  #out { display: flex; justify-content: center; }
</style>
<script type="module">
  import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@11/dist/mermaid.esm.min.mjs';
  mermaid.initialize({ startOnLoad: false, theme: 'default', securityLevel: 'loose' });
  window.renderMermaid = async (code) => {
    const { svg } = await mermaid.render('m_' + Date.now(), code);
    document.getElementById('out').innerHTML = svg;
  };
</script>
</head>
<body>
  <h1>${d.title}</h1>
  <div id="out"></div>
</body>
</html>`;

    await page.setContent(html, { waitUntil: 'networkidle0', timeout: 30000 });
    await page.waitForFunction(() => typeof window.renderMermaid === 'function', { timeout: 20000 });
    await page.evaluate((code) => window.renderMermaid(code), d.mermaid);
    await page.waitForSelector('#out svg', { timeout: 15000 });
    await new Promise(r => setTimeout(r, 500));

    const pngPath = path.join(outDir, `${d.name}.png`);
    const pdfPath = path.join(outDir, `${d.name}.pdf`);

    await page.screenshot({ path: pngPath, fullPage: true });
    await page.pdf({ path: pdfPath, format: 'A4', landscape: true, printBackground: true });
    console.log(`✅ Exported ${d.name}.png & ${d.name}.pdf`);
    await page.close();
  }

  await browser.close();
})();
