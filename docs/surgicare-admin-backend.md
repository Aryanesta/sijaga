# Surgicare Admin Backend Implementation

## Identifikasi Masalah
- Halaman Surgicare untuk admin/perawat sudah memiliki UI, tetapi masih statis. Data tidak diambil dari database dan perubahan konten tidak tersimpan.
- Belum ada validasi, otorisasi, maupun penanganan error di sisi backend untuk fitur ini.

## Penyelesaian
- Implementasi backend (model, migration, repository/service, controller, route) untuk modul Surgicare.
- Integrasi frontend dengan API (fetching, submit form, dan konfirmasi delete).

## Checklist Kebutuhan
- [ ] fetching data dari database pada halaman patient list
- [ ] store dan update materi checklist & quiz
- [ ] fitur delete materi dan quiz dengan konfirmasi
- [ ] format response error yang konsisten (kode HTTP, pesan, detail validasi)

## Testing
- Service/method create, update, delete materi dan quiz
- Validasi input (kasus valid dan tidak valid)
- Rollback saat penyimpanan quiz gagal di tengah proses

## Kriteria Penerimaan
- Semua item checklist tercentang dan test lulus
- Tidak ada data dummy/hardcode yang tersisa di halaman
- Setiap method memiliki dokumentasi
- Tidak ada temuan lint atau error pada build

##  Catatan Extra
- Setiap method yang dibuat wajib disertai method documentation.
- Setiap penamaan file, properti, method, dll (kecuali konten halaman) menggunakan bahasa inggris
- Konten halaman (label, pesan notifikasi, teks dialog) tetap dalam bahasa Indonesia
- Ikuti konvensi penamaan dan struktur folder yang sudah ada di proyek