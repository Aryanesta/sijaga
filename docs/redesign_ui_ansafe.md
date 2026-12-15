---
Mode: Bahasa Indonesia
---

# ANSafe - UI Improvement

## Identifikasi Masalah
- Tampilan dashboard terkesan kaku, datar, dan ramai, serta posisi tabel mengalami layout shift (geser) saat filtering data.
- Ikon statistik dan kartu tampak tebal, kaku, serta kurang modern.

## Penyelesaian
- Mengimplementasikan UI modern bermotif glassmorphism/glossy dengan skema warna oranye soft (#FFE0B2) hingga bold (#FF9800).
- Memperbaiki layout tabel agar berukuran tetap (fixed & dynamic column-safe) guna mencegah pergeseran ukuran kolom saat pencarian/filter.
- Memperbarui ikon statistik menggunakan gaya lightweight line-art, dual-tone, dan latar belakang frosted glass.

## Checklist Kebutuhan
- [x] Styling & Color Palette: Primary gradient (#FFE0B2 ke #FF9800), card glassmorphism (rgba(255,255,255,0.75), backdrop-blur-12px, border soft-orange transparan, rounded-2xl).
- [x] Header & Sidebar: Top header (Judul, User Info, Avatar "S"), Sidebar glossy vertikal (#FF9800 ke #F57C00) berisi Navigasi Utama, Navigasi Bawah (Ruang Angsoka 1, Pemilih aplikasi, Keluar).
- [x] Stat Cards & Modern Icons: Top Cards (Total Pasien, Edukasi) & Risk Cards (Tinggi, Sedang, Rendah) menggunakan ikon lightweight line-art (Heroicons/Feather) dengan efek frosted glass/glowing.
- [x] Right Panel: Card "Pasien Risiko Tinggi" (list pasien + tombol "Lihat").
- [x] Widget Jam & Tanggal: full width di bawah judul halaman Dashboard, di atas stat cards; Light Glassmorphism (`bg-white/85`, `border-orange-100`, `text-slate-800`).
- [x] Widget Jam: jam analog mini (SVG jarum) + digit `font-mono` + `tabular-nums` (`HH:MM:SS`) di kiri; tanggal & pill shift di kanan.
- [x] Filter & Search Bar: Input pencarian, dropdown filter (Kamar, Risiko), dan tombol "Reset" dengan gaya rounded-xl dan orange focus glow.
- [x] Dynamic & Fixed Table Layout:
  - Container overflow-x-auto, table-layout: fixed, min-w-[900px].
  - Properti truncate (text-ellipsis whitespace-nowrap) + Tooltip kursor di seluruh sel data.
  - Lebar kolom diperkecil/dikunci: No (50px), No. RM (100px), Usia (60px), Aksi (90px), serta Nama Pasien & Diagnosis fleksibel (min-w-[150px]).
  - Animasi Dynamic Skeleton Loader saat data dimuat/difilter.

## Testing

##  Catatan Extra
- Kolom tabel: No, Nama Pasien, No. RM, Usia, Kamar/Bed, Diagnosis, Risiko Jatuh (Badge Glossy), Assessment Terakhir, Aksi.
- Badge tingkat risiko (Tinggi, Sedang, Rendah) dibuat dalam bentuk glossy pill.
