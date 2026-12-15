---
Mode: Bahasa Indonesia
---

# Refactor UI/UX Modul ANSafe & ANGSMART

## Identifikasi Masalah
- **Duplikasi Judul (ANSafe & ANGSMART)**:
  - Terdapat duplikasi judul yang redundan di kedua modul (terlihat pada sidebar, page title, dan sub-header di konten utama).
- **Ketidakkonsistenan Istilah Modul**:
  - Penamaan fitur sejenis tidak konsisten antar-modul, yaitu menggunakan istilah **"Aksi Cepat"** di modul ANSafe dan **"Akses Cepat"** di modul ANGSMART.
- **ANSafe (Dashboard)**:
  - Jarak (*spacing*) antar-tombol pada komponen Aksi Cepat di dashboard terlalu dekat/mepet.
- **ANGSMART (Dashboard & Rencana Keperawatan)**:
  - Visualisasi **Pie Chart** di dashboard terkesan Kuno/Kaku; legenda informasi (*Tindakan Belum Selesai, Evaluasi Tertunda, Rencana Keperawatan Aktif*) hanya menggunakan indikator titik warna biasa tanpa angka/persentase yang jelas.
  - Hirarki visual nama pasien aktif di halaman Rencana Keperawatan kalah menonjol dibanding sub-header "Rencana Keperawatan" yang redundan.

## Penyelesaian
- **Eliminasi Duplikasi Judul**:
  - Menghapus sub-header yang redundan di konten utama pada kedua modul (ANSafe dan ANGSMART).
- **Penyelarasan Istilah (Standardisasi Terminology)**:
  - Menyederhanakan dan menyelaraskan penamaan komponen menjadi satu istilah baku yang konsisten di kedua modul (disepakati menggunakan istilah **Aksi Cepat** / **Akses Cepat**).
- **ANGSMART (Modernisasi Pie Chart & Header Pasien)**:
  - Mengubah Pie Chart menjadi **Doughnut Chart Modern** (dengan sudut melengkung/rounded stroke & pusat ring berisi *total summary*) serta mengubah legenda titik warna menjadi **Badge / Legend Card Mini** yang menampilkan langsung jumlah data & persentase.
  - Menata ulang layout header Rencana Keperawatan menjadi 2 kolom: Informasi Pasien Aktif (Nama, No. RM, Bed) di sebelah kiri sebagai *Context Header Utama*, serta tombol "+ Tambah Diagnosa" di sebelah kanan.
- **ANSafe (Dashboard)**:
  - Menyesuaikan *spacing/gap* antar-tombol pada kartu Aksi Cepat agar lebih lega dan intuitif saat diklik.

## Checklist Kebutuhan
- [ ] **Sistem & Modul - Uniformity & Layout Clean**:
  - Eliminasi seluruh sub-judul yang redundan di bagian atas area konten pada modul ANSafe dan ANGSMART.
  - Standardisasi penamaan komponen menjadi konsisten di kedua modul (pilih salah satu: **Aksi Cepat** atau **Akses Cepat** di seluruh UI).
- [ ] **ANGSMART - Modern Pie/Doughnut Chart Dashboard**:
  - Ubah Pie Chart menjadi gaya *Doughnut Chart* dengan efek gradien warna yang lembut.
  - Tambahkan angka total utama tepat di tengah-tengah lingkaran chart (*Center Value*).
  - Redesign Legenda: Ganti titik warna statis menjadi **Kartu Ringkasan Mini / Interactive Badge List** yang menampilkan:
    - Nama Kategori (*Tindakan Belum Selesai, Evaluasi Tertunda, Rencana Keperawatan Aktif*)
    - Jumlah Pasien / Kasus (misal: `12 Kasus`)
    - Persentase % (misal: `45%`) dengan indikator warna bergaris (*pill indicator*) yang modern.
  - Tambahkan interaksi *hover effect* (efek highlight/enlarge pada sektor chart yang ditunjuk kursor).
- [ ] **ANGSMART - Refactor Header & Context Pasien**:
  - Penataan font Nama Pasien (`font-semibold text-xl`) beserta badge No. RM dan Bed yang tegas dan jelas.
  - Penempatan Tab Navigation (Diagnosa, Tujuan, Intervensi, Evaluasi) tepat di bawah detail pasien aktif.
- [ ] **ANSafe - Spacing & UI Aksi Cepat**:
  - Penambahan jarak antar-tombol (*gap/margin*, misal: `gap-3` atau `space-y-3`) pada kartu Aksi Cepat agar tidak terlalu mepet.

## Testing
- [ ] Verifikasi keterbacaan data pada Doughnut Chart dan Legenda ANGSMART (pastikan angka & persentase terlihat jelas tanpa perlu memindah kursor).
- [ ] Verifikasi konsistensi penamaan judul modul dan fitur (Aksi Cepat / Akses Cepat) di seluruh halaman ANSafe dan ANGSMART.
- [ ] Verifikasi tampilan header pada layar desktop dan tablet untuk memastikan informasi pasien dan tombol aksi sejajar dengan rapi tanpa duplikasi judul.
- [ ] Verifikasi komponen Aksi Cepat/Akses Cepat untuk memastikan jarak tombol seragam dan memiliki target sentuh (*click target*) yang nyaman.
- [ ] Uji kontras warna teks dan elemen chart terhadap latar belakang agar memenuhi standar aksesibilitas (WCAG).

## Catatan Extra
- **Kondisi Pasien ANGSMART**: Halaman saat ini menampilkan 1 pasien *default* (TEST_PASIEN_1 | No. RM 123456789123456789 | Bed 102) hingga fitur pemilihan pasien dari daftar selesai diintegrasikan.