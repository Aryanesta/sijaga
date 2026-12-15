---
Mode: Bahasa Indonesia
---

# Redesign UI/UX Dashboard Utama dan Portal Modul

## Identifikasi Masalah
- Tampilan dashboard portal sebelumnya terkesan gelap/berat (*dark mode*), kurang sesuai dengan estetika modern yang terang, bersih, dan ramah pengguna[cite: 3, 4].
- Kartu modul dan panel profil membutuhkan latar belakang yang lebih cerah dengan aksen dekoratif abstrak (pendaran warna dan titik-titik) agar terlihat estetis tanpa mengurangi fokus data[cite: 4].

## Penyelesaian
- Mengubah skema warna utama menjadi **Light Aesthetic Theme** berbasis warna putih/krem sangat muda (`#FFFFFF` / `#FAFAFA`)[cite: 4].
- Menambahkan **Blurred Gradient Circles** (pendaran lingkaran pastel yang kabur) di sudut-sudut latar belakang untuk menciptakan nuansa *glowing* yang lembut[cite: 4].
- Menambahkan **Polkadot / Pola Dot Grid Decorative Pattern** serta aksen bintang/sparkle minimalis pada *background canvas*[cite: 4].
- Mengubah panel profil dan kartu modul menjadi gaya **Light Glassmorphic Cards** (putih transparan dengan pendaran bayangan lembut/soft shadow)[cite: 3, 4].

## Checklist Kebutuhan

### 1. Tata Letak Utama & Aksen Latar Belakang (Light Background Aesthetics)
- [ ] **Canvas Base**: Warna latar belakang putih bersih (`#FFFFFF`) atau krem pastel sangat lembut (`#FFFDFB`)[cite: 4].
- [ ] **Blurred Gradient Circles (Ambient Blur Glow)**:
  - Lingkaran pendaran warna pertama (misal: oranye soft/pink pastel `#FFE0B2` / `#FFD1DC`) diposisikan di latar belakang sudut kiri atas dengan `filter: blur(80px)` dan opasitas rendah (`0.3 - 0.5`)[cite: 4].
  - Lingkaran pendaran warna kedua (misal: biru soft `#E0F7FA`) di sudut kanan bawah dengan efek blur besar[cite: 4].
- [ ] **Polkadot / Dot Grid & Sparkles Accent**:
  - Pola titik-titik (*dot pattern grid*) transparan tipis (`opacity: 0.15`) di area latar belakang tengah[cite: 4].
  - Elemen dekoratif aksen *sparkles/bintang 4 sudut* minimalis berwarna pastel di sekitar kartu/pendaran[cite: 4].

### 2. Komponen Grid Modul (Light App Launcher Cards)
- [ ] Tampilkan 4 kartu modul utama dalam format *Responsive Grid*[cite: 3]:
  1. **Surgicare**: Kartu dengan ikon operasi/pembedahan & sentuhan warna tema khusus.
  2. **ANGSMART**: Kartu dengan ikon asuhan keperawatan & warna tema biru cerah.
  3. **ANSafe**: Kartu dengan ikon risiko jatuh/keselamatan & warna tema oranye glossy (`#FF9800`).
  4. **Manajemen Data Pasien**: Kartu dengan ikon rekam medis/folder pasien.
- [ ] **Styling Kartu Modul**:
  - Latar belakang putih bersih (`#FFFFFF`) dengan sudut melengkung halus (`rounded-2xl`).
  - *Border* tipis transparan (`border: 1px solid rgba(240, 240, 240, 0.8)`) dan *soft drop-shadow* (`box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04)`).
  - Efek *hover scale* (kartu terangkat naik sedikit dengan bayangan lebih tegas saat diarahkan kursor).
  - Teks nama modul berwarna gelap/tegas (`#1E293B`) di bagian bawah kartu[cite: 3].

### 3. Komponen Panel Profil Pengguna (Right Side Light Panel)
- [ ] **Container Panel**:
  - Gaya *Light Glassmorphism* (`background: rgba(255, 255, 255, 0.85)`, `backdrop-blur-md`, `border: 1px solid rgba(255, 255, 255, 0.6)`)[cite: 3, 4].
  - *Box Shadow* melayang yang lembut (`box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06)`), sudut `rounded-3xl`[cite: 3].
- [ ] **Header Profil**: Teks "Profil" berwarna gelap dengan ikon opsi minim di sudut kanan atas[cite: 3].
- [ ] **Avatar & User Info Utama**:
  - Foto avatar lingkaran dengan bingkai/ring aksen lembut[cite: 3].
  - Nama Lengkap Pengguna (misal: "DHANU SURYO NUGROHO") dengan warna teks utama gelap (`#0F172A`)[cite: 3].
  - Badge Status / Role (misal: "Administrator" / "Perawat") menggunakan *pill badge* berwarna pastel lembut[cite: 3].
- [ ] **Detail Informasi**:
  - Item 1: NIP / ID Pegawai (dengan ikon ID Card)[cite: 3].
  - Item 2: Email (dengan ikon Amplop/Mail)[cite: 3].
  - Item 3: Jabatan / Ruangan (dengan ikon Briefcase/Hospital)[cite: 3].
  - Dibungkus dalam kotak *row card* mini berwarna abu-abu/krem sangat muda (`#F8FAFC`)[cite: 3].
- [ ] **Tombol Logout**:
  - Tombol aksi berwarna kontras cerah (misal: gradien merah/coral soft) dengan efek *glossy* di bagian bawah panel[cite: 3].

## Testing
- [ ] Uji kerapihan dan kehalusan efek *pendaran blurred circle* dan *dot pattern* di berbagai resolusi layar agar tidak menutupi keterbacaan teks[cite: 4].
- [ ] Uji responsivitas grid kartu modul dan panel profil saat dibuka di layar Desktop, Laptop, dan Tablet[cite: 3].
- [ ] Uji kontras warna teks gelap terhadap latar belakang putih/krem agar memenuhi standar aksesibilitas (WCAG)[cite: 4].
- [ ] Verifikasi navigasi: Memastikan mengeklik kartu modul mengarahkan pengguna ke halaman yang sesuai.

## Catatan Extra
- **Daftar Modul Aktif**:
  1. `Surgicare` (Modul Bedah & Operasi)
  2. `ANGSMART` (Modul Asuhan & Handover Keperawatan)
  3. `ANSafe` (Modul Pencegahan Risiko Jatuh)
  4. `Manajemen Data Pasien` (Modul Master Data & Rekam Medis)