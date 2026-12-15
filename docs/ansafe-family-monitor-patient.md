# Ansafe Family Monitoring

## Identifikasi Masalah
- Pada module ANSafe di portal pasien, belum ada fitur **Family Monitoring**, fitur yang berisi materi edukasi tentang apa saja yang perlu dilakukan keluarga untuk memonitor keselamatan pasien (khususnya terkait risiko jatuh), beserta checklist pemahaman keluarga berdasarkan poin-poin materi tersebut.

## Tujuan
- Keluarga/pendamping pasien memiliki akses ke materi edukasi tentang cara memonitor keselamatan pasien (dengan fokus pencegahan risiko jatuh, sesuai konteks ANSafe), dan dapat menyatakan pemahamannya lewat checklist.
- Perawat dapat mengelola (tambah/ubah/hapus) konten materi dan poin checklist Family Monitoring, konsisten dengan pola pengelolaan materi yang sudah dirancang pada module Surgicare.
- Progres pengisian checklist Family Monitoring dapat dipantau oleh perawat, sebagaimana halnya SURG-N05 memantau progres checklist pemahaman pasien di Surgicare.

## Penyelesaian
- Implementasi backend untuk materi Family Monitoring (konten guide) dan checklist pemahaman keluarga, mengikuti pola CRUD materi yang sudah dirancang sebelumnya untuk Surgicare.
- Penyediaan akses baca (guide) dan tulis (centang checklist) untuk keluarga/pendamping di sisi pasien, terikat ke `admission_id` pasien terkait (konsisten dengan desain Medical Log).
- Penyediaan halaman monitoring bagi perawat untuk melihat progres checklist per pasien.
- Fitur family monitoring ditampilkan sebagai menu baru di halaman ansafe pasien.

## Ruang Lingkup

**Termasuk:**
- Konten materi (guide) Family Monitoring — dikelola oleh perawat.
- Checklist pemahaman keluarga berdasarkan poin materi — diisi mandiri oleh keluarga/pendamping.
- Halaman monitoring progres checklist bagi perawat.

**Tidak termasuk:**
- Evaluasi pemahaman berbentuk kuis (quiz) untuk Family Monitoring — di PRD, mekanisme kuis (Evaluasi Pemahaman) baru didefinisikan untuk Surgicare (SURG-P05); Family Monitoring di sini hanya mencakup checklist, bukan kuis, kecuali diminta terpisah.

## Rancangan Alur

### Sisi Perawat (Pengelolaan Materi)
1. Perawat membuka halaman pengelolaan materi Family Monitoring di ANSafe 
2. Perawat menambah/mengubah/menghapus materi beserta poin checklist-nya — mengikuti pola CRUD + konfirmasi delete yang sudah dirancang pada dokumen Surgicare Admin Backend.

### Sisi Pasien/Keluarga
1. Keluarga (lewat akun login pasien) membuka menu Family Monitoring.
2. Membaca materi yang tersedia.
3. Mencentang poin-poin checklist pemahaman sesuai materi yang sudah dibaca.
4. Centang tersimpan dengan referensi `admission_id` pasien yang sedang aktif.

### Sisi Perawat (Monitoring)
1. Perawat membuka halaman monitoring, memilih pasien.
2. Melihat progres checklist Family Monitoring pasien tersebut (berapa persen poin yang sudah dicentang).

## Checklist Kebutuhan

### 1. Keputusan Arsitektur
- [ ] Menu baru di Portal Pasien ANSafe terpisah (lihat Asumsi #1)

### 2. Pengelolaan Materi (Sisi Perawat)
- [ ] CRUD materi Family Monitoring (title, content, urutan)
- [ ] CRUD poin checklist per materi
- [ ] Delete materi/poin checklist dengan pesan konfirmasi (pola sama dengan Surgicare Admin Backend)
- [ ] Validasi input (field wajib, panjang maksimum) dan sanitasi konten (cegah XSS)

### 3. Pengisian Checklist (Sisi Keluarga/Pasien)
- [ ] Endpoint untuk menampilkan materi dan poin checklist ke pasien/keluarga
- [ ] Endpoint untuk mencentang/mengubah status checklist, tersimpan dengan `admission_id` aktif
- [ ] Validasi: tolak pengisian pada admission yang sudah `closed` (konsisten dengan desain Medical Log)
- [ ] Progress bar/indikator penyelesaian di sisi pasien

### 4. Monitoring (Sisi Perawat)
- [ ] Endpoint untuk melihat progres checklist Family Monitoring per pasien

### 5. Keamanan dan Penanganan Error
- [ ] Middleware otorisasi: hanya akun pasien (No. RM) yang login yang bisa mengisi checklist miliknya sendiri
- [ ] Middleware otorisasi: hanya perawat/admin yang bisa mengelola materi
- [ ] Response error konsisten untuk kasus admission tidak aktif, materi tidak ditemukan, dsb.

## Testing

### Unit Test
- [ ] Service CRUD materi dan poin checklist
- [ ] Service simpan/ubah hasil checklist keluarga
- [ ] Validasi penolakan pengisian checklist pada admission `closed`

### Integration/API Test
- [ ] Alur end-to-end: perawat buat materi → keluarga baca & centang → perawat lihat progres di monitoring
- [ ] Checklist ter-reset (kosong) saat admission baru (skenario re-admisi)
- [ ] Akses ditolak jika pasien mencoba mengisi checklist pasien lain

### Manual/UI Test
- [ ] Verifikasi materi tampil dengan baik dan mudah dibaca keluarga (termasuk pengguna lansia, sesuai kebutuhan aksesibilitas di PRD Bab 10)
- [ ] Verifikasi centang checklist tersimpan dan progress bar update dengan benar
- [ ] Verifikasi perawat dapat melihat progres checklist tiap pasien dengan jelas

## Kriteria Penerimaan (Definition of Done)
- Semua item checklist tercentang dan seluruh test lulus.
- Keluarga dapat membaca materi dan mengisi checklist pemahaman dengan lancar.
- Perawat dapat mengelola materi dan memantau progres checklist per pasien.
- Data checklist konsisten dengan desain admission-scoping (Medical Log).
- Setiap method memiliki dokumentasi.

## Catatan Extra
- Setiap method yang dibuat **wajib** disertai method documentation (tujuan, parameter, return value, dan exception/error yang mungkin terjadi).
- Semua penamaan file, properti, method, tabel, kolom, dan endpoint (kecuali konten halaman) menggunakan **bahasa Inggris**.
- Konten halaman (label, teks materi, teks dialog) tetap dalam bahasa Indonesia.
- Task ini **berkaitan langsung** dengan tiga dokumen sebelumnya:
  - *Surgicare Admin Backend* — pola CRUD materi & delete dengan konfirmasi yang dipakai di sini sama.
  - *Patient Medical Log (History)* — seluruh data checklist wajib terikat `admission_id` dan tunduk pada aturan admission `active`/`closed`.
  - *Manajemen Asesmen Risiko Jatuh Pasien* — sama-sama berada di bawah konteks ANSafe; pastikan konsisten dalam hal RBAC dan penamaan tabel (`ansafe_*`).
- Perlu koordinasi dengan tim produk untuk memperjelas status PRD terkait keberadaan Portal Pasien ANSafe, karena ini memengaruhi estimasi dan arsitektur secara signifikan.
