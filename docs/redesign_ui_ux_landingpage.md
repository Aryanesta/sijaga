---
Mode: Bahasa Indonesia
---

# Design UI/UX Landing Page Utama System Healthcare

## Identifikasi Masalah
- Diperlukan *landing page* publik/internal yang profesional, modern, dan tepercaya untuk mengenalkan ekosistem layanan kesehatan digital terpadu (Surgicare, ANGSMART, ANSafe, & Manajemen Data Pasien).
- Aset gambar/foto layanan medis saat ini belum tersedia di lokal folder proyek, sehingga memerlukan *placeholder* warna/gradasi yang sesuai dengan skema tema *Light Glassmorphism*.

## Penyelesaian
- Mengadaptasi tata letak *landing page* medis modern (struktur: Navbar, Hero Section, Feature Highlights dengan aksen DNA, Path/Step Cards, Total Care Model, Testimonials, Article Insights, dan Footer)[cite: 6].
- Menggunakan skema warna **Modern Medical Light Theme** (putih bersih `#FFFFFF`, biru medis `#0288D1` / `#29B6F6`, dan aksen oranye soft `#FFE0B2` / `#FF9800`).
- Semua area gambar visual diisi sementara menggunakan **Color Box Placeholders / CSS Gradients** bertema medis (misal: `bg-gradient-to-r from-blue-100 to-sky-200`) sampai file gambar fisik diunggah.

## Checklist Kebutuhan

### 1. Header & Navigation Bar
- [ ] Brand Logo di kiri atas ("System Healthcare / MedixWeb")[cite: 6].
- [ ] Navigasi Menu: Home, Services/Modul, About Us, Patient Care, Insights[cite: 6].
- [ ] Tombol CTA Utama: "Book Appointment" / "Masuk Sistem" dengan gaya *Glossy Pill Button*[cite: 6].

### 2. Hero Section (Banner Utama)
- [ ] **Tagline / Headline**: "Your Trusted Partner in Modern Healthcare" & Sub-headline layanan kesehatan terpadu[cite: 6].
- [ ] **Action Buttons**: Tombol "Get Started" dan elemen floating widget ringkasan/rating[cite: 6].
- [ ] **Image Area (Hero Right)**: Diberi *placeholder* berupa kotak ber-border halus dengan warna gradasi `bg-gradient-to-br from-sky-100 via-blue-50 to-orange-50` berukuran penuh (`min-h-[400px] rounded-3xl`)[cite: 6].

### 3. Feature Highlights & Aksen Untaian DNA
- [ ] Latar belakang bagian dihiasi dengan **Watermark/Ilustrasi Untaian DNA** ber-opacity halus (`opacity-10`) atau SVG vektor untaian DNA[cite: 6].
- [ ] Teks penjelasan singkat keunggulan modul terintegrasi (Surgicare, ANGSMART, ANSafe)[cite: 6].
- [ ] Modul Stats / Feature Badges:
  - Card 1: `50+ Dokter & Tenaga Medis`[cite: 6].
  - Card 2: `Pencegahan Risiko Jatuh (ANSafe)`[cite: 6].
  - Card 3: `Asuhan Keperawatan Digital (ANGSMART)`[cite: 6].

### 4. Simplified Path to Comprehensive Medical Care
- [ ] Layout 2 Kolom: Sisi kiri daftar nilai utama (Compassion, Collaboration, Innovation, Precision) dan sisi kanan area kartu visual[cite: 6].
- [ ] **Image Placeholder Grid**: Kotak *placeholder* berwarna soft pastel (`bg-sky-100 rounded-2xl`) untuk menampung gambar fasilitas/tim medis[cite: 6].
- [ ] Card Highlight Kanan: Banner biru glossy berisi pernyataan komitmen standar pelayanan pasien[cite: 6].

### 5. The Total Care™ Model (Featured Banner Section)
- [ ] Kartu banner besar di bagian tengah dengan gaya *Glassmorphism/Soft Overlay*[cite: 6].
- [ ] **Main Image Placeholder**: Area gambar berukuran lebar (`w-full h-80 rounded-2xl`) dengan warna dasar `bg-slate-100` dan teks placeholder "Gambar Fasilitas/Total Care Model"[cite: 6].

### 6. Testimonials & Community Stories
- [ ] Section Header: "Real Stories, Real Healing — From Our Community"[cite: 6].
- [ ] Grid Kartu Testimoni Pasien/Tenaga Medis:
  - Card 1: Testimoni Pasien A + *Placeholder Avatar* (lingkaran warna `bg-blue-200`)[cite: 6].
  - Card 2 (Featured): Testimoni Highlight dengan kartu biru *glassmorphism* dan foto dokter/pasien (`bg-gradient-to-b from-sky-400 to-blue-600`)[cite: 6].
  - Card 3: Testimoni Pasien B + *Placeholder Avatar*[cite: 6].

### 7. Article & Insights Section
- [ ] Section Header: "Explore Expert Insights for a Healthier, Happier Life"[cite: 6].
- [ ] Grid 3-4 Kartu Artikel/Edukasi Kesehatan:
  - Setiap kartu memiliki **Image Placeholder Top** (`h-48 w-full bg-slate-200 rounded-t-xl`)[cite: 6].
  - Judul artikel, deskripsi singkat, serta link "Read More"[cite: 6].

### 8. Footer Section
- [ ] Top Footer CTA: "Stay ahead of your health journey" + Form Input Email Newsletter[cite: 6].
- [ ] Multi-column Navigation Links: Services, About, Resources, Legal[cite: 6].
- [ ] Copyright & Social Media Links di bagian paling bawah[cite: 6].

### 9. Scroll-Triggered Interactions & Animations
- [ ] **Smooth Scroll**: Terapkan `scroll-smooth` pada navigasi utama agar transisi antar-section terasa halus saat menu diklik.
- [ ] **Sticky Glassmorphic Header**: Buat Navbar tetap menempel di atas (`sticky top-0`) saat di-scroll dengan efek *backdrop blur* halus.
- [ ] **Scroll Reveal Animations**:
  - Terapkan animasi *fade-in-up* (elemen muncul perlahan dari bawah ke atas) saat pengguna melakukan scroll pada kartu modul, testimoni, dan artikel.
  - Gunakan library animasi seperti `Framer Motion` atau `AOS (Animate On Scroll)`.
- [ ] **Back-to-Top Floating Button**: Tampilkan tombol mengapung (*floating button*) di sudut kanan bawah yang hanya muncul ketika halaman di-scroll ke bawah lebih dari 300px.

### 10. Custom Scrollbar Styling (Tipis & Semi-Transparan)
- [ ] **Lebar & Ukuran Scrollbar**: Atur lebar scrollbar utama dan container overflow agar ramping/tipis (misal: `6px` hingga `8px`).
- [ ] **Desain Thumb (Penggeser)**:
  - Beri warna aksen yang sedikit transparan (`rgba(0, 0, 0, 0.2)` untuk tema terang atau `rgba(255, 152, 0, 0.4)` untuk aksen oranye).
  - Terapkan efek *rounded* penuh (`border-radius: 9999px`) agar sudut penggeser melengkung halus.
  - Tambahkan efek *hover*: tingkatkan opasitas warna saat kursor diarahkan ke scrollbar (misal: `rgba(0, 0, 0, 0.4)`).
- [ ] **Desain Track (Latar Belakang Scrollbar)**: Buat latar belakang *track* sepenuhnya transparan (`background: transparent`).
- [ ] **Penerapan Kode CSS Native / Tailwind**:
  ```css
  /* Custom Scrollbar Webkit (Chrome, Safari, Edge) */
  ::-webkit-scrollbar {
    width: 6px;
    height: 6px;
  }
  ::-webkit-scrollbar-track {
    background: transparent;
  }
  ::-webkit-scrollbar-thumb {
    background: rgba(0, 0, 0, 0.15);
    border-radius: 10px;
  }
  ::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 0, 0, 0.3);
  }

  /* Support Firefox */
  * {
    scrollbar-width: thin;
    scrollbar-color: rgba(0, 0, 0, 0.2) transparent;
  }

## Testing
- [ ] Uji responsivitas seluruh bagian landing page dari layar Desktop hingga Seluler[cite: 6].
- [ ] Memastikan seluruh area gambar bertukar dengan rapi dari *color placeholder* ketika file gambar asli diunggah ke folder aset[cite: 6].
- [ ] Uji kontras warna teks terhadap latar belakang putih dan aksen biru/oranye[cite: 6].
- [ ] Verifikasi fungsi navigasi smooth scroll pada menu header[cite: 6].

## Catatan Extra
- **Penanganan Gambar Sementara**:
  - Semua tag `<img>` sementara dipasang kelas `bg-slate-200` atau `bg-gradient-to-r from-blue-100 to-sky-100` dengan rasio aspek tetap (`aspect-video` atau `aspect-square`) agar tata letak tidak bergeser (*layout shift*) sebelum gambar asli diisi[cite: 6].