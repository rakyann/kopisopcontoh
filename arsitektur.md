🏗️ Arsitektur Sistem — Arahpulang Coffee WebDokumen ini menjelaskan struktur teknis, alur data, dan desain komponen untuk membangun website Arahpulang. Arsitektur dirancang agar ringan, cepat diakses melalui perangkat seluler (mobile-first), dan mudah dikelola oleh admin kedai.1. Diagram Arsitektur Tingkat Tinggi[ Pengguna (Mobile / Desktop) ]
               │
               ▼
[ Next.js Frontend (SSR / ISR) ] ◄──► [ Google Maps Embed / API ]
               │
               ├──► [ WhatsApp Click-to-Chat API (Reservasi / Order) ]
               │
               ▼
[ Headless CMS / Database (Supabase / Sanity) ]
   ├── Tabel: Menus (Kopi, Non-Kopi, Makanan)
   ├── Tabel: Events & Seasonal Specials
   ├── Tabel: Store Info (Jam Buka, Alamat, Fasilitas)
   └── Tabel: Testimonials (Ulasan Pelanggan)
2. Struktur Direktori Proyek (Next.js App Router)arahpulang-web/
├── public/
│   ├── images/              # Aset foto produk beresolusi tinggi (WebP)
│   └── fonts/               # Custom condensed display fonts
├── src/
│   ├── app/
│   │   ├── page.tsx         # Halaman Utama (Landing Page Editorial)
│   │   ├── menu/
│   │   │   └── page.tsx     # Halaman Katalog Menu Lengkap + Filter
│   │   ├── events/
│   │   │   └── page.tsx     # Halaman Agenda & Menu Musiman
│   │   ├── visit/
│   │   │   └── page.tsx     # Halaman Lokasi, Fasilitas & Reservasi
│   │   └── layout.tsx       # Root Layout (Navbar & Footer)
│   ├── components/
│   │   ├── ui/              # Komponen dasar (Button, Badge, Card, Modal)
│   │   ├── sections/        # Section halaman (Hero, Story, SignatureMenu, Gallery, Reviews)
│   │   └── features/        # Komponen interaktif (MenuFilter, TasteFinder, ReservationForm)
│   ├── lib/
│   │   ├── cms.ts           # Fungsi fetching data dari CMS/Database
│   │   └── utils.ts         # Helper format harga (IDR) & cek jam operasional
│   └── types/
│       └── index.ts         # Definisi TypeScript untuk Menu, Event, Review
└── tailwind.config.ts       # Konfigurasi Design Tokens (Warna & Font)
3. Skema Model Data (Database / CMS)A. Model MenuItemexport interface MenuItem {
  id: string;
  name: string;                  // Contoh: "Kopi Susu Arahpulang"
  slug: string;
  category: 'signature' | 'espresso' | 'manual-brew' | 'non-coffee' | 'food';
  description: string;           // Deskripsi rasa singkat (tasting notes)
  price: number;                 // Harga dalam Rupiah, misal: 25000
  imageUrl: string;
  isSignature: boolean;          // Tampil di section Signature Homepage
  isSeasonal: boolean;           // Tampil di highlight menu musiman
  tags: string[];                // Contoh: ["Creamy", "Best Seller", "Ice Only"]
  isAvailable: boolean;          // Status stok harian
}
B. Model StoreLocationexport interface StoreLocation {
  name: string;                  // "Arahpulang — Pusat"
  address: string;
  googleMapsUrl: string;
  embedMapUrl: string;
  whatsappNumber: string;        // Format: 62812xxxx
  operatingHours: {
    weekdays: string;            // "08:00 - 22:00 WIB"
    weekend: string;             // "08:00 - 23:30 WIB"
  };
  facilities: string[];          // ["High-Speed WiFi", "Power Outlets", "Indoor AC", "Outdoor Garden", "Musholla"]
}
C. Model EventItemexport interface EventItem {
  id: string;
  title: string;                 // Contoh: "Friday Night Acoustic & Slow Bar"
  date: string;
  time: string;
  description: string;
  bannerImage: string;
  ctaText: string;               // Contoh: "Reservasi Tempat"
}
4. Alur Fitur UtamaAlur Eksplorasi Menu & Pemesanan:
Pengunjung membuka section Signature Menu atau halaman /menu $\rightarrow$ Memfilter berdasarkan kategori/rasa $\rightarrow$ Dapat menekan tombol "Pesan via WhatsApp / Takeaway" yang otomatis menyusun format pesan pesanan.Alur Kunjungan & Reservasi Meja:
Pengunjung mengecek status buka kedai di bagian atas/bawah halaman $\rightarrow$ Melihat peta dan fasilitas parkir/Wi-Fi $\rightarrow$ Mengisi formulir reservasi singkat (Nama, Tanggal, Jam, Jumlah Orang) $\rightarrow$ Diteruskan ke WhatsApp Admin dengan pesan terformat rapi.Strategi Performa & SEO:Menggunakan format gambar .webp dengan lazy loading karena website sangat mengandalkan fotografi makanan dan minuman.Implementasi LocalBusiness Schema (JSON-LD) agar Arahpulang mudah ditemukan di pencarian lokal Google ("coffee shop terdekat").