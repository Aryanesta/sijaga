# Surgicare Admin UI Update

## Identifikasi Masalah
- Admin/perawat Surgicare belum memiliki halaman untuk memonitor:
  - hasil checklist pra-operasi dan pasca-operasi pasien;
  - hasil checklist family support guide keluarga pasien;
  - hasil evaluasi pemahaman (quiz) pra-operasi dan pasca-operasi pasien.
- Admin/perawat belum memiliki halaman untuk mengelola daftar materi dan checklist yang tampil di halaman pasien dan keluarga pasien.
- Admin/perawat belum memiliki halaman untuk mengelola daftar pertanyaan evaluasi pemahaman pasien.

## Penyelesaian
- Merevisi halaman monitoring dan menambahkan 3 halaman baru di sisi admin/perawat untuk melihat detail checklist pasien:
  - checklist pra-operasi;
  - checklist pasca-operasi;
  - checklist keluarga.
- Menambahkan 2 halaman pengelolaan:
  - **Kelola Checklist**: satu halaman gabungan untuk checklist pra-operasi, pasca-operasi, dan keluarga;
  - **Kelola Quiz**: halaman terpisah untuk daftar pertanyaan evaluasi pemahaman.

## Checklist Kebutuhan
- [ ] Desain UI halaman monitoring hasil checklist dan quiz
- [ ] Halaman monitoring hanya berisi tabel status checklist dan quiz (belum/selesai)
- [ ] Desain UI halaman detail checklist pasien & keluarga pasien, hasil quiz
- [ ] Perawat dapat melihat detail checklist pasien dan keluarga berupa daftar materi checklist beserta total penyelesaiannya
- [ ] Perawat dapat melihat detail penyelesaian quiz pasien berupa daftar pertanyaan, jawaban beserta nilainya
- [ ] Desain UI halaman kelola daftar checklist pasien dan keluarga pasien
- [ ] Desain UI halaman kelola daftar pertanyaan evaluasi pemahaman
- [ ] Pengelolaan materi mendukung materi tanpa checklist (tidak semua materi perlu diberi checklist)

## Catatan Tambahan
- Setiap method yang dibuat wajib disertai method documentation.
- Setiap penamaan file, properti, method, dll (kecuali konten halaman) menggunakan bahasa inggris