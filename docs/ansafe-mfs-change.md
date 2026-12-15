# Manajemen Asesmen Risiko Jatuh Pasien

## Identifikasi Masalah
- Fitur asesmen risiko jatuh saat ini berada di **portal pasien** pada module Ansafe, sehingga pasien dapat mengisi asesmen risiko jatuhnya sendiri (self-assessment).
- Secara klinis, ini keliru: asesmen risiko jatuh **wajib dinilai oleh perawat** berdasarkan observasi dan penilaian profesional (mis. skala Morse/Humpty Dumpty), bukan persepsi subjektif pasien.
- Belum ada validasi otorisasi yang memastikan hanya perawat yang bisa mengisi/mengubah data asesmen ini.

## Tujuan
- Akses untuk mengisi, mengubah, dan melihat asesmen risiko jatuh **dipindahkan sepenuhnya ke sisi perawat** (portal admin/perawat Ansafe).
- Pasien **tidak lagi memiliki kemampuan untuk mengisi atau mengubah** data asesmen risiko jatuhnya sendiri.
- Data asesmen tetap terikat ke periode rawat (`admission_id`) yang sedang berjalan.
-
## Penyelesaian
- Menghapus/menonaktifkan akses tulis asesmen risiko jatuh dari portal pasien.
- Implementasi CRUD asesmen risiko jatuh sepenuhnya di sisi portal perawat, dengan validasi bahwa hanya user berrole `nurse`/`admin` yang bisa create/update.
- Penyesuaian skema data agar asesmen terikat ke `admission_id` pasien yang sedang aktif (mengikuti desain admission-scoping pada Medical Log).

## Ruang Lingkup
- Pemindahan seluruh kemampuan input asesmen risiko jatuh dari portal pasien ke portal perawat.
- Penyesuaian otorisasi endpoint asesmen risiko jatuh.
- Penyesuaian skema data asesmen agar mengacu ke `admission_id`.
- Pasien tidak diberi akses untuk melihat (read-only) hasil asesmen risiko jatuhnya di portal pasien.
- Asesmen risiko jatuh diisi ulang oleh perawat secara berkala per periode rawat (bukan sekali isi lalu berlaku selamanya).
- Mengikuti desain Medical Log: setiap asesmen baru hanya bisa dibuat pada admission berstatus `active`; percobaan input pada admission yang sudah `closed` harus ditolak.

## Rancangan Alur

1. Perawat login ke portal Ansafe, memilih menu asesmen risiko jatuh.
2. Perawat mengisi/mengubah form asesmen risiko jatuh untuk pasien tersebut.
3. Sistem menyimpan data asesmen dengan referensi `admission_id` pasien yang sedang aktif, beserta `assessed_by` (user id perawat yang mengisi) untuk keperluan akuntabilitas.

## Checklist Kebutuhan

### 1. Pencabutan Akses dari Portal Pasien
- [ ] Hapus tampilan form input asesmen risiko jatuh dari portal pasien
- [ ] Nonaktifkan endpoint create/update asesmen risiko jatuh untuk role pasien (baik dari sisi UI maupun validasi backend — jangan hanya menyembunyikan tombol di UI)

### 2. Implementasi di Portal Perawat
- [ ] Judul halaman asesmen risiko jatuh sebelumnya berubah menjadi Master MFS, sedangkan judul asesmen risiko jatuh dipakai untuk halaman isi asesmen pasien
- [ ] Endpoint create asesmen risiko jatuh, hanya bisa diakses role `nurse`/`admin`
- [ ] Endpoint update asesmen risiko jatuh, hanya bisa diakses role `nurse`/`admin`
- [ ] Endpoint list/get riwayat asesmen per pasien (jika reasesmen berkala diberlakukan — lihat Asumsi)
- [ ] Validasi input: field wajib skala penilaian terisi lengkap sebelum bisa disimpan
- [ ] Simpan `assessed_by` (identitas perawat yang mengisi) dan `assessed_at` (waktu pengisian) pada setiap entri asesmen

### 3. Keamanan dan Penanganan Error
- [ ] Middleware otorisasi berbasis role diterapkan konsisten di seluruh endpoint asesmen (bukan hanya disembunyikan di frontend)
- [ ] Response 403 yang jelas jika role pasien tetap mencoba mengakses endpoint create/update (mis. lewat panggilan API langsung, bukan hanya lewat UI)
- [ ] Audit trail: setiap perubahan asesmen tercatat siapa yang mengubah dan kapan

## Testing

### Unit Test
- [ ] Validasi input form asesmen (kasus lengkap dan tidak lengkap)
- [ ] Validasi otorisasi: role pasien ditolak saat create/update, role perawat/admin diizinkan
- [ ] Validasi penolakan create/update pada admission berstatus `closed`

### Integration/API Test
- [ ] Percobaan create/update asesmen oleh akun pasien menghasilkan response 403
- [ ] Percobaan create/update asesmen oleh akun perawat berhasil dan tersimpan dengan `admission_id` serta `assessed_by` yang benar
- [ ] (Jika read-only pasien diberlakukan) Akun pasien bisa GET data asesmen tapi tidak bisa POST/PUT/DELETE
- [ ] Riwayat asesmen (jika ada reasesmen berkala) terurut dan tidak saling menimpa data lama

### Manual/UI Test
- [ ] Verifikasi form input asesmen benar-benar hilang dari tampilan portal pasien
- [ ] Verifikasi perawat bisa mengisi dan mengubah asesmen dengan lancar dari portal perawat
- [ ] Verifikasi (jika berlaku) pasien tetap bisa melihat hasil asesmen dalam mode read-only, tanpa ada tombol edit yang tersisa
- [ ] Verifikasi notifikasi/pesan yang sesuai saat perawat mencoba menyimpan asesmen dengan field yang belum lengkap

## Kriteria Penerimaan (Definition of Done)
- Semua item checklist tercentang dan seluruh test lulus.
- Pasien tidak dapat lagi mengisi atau mengubah data asesmen risiko jatuhnya sendiri, baik lewat UI maupun panggilan API langsung.
- Perawat dapat mengisi dan mengelola asesmen risiko jatuh dengan lancar dari portal perawat, dan setiap entri tercatat siapa pengisinya.
- Data asesmen konsisten dengan desain admission-scoping pada Medical Log.
- Keputusan terkait data lama (asesmen yang pernah diisi pasien) sudah diimplementasikan sesuai keputusan produk yang dikonfirmasi.
- Setiap method memiliki dokumentasi.

## Catatan Extra
- Setiap method yang dibuat **wajib** disertai method documentation (tujuan, parameter, return value, dan exception/error yang mungkin terjadi).
- Semua penamaan file, properti, method, tabel, kolom, dan endpoint (kecuali konten halaman) menggunakan **bahasa Inggris**.
- Konten halaman (label, pesan notifikasi, teks dialog) tetap dalam bahasa Indonesia.
- Task ini **berkaitan langsung** dengan dokumen "Patient Medical Log (History)" — pastikan kolom `admission_id` dan aturan validasi (tolak input pada admission `closed`) konsisten dengan dokumen tersebut, agar tidak ada dua implementasi yang berbeda untuk aturan yang sama.
- Perubahan ini berdampak pada UX portal pasien (kehilangan satu fitur input) — pertimbangkan untuk mengomunikasikan perubahan ini ke pasien/keluarga (mis. lewat notifikasi in-app) agar tidak dikira bug.