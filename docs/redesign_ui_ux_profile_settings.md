---
Mode: Bahasa Indonesia
---

# Redesign UI/UX Halaman Settings & Profile

## Identifikasi Masalah
- Tampilan halaman Settings / Edit Profile saat ini masih menggunakan skema warna atau tata letak lama, sehingga tidak konsisten dengan tema *Light Aesthetic & Glassmorphism* yang sudah diterapkan pada dashboard utama dan modul ANSafe/ANGSMART.
- Formulir pengaturan profil terlihat padat dan kaku, serta belum dilengkapi dengan elemen dekoratif abstrak (*ambient blur & dot pattern*) yang selaras dengan halaman lainnya.

## Penyelesaian
- Menyelaraskan seluruh halaman Settings & Profile menggunakan **Light Aesthetic Theme** (latar belakang putih/krem lembut `#FFFFFF` / `#FAFAFA` dengan pendaran *blurred gradient circles* dan *dot grid pattern*).
- Menata ulang layout menjadi **2 Kolom (Card-Based Layout)**:
  - **Kolom Kiri**: *Profile Card Overview* (Foto Avatar besar, Tombol Unggah Foto, Status/Role Badge, dan Ringkasan Informasi Utama).
  - **Kolom Kanan**: *Settings Form Cards* berbasis Tab/Section (Pengaturan Informasi Pribadi, Keamanan/Sandi, dan Preferensi Notifikasi).
- Menggunakan komponen input, tombol, dan kartu bergaya **Light Glassmorphism** dengan sudut melengkung (`rounded-2xl`) dan bayangan lembut (*soft drop-shadow*).

## Checklist Kebutuhan

### 1. Layout Canvas & Aksen Latar Belakang
- [ ] **Canvas Base**: Warna latar belakang putih bersih (`#FFFFFF`) atau krem pastel sangat lembut (`#FFFDFB`).
- [ ] **Ambient Background Aesthetics**:
  - Pendaran *Blurred Gradient Circle* lembut (oranye/pink pastel) di sudut kiri atas dan biru soft di sudut kanan bawah (`filter: blur(80px)`, `opacity: 0.3`).
  - Pola titik-titik (*dot grid pattern*) transparan tipis (`opacity: 0.15`) sebagai pemanis latar belakang.

### 2. Side Panel - Profile Overview Card (Kolom Kiri)
- [ ] Card bergaya *Light Glassmorphism* (`background: rgba(255, 255, 255, 0.85)`, `backdrop-blur-md`, `border: 1px solid rgba(240, 240, 240, 0.8)`, `rounded-3xl`, `box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04)`).
- [ ] Avatar Pengguna ukuran besar dengan tombol *overlay hover* "Ubah Foto Profil".
- [ ] Teks Nama Lengkap (`font-semibold text-xl text-slate-800`) dan *Pill Badge* Role/Jabatan (misal: "Administrator" / "Perawat").
- [ ] Ringkasan Quick Info (NIP, Email, Ruangan/Dinas) dibungkus dalam *row card* mini berwarna abu-abu/krem soft (`#F8FAFC`).

### 3. Form Settings & Preferences (Kolom Kanan)
- [ ] Navigasi Tab / Section: **Informasi Pribadi**, **Keamanan & Kata Sandi**, dan **Preferensi Sistem**.
- [ ] Styling Input Field:
  - Input form menggunakan `border: 1px solid #E2E8F0`, `rounded-xl`, dan efek *focus ring* berwarna oranye soft (`focus:ring-2 focus:ring-orange-300`).
  - Label input yang tegas, rapi, dan mudah dibaca (`text-slate-700 font-medium`).
- [ ] Action Buttons:
  - Tombol "Simpan Perubahan" menggunakan *Primary Orange Gradient Button* (`linear-gradient(135deg, #FFE0B2 0%, #FF9800 100%)`) dengan efek *glossy* dan *hover elevation*.
  - Tombol "Batal" / "Reset" menggunakan *Outline/Secondary Soft Button*.

## Testing
- [ ] Uji responsivitas layout 2 kolom (Profile Overview vs Form) saat dibuka di layar Desktop, Laptop, dan Tablet (pindah ke 1 kolom stack pada layar seluler).
- [ ] Verifikasi konsistensi warna, font, dan elemen *glassmorphism* agar seragam dengan halaman dashboard utama.
- [ ] Uji fungsi unggah foto profil dan simpan perubahan data pada formulir.
- [ ] Uji kontras warna teks dan elemen input terhadap latar belakang agar memenuhi standar aksesibilitas (WCAG).

## Catatan Extra
- **Konsistensi Visual**: Pastikan elemen aksen (seperti warna oranye `#FF9800`, font family, dan pembulatan sudut `rounded-2xl`) persis sama dengan desain yang telah disetujui pada modul ANSafe dan Dashboard Utama.