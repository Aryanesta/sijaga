# Product Requirement Document (PRD)

## Sistem Informasi Pelayanan Kesehatan Terpadu: Surgicare, Angsmart, ANSafe & Landing Page

|  |  |
| --- | --- |
| **Proyek** | Ekosistem Digital Pelayanan Bedah & Keperawatan (Surgicare, Angsmart, ANSafe) |
| **Status Dokumen** | Draft v4 — Revisi: Aktor Pasien di Surgicare, Laporan Keperawatan (pengganti Handover), Master Data Pasien terpusat |
| **Tanggal** | 27 September 2026 |
| **Disusun untuk** | Tim Produk & Pengembang PK Kesehatan |

---

## Ringkasan Perubahan v3 → v4

| No. | Perubahan | Bagian Terdampak |
| --- | --- | --- |
| 1 | Surgicare kini memiliki 2 aktor: **Perawat** dan **Pasien**, dengan halaman terpisah untuk masing-masing | 4, 6.1, 7, 8.2 |
| 2 | Pre-OP & Post-OP untuk pasien dijadikan halaman **guide + checklist pemahaman**, terpisah dari checklist klinis perawat | 6.1.2 |
| 3 | Fitur pasien baru ditambahkan: Main Page, Family Support Checklist, Evaluasi Pemahaman (Quiz) | 6.1.2 |
| 4 | Autentikasi dipisah: staf via SSO, pasien via **login No. Rekam Medis (No. RM)** | 6.1.2, 7, 8.1, 10 |
| 5 | Perawat dapat memonitor kepatuhan checklist & hasil evaluasi pemahaman pasien | 6.1.1 (SURG-N05) |
| 6 | Fitur **Handover** Angsmart diganti menjadi **Laporan Keperawatan Pasien** | 6.2 (ANG-04), 8.3, 9 |
| 7 | Ditambahkan modul **Master Data Pasien**; List Pasien di Surgicare/Angsmart/ANSafe menjadi **read-only** | 3, 6.4, 8.5, 9, 11 |
| 8 | Role "Perawat" tidak lagi granular per unit — akses penuh ke seluruh modul internal | 7, 11 |

> **Catatan interpretasi:** Fitur klinis "Verifikasi Pre-OP/Post-OP" (identitas, puasa, tanda vital, persetujuan, marka lokasi, kesiapan alat) yang sebelumnya bernama "Pre-OP/Post-OP Checklist" tetap dipertahankan sebagai fitur **perawat**, karena merupakan protokol keselamatan bedah standar. Fitur **Pre-OP/Post-OP Guides & Checklist** yang diminta pada revisi ini adalah fitur **baru dan terpisah**, ditujukan untuk pasien (edukasi + checklist pemahaman mandiri). Mohon dikonfirmasi ke tim produk jika interpretasi ini tidak sesuai maksud.

---

## Daftar Isi

1. Ringkasan Eksekutif
2. Latar Belakang & Tujuan
3. Ruang Lingkup Produk
4. Target Pengguna & Persona
5. Landing Page (Informasi Publik)
6. Spesifikasi Fitur Utama
   - 6.1 Surgicare (Perawat & Pasien)
   - 6.2 Angsmart
   - 6.3 ANSafe
   - 6.4 Master Data Pasien
7. Hak Akses Pengguna (RBAC)
8. Alur Pengguna (User Flow)
9. Skema Data & Relasi Antar Modul (Konsep ERD)
10. Kebutuhan Non-Fungsional
11. Catatan Logika & Arsitektur Teknis
12. Metrik Keberhasilan (KPI)
13. Asumsi & Batasan
14. Risiko & Mitigasi
15. Roadmap Pengembangan (MVP → Fase Lanjutan)
16. Glosarium
17. Lampiran

---

## 1. Ringkasan Eksekutif

Dokumen ini menjabarkan kebutuhan produk untuk tiga aplikasi yang saling terintegrasi di lingkungan pelayanan kesehatan:

- **Surgicare** — kini terdiri dari dua sisi: **Portal Perawat** (manajemen alur bedah Pre-OP/Intra-OP/Post-OP beserta checklist keselamatan klinis, plus monitoring kepatuhan pasien) dan **Portal Pasien** (edukasi pra/pasca-bedah berupa guide, checklist pemahaman mandiri, dukungan keluarga, dan evaluasi pemahaman berbasis kuis), dengan login terpisah menggunakan Nomor Rekam Medis (No. RM).
- **Angsmart** — asuhan keperawatan, diagnosa keperawatan, rencana keperawatan, dan **Laporan Keperawatan Pasien** (menggantikan fitur handover shift-to-shift sebelumnya) yang dapat dibuat, diekspor, dan difinalisasi sebagai log audit.
- **ANSafe** — asesmen risiko jatuh pasien (Morse Fall Scale) dan pusat edukasi keselamatan pasien.

Ditambahkan pula modul **Master Data Pasien** sebagai satu-satunya titik pengelolaan (tambah/ubah) identitas inti pasien; fitur "List Pasien" pada Surgicare, Angsmart, dan ANSafe kini bersifat **read-only** dan hanya menampilkan data yang bersumber dari Master.

Ketiga aplikasi tetap berbagi **satu Master Data Pasien** sehingga data mengalir dari proses pra-bedah hingga asuhan rawat inap tanpa input ulang. Selain tiga modul aplikasi, proyek ini juga mencakup **Landing Page** publik sebagai pintu masuk informasi rumah sakit/klinik dan katalog edukasi.

Tujuan akhir: mengurangi kesalahan prosedural, mempercepat dokumentasi keperawatan, meningkatkan kepatuhan edukasi pasien pra/pasca-bedah, dan memberi visibilitas real-time atas status pasien kepada seluruh tim medis.

---

## 2. Latar Belakang & Tujuan

### 2.1 Latar Belakang

Layanan kesehatan modern memerlukan integrasi data yang erat antara tahap pra-operasi, intra-operasi, pasca-operasi, asuhan keperawatan rawat inap, hingga manajemen risiko keselamatan pasien. Proses manual (kertas, spreadsheet terpisah) rentan terhadap duplikasi data, keterlambatan informasi saat pergantian shift, dan sulit diaudit. Selain itu, edukasi pasien pra/pasca-bedah sering dilakukan lisan tanpa jejak dokumentasi pemahaman pasien, sehingga sulit dipastikan pasien benar-benar siap secara informasi sebelum tindakan.

### 2.2 Tujuan Produk

1. Digitalisasi alur pendaftaran, rekam ringkas tindakan bedah, asuhan keperawatan, dan penilaian risiko pasien.
2. Meminimalkan risiko kesalahan prosedur pembedahan melalui pemantauan klinis Pre-OP dan Post-OP yang terpisah dan sekuensial.
3. Memberikan pasien akses mandiri terhadap materi edukasi pra/pasca-bedah beserta mekanisme verifikasi pemahaman (checklist & kuis), yang dapat dipantau oleh perawat.
4. Menstandardisasi dokumentasi asuhan keperawatan melalui Laporan Keperawatan Pasien yang terstruktur dan teraudit.
5. Menyediakan pusat edukasi keselamatan pasien berbasis video yang mudah diakses pasien/keluarga.
6. Memberikan visibilitas lintas modul (dashboard) bagi kepala ruangan/manajemen untuk pengambilan keputusan cepat.
7. Menjamin konsistensi data pasien melalui satu titik pengelolaan (Master Data Pasien) yang menjadi sumber kebenaran tunggal (single source of truth).

### 2.3 Masalah yang Dipecahkan

| Masalah Saat Ini | Dampak | Solusi dalam Produk |
| --- | --- | --- |
| Checklist Pre-OP/Post-OP klinis manual di kertas | Rawan hilang, sulit diaudit | Checklist digital per halaman, tersimpan sebagai log |
| Edukasi pasien pra/pasca-bedah dilakukan lisan tanpa jejak | Pemahaman pasien tidak terukur, risiko informed consent lemah | Portal Pasien Surgicare: guide + checklist pemahaman + evaluasi kuis, termonitor perawat |
| Data pasien diinput ulang di tiap unit | Duplikasi, inkonsistensi | Master Data Pasien sebagai satu-satunya entry point CRUD + Foreign Key otomatis ke seluruh modul |
| Handover lisan/tidak terdokumentasi | Informasi hilang antar shift | Laporan Keperawatan Pasien yang dapat dibuat kapan saja, dengan mekanisme finalisasi & log riwayat |
| Asesmen risiko jatuh manual & subjektif | Skor tidak konsisten | Form MFS dengan kalkulasi skor otomatis & badge risiko |

---

## 3. Ruang Lingkup Produk

### 3.1 Dalam Lingkup (In-Scope)

- Landing page publik + katalog video edukasi.
- Modul Surgicare — Perawat: dashboard, list pasien (read-only), verifikasi klinis Pre-OP, verifikasi klinis Post-OP, monitoring edukasi & evaluasi pasien.
- Modul Surgicare — Pasien: login No. RM, main page, Pre-OP guides & checklist, Post-OP guides & checklist, family support checklist, evaluasi pemahaman (quiz).
- Modul Angsmart: dashboard, list pasien (read-only), asuhan keperawatan, laporan keperawatan pasien, diagnosa keperawatan, rencana keperawatan.
- Modul ANSafe: dashboard, list pasien (read-only) & asesmen MFS, education center.
- Modul **Master Data Pasien**: CRUD identitas pasien terpusat, sinkronisasi Foreign Key otomatis ke seluruh modul, detail pasien lintas-modul.
- Sinkronisasi data pasien lintas modul (Foreign Key / Master Data).

### 3.2 Di Luar Lingkup (Out-of-Scope) — untuk fase ini

- Integrasi penuh dengan SIMRS/BPJS/klaim asuransi.
- Modul billing/keuangan.
- Aplikasi mobile native (versi awal berbasis web responsif; Portal Pasien tetap diakses via browser mobile).
- Rekam medis elektronik (RME) lengkap di luar cakupan tiga modul di atas.
- Verifikasi keamanan login pasien tingkat lanjut (misal OTP) — dicatat sebagai rekomendasi Fase 2 (lihat Bab 14 & 15).

> Catatan: item di luar lingkup dapat menjadi bahan diskusi roadmap Fase 2/3 (lihat Bab 15).

---

## 4. Target Pengguna & Persona

| Persona | Peran | Kebutuhan Utama |
| --- | --- | --- |
| **Perawat** (seluruh unit — OK/Bedah, Ruangan, Penilai Risiko) | Mengelola seluruh modul internal: Surgicare (sisi perawat), Angsmart, ANSafe, Master Data Pasien | Akses penuh tanpa hambatan role, input cepat, checklist klinis jelas, monitoring kepatuhan pasien |
| **Pasien Pra/Pasca Operasi (Surgicare)** | Mengakses materi edukasi & mengisi checklist pemahaman melalui login No. RM | Login sederhana (No. RM), materi mudah dipahami, progres jelas, kuis singkat |
| **Keluarga/Pendamping Pasien** | Mengisi Family Support Checklist (melalui akun pasien) | Panduan mendukung pemulihan pasien yang jelas dan ringkas |
| **Kepala Ruangan / Supervisor** | Memantau seluruh unit | Dashboard ringkas, indikator risiko, status real-time, kepatuhan edukasi pasien |
| **Pasien / Keluarga Umum (Publik)** | Mengakses edukasi via Landing Page tanpa login | Video mudah dicari berdasarkan kategori |
| **Admin/IT Rumah Sakit** | Mengelola master data, akun login pasien, dan hak akses | RBAC, audit log, kemudahan maintenance |

---

## 5. Landing Page (Informasi Publik)

### 5.1 Tujuan

Menjadi *hub* informasi publik yang memperkenalkan ekosistem aplikasi dan menyediakan akses edukasi bagi pasien/keluarga, sekaligus pintu masuk (login) bagi staf medis **dan** pasien terdaftar.

### 5.2 Struktur & Komponen

1. **Hero Section**
   - Headline: "Presisi, Keselamatan, dan Intelijen dalam Satu Ekosistem Medis."
   - Sub-headline: penjelasan singkat integrasi Surgicare, Angsmart, ANSafe.
   - CTA: "Masuk ke Aplikasi" / "Lihat Edukasi Keselamatan".
2. **Profil Pusat Kesehatan** — visi, misi, sejarah singkat, fasilitas penunjang.
3. **Tiga Pilar Utama (Card Fitur)**
   - Card Surgicare — ringkasan fungsi manajemen bedah & edukasi pasien pra/pasca-bedah.
   - Card Angsmart — ringkasan fungsi asuhan keperawatan & laporan keperawatan.
   - Card ANSafe — ringkasan fungsi asesmen risiko jatuh.
4. **Dokter & Tenaga Medis** — daftar dokter spesialis, jadwal praktik.
5. **Education Hub (Publik)** — katalog video edukasi keselamatan (sinkron dengan Education Center ANSafe), difilter 4 kategori: Semua, Pasien, Keluarga, Tips Keselamatan.
6. **Testimoni & Mitra** — ulasan dan kerja sama.
7. **Footer** — kontak, alamat, **dua tautan login terpisah** ("Login Staf" dan "Login Pasien (No. RM)"), media sosial.

### 5.3 Kebutuhan Fungsional Landing Page

- Responsif (desktop, tablet, mobile).
- Video edukasi dapat diputar langsung (embedded player) tanpa perlu login.
- Tombol login terpisah untuk staf (SSO, mengarah ke portal Surgicare-Perawat/Angsmart/ANSafe/Master Data Pasien) **dan** untuk pasien (form input No. RM, mengarah ke Main Page Portal Pasien Surgicare). Kedua alur otentikasi tidak boleh saling tertukar secara UI maupun teknis.

---

## 6. Spesifikasi Fitur Utama

> **Catatan umum:** Data identitas inti pasien (nama, umur, No. RM, kamar/bed, diagnosa dasar, jenis tindakan) kini **hanya dapat ditambah/diubah melalui Master Data Pasien (Bab 6.4)**. Fitur "List Pasien" pada Surgicare, Angsmart, dan ANSafe bersifat **read-only** untuk data identitas tersebut. Atribut yang sifatnya fungsional-operasional per modul (fase OP, status asuhan, tingkat risiko, status checklist, dsb.) tetap dikelola melalui fitur masing-masing modul (checklist, form asuhan, form MFS, guide pasien) seperti biasa.

### 6.1 Modul Surgicare

Surgicare kini memiliki dua portal dengan tampilan, alur, dan mekanisme login yang sepenuhnya terpisah.

#### 6.1.1 Surgicare — Portal Perawat

| ID | Fitur | Elemen UI | Deskripsi & Logika Bisnis | Acceptance Criteria |
| --- | --- | --- | --- | --- |
| SURG-N01 | Dashboard Perawat | Stat cards, tabel list pasien | Cards: Total Pasien, Pre-OP, Sedang OP, Post-OP, **Kepatuhan Edukasi Pasien (%)**. Tabel: Nama, No. RM, Jenis Tindakan, Fase OP | Angka pada card selalu sinkron real-time dengan status fase pasien & progres edukasi pasien |
| SURG-N02 | List Pasien (Read-Only) | Tabel data, tombol "Lihat Detail" | Kolom: Nama, Umur, No. RM, Jenis Tindakan, Diagnosa, Fase OP, Status Edukasi Pasien (badge). **Tidak ada** tombol tambah/ubah/hapus pasien di halaman ini | Seluruh perubahan identitas pasien hanya dapat dilakukan melalui Master Data Pasien (Bab 6.4); halaman ini murni tampilan |
| SURG-N03 | Verifikasi Klinis Pre-OP *(halaman terpisah, khusus perawat)* | Tabel pasien Pre-OP, form checklist | Verifikasi pra-bedah oleh perawat: identitas, puasa, tanda vital, persetujuan tindakan, marka lokasi operasi, kesiapan alat | Semua item tercentang sebelum status pasien dapat berubah ke "Sedang OP" |
| SURG-N04 | Verifikasi Klinis Post-OP *(halaman terpisah, khusus perawat)* | Tabel pasien Post-OP, form checklist | Verifikasi pasca-bedah oleh perawat: kondisi recovery room, instruksi pasca-operasi, kelengkapan spesimen, kondisi pasca-anestesi | Checklist harus lengkap sebelum pasien dapat dipindah ke ruang rawat inap |
| SURG-N05 | Monitoring Edukasi & Evaluasi Pasien *(baru)* | Tabel pasien + progres, detail per pasien | Menampilkan progres checklist pemahaman Pre-OP/Post-OP, status Family Support Checklist, dan skor Evaluasi Pemahaman (kuis) tiap pasien, bersumber dari aktivitas pasien di Portal Pasien | Data real-time mengikuti aktivitas pasien; perawat dapat melihat item guide mana yang belum dicentang serta skor & tanggal pengerjaan kuis |

#### 6.1.2 Surgicare — Portal Pasien

| ID | Fitur | Elemen UI | Deskripsi & Logika Bisnis | Acceptance Criteria |
| --- | --- | --- | --- | --- |
| SURG-P00 | Autentikasi Pasien | Halaman login terpisah dari staf, input No. RM | Pasien login menggunakan Nomor Rekam Medis (No. RM) sebagai kredensial utama, terpisah total dari alur SSO staf | Pasien hanya dapat mengakses data miliknya sendiri (akses berbasis No. RM yang login); pesan gagal login tidak boleh membocorkan info pasien lain |
| SURG-P01 | Main Page (Pasien) | Ringkasan progres, kartu pintasan | Menampilkan ringkasan progres Pre-OP/Post-OP/Family Support/Evaluasi, jadwal tindakan (jika tersedia), dan pintasan ke tiap guide | Progress bar mencerminkan jumlah item checklist yang benar-benar telah dicentang pasien |
| SURG-P02 | Pre-OP Guides & Checklist | Konten edukasi (teks/video), daftar checklist pemahaman | Materi edukasi tahap persiapan operasi, diikuti daftar pernyataan pemahaman yang dicentang mandiri oleh pasien (mis. "Saya memahami instruksi puasa sebelum operasi") | Setiap centang tersimpan dengan timestamp; status "Selesai" hanya jika seluruh item Pre-OP tercentang |
| SURG-P03 | Post-OP Guides & Checklist | Konten edukasi (teks/video), daftar checklist pemahaman | Materi edukasi pemulihan pasca-operasi (perawatan luka, tanda bahaya, jadwal kontrol), dengan checklist pemahaman serupa SURG-P02 | Sama seperti SURG-P02; status "Selesai" hanya jika seluruh item Post-OP tercentang |
| SURG-P04 | Family Support Checklist | Konten guide, checklist khusus keluarga | Materi dan checklist bagi anggota keluarga/pendamping pasien (mis. cara mendukung pemulihan, hal yang perlu diwaspadai di rumah) | Tercatat terpisah dari checklist pribadi pasien; dapat diisi atas nama pendamping oleh pasien |
| SURG-P05 | Evaluasi Pemahaman (Quiz) | Form kuis pilihan ganda | Kuis singkat untuk menguji pemahaman pasien atas materi Pre-OP/Post-OP; skor dihitung otomatis setelah submit | Skor & waktu pengerjaan tersimpan dan tampil di SURG-N05 bagi perawat; kebijakan pengulangan kuis didiskusikan pada Fase 2 |

### 6.2 Modul Angsmart (Asuhan & Laporan Keperawatan)

| ID | Fitur | Elemen UI | Deskripsi & Logika Bisnis | Acceptance Criteria |
| --- | --- | --- | --- | --- |
| ANG-01 | Dashboard | Stat cards, pie chart, tabel | Cards: Total Pasien, Dalam Asuhan, Menunggu Tindakan, **Laporan Belum Difinalisasi**. Pie chart: distribusi status asuhan. Tabel: Nama, No. RM, Kamar/Bed | Pie chart otomatis update saat status asuhan berubah |
| ANG-02 | List Pasien (Read-Only) | Tabel ringkas | Kolom: Nama, Umur, No. RM, Bed, Diagnosa, Jenis Tindakan, Status Asuhan. **Tidak ada** aksi tambah/ubah identitas di halaman ini | Data identitas identik dengan Master Data Pasien (read-only); pembaruan status asuhan dilakukan melalui ANG-03 |
| ANG-03 | Asuhan Keperawatan | Tabel asuhan | Kolom: Nama, Daftar Tindakan, Shift, Tanggal Update, Catatan Pasien, Aksi | Setiap update tersimpan dengan timestamp & nama perawat pengisi; pembaruan di sini juga memutakhirkan Status Asuhan pada ANG-02 |
| ANG-04 | **Laporan Keperawatan Pasien** *(pengganti fitur Handover)* | Select pasien, ringkasan agregasi, tombol generate/export | Memilih pasien menampilkan agregasi data Pasien + Asuhan Keperawatan + Rencana Keperawatan, dapat dibuat kapan saja (tidak terbatas pada momen pergantian shift), dengan opsi export/print dan catatan tambahan | Tersedia tombol "Finalisasi Laporan" — setelah difinalisasi, laporan menjadi log riwayat (read-only, teraudit); laporan dapat diekspor sebagai PDF untuk kebutuhan dokumentasi/audit |
| ANG-05 | Diagnosa Keperawatan | Tabel master diagnosa | Kolom: Diagnosa, Tujuan, Intervensi, Aksi (CRUD) — sebagai pustaka referensi | Dipakai sebagai dropdown pencarian di fitur Rencana Keperawatan |
| ANG-06 | Rencana Keperawatan | Tabel rencana | Kolom: Nama Pasien, Diagnosa Perawat, Status, Tanggal Update, Aksi | Memilih diagnosa dari master (ANG-05) otomatis mengisi Tujuan & Intervensi |

### 6.3 Modul ANSafe (Asesmen Keselamatan & Risiko Jatuh)

| ID | Fitur | Elemen UI | Deskripsi & Logika Bisnis | Acceptance Criteria |
| --- | --- | --- | --- | --- |
| ANS-01 | Dashboard | Stat cards, tabel monitoring | Cards: Total Pasien, Risiko Rendah, Sedang, Tinggi. Tabel: Nama, No. RM, Bed, Tingkat Risiko, Asesmen Terakhir (tanggal & waktu) | Badge warna risiko konsisten di seluruh modul (merah/kuning/hijau) |
| ANS-02 | List Pasien (Read-Only identitas) & Asesmen MFS | Tabel pasien, form radio button MFS | Identitas pasien read-only (bersumber dari Master); form Morse Fall Scale tetap dapat diisi via select pasien → radio button per indikator → skor dijumlahkan otomatis | Skor 0–24 = Rendah, 25–44 = Sedang, ≥45 = Tinggi (dihitung otomatis, tidak bisa diedit manual) |
| ANS-03 | Education Center | Filter kategori, grid video | 4 kategori: Semua, Pasien, Keluarga, Tips Keselamatan | Filter berfungsi tanpa reload halaman penuh |

### 6.4 Modul Master Data Pasien *(baru)*

| ID | Fitur | Elemen UI | Deskripsi & Logika Bisnis | Acceptance Criteria |
| --- | --- | --- | --- | --- |
| MASTER-01 | List & Manajemen Pasien | Tabel data, modal tambah/ubah | Satu-satunya halaman untuk menambah/mengubah/mengarsipkan identitas inti pasien (nama, umur, No. RM, kamar/bed, diagnosa, jenis tindakan). Menampilkan badge status lintas modul (Fase OP, Status Asuhan, Tingkat Risiko, Status Edukasi Pasien) | Menambah pasien baru otomatis membuat record kosong terkait di `asuhan_keperawatan` (Angsmart), slot penilaian MFS (ANSafe), dan progres edukasi (Surgicare-Pasien) via `pasien_id` |
| MASTER-02 | Detail Pasien (360°) | Halaman detail gabungan | Menampilkan seluruh status pasien lintas modul dalam satu tampilan (single source of truth) | Data yang tampil identik dengan yang ditampilkan pada masing-masing modul terkait, real-time |
| MASTER-03 | Manajemen Akun Login Pasien | Tabel akun, aksi reset/nonaktifkan | Mengelola kredensial No. RM sebagai identitas login Portal Pasien Surgicare (mis. proses jika pasien memerlukan verifikasi ulang) | Hanya perawat/Admin-IT yang dapat mereset status akun login pasien; aksi tercatat di audit trail |

---

## 7. Hak Akses Pengguna (RBAC)

| Peran | Master Data Pasien | Surgicare — Perawat | Surgicare — Pasien | Angsmart | ANSafe | Landing Page (Admin) |
| --- | --- | --- | --- | --- | --- | --- |
| **Perawat** (seluruh unit, tanpa pembedaan role) | Full akses (CRUD identitas pasien) | Full akses (dashboard, list read-only, verifikasi klinis, monitoring edukasi) | — (bukan pengguna portal ini) | Full akses (asuhan, laporan keperawatan, diagnosa, rencana) | Full akses (asesmen MFS) | — |
| **Pasien (login No. RM)** | — | — | Full akses ke halaman miliknya sendiri (Main Page, Guides & Checklist Pre/Post-OP, Family Support Checklist, Evaluasi Pemahaman) | — | — | — |
| **Kepala Ruangan / Supervisor** | Lihat (read-only) | Lihat semua dashboard | — | Lihat semua dashboard | Lihat semua dashboard | Lihat laporan |
| **Admin/IT** | Full akses + kelola akun login pasien | Kelola user | — | Kelola user & master referensi | Kelola user | Full akses |
| **Pasien/Keluarga (Publik, tanpa login)** | — | — | — | — | Education Center (publik) | Lihat konten publik |

> **Catatan penting:** Sesuai kebutuhan revisi, role "Perawat" **tidak dibedakan lagi secara granular** per unit (mis. Perawat OK vs Perawat Ruangan) — seluruh akun bertipe Perawat memiliki akses penuh ke Surgicare (sisi Perawat), Angsmart, ANSafe, dan Master Data Pasien. Karena RBAC granular dilepas untuk peran ini, **audit trail per transaksi menjadi kontrol akuntabilitas utama** (lihat Bab 10 & 14).
> 
> Otentikasi staf (Perawat, Kepala Ruangan, Admin) tetap direkomendasikan menggunakan satu sistem SSO terpadu. Otentikasi **Pasien** menggunakan alur terpisah berbasis **No. RM** dan tidak terhubung dengan SSO staf, untuk menjaga segregasi keamanan antara kedua populasi pengguna.

---

## 8. Alur Pengguna (User Flow)

### 8.1 Flow Global

```
[ Landing Page ]
   ├── [ Login Staf (SSO) ] → [ Dashboard Utama Staf ]
   │        │
   │        ├── [ SURGICARE - Perawat ]
   │        ├── [ ANGSMART ]
   │        ├── [ ANSAFE ]
   │        └── [ MASTER DATA PASIEN ]
   │
   └── [ Login Pasien (No. RM) ] → [ Main Page Pasien - SURGICARE ]
```

### 8.2 Flow Surgicare

**Perawat:**

```
Dashboard Surgicare (Perawat)
  └─ List Pasien (Read-Only) → Lihat Detail
  └─ Verifikasi Klinis Pre-OP → pilih pasien → centang tahapan klinis
  └─ Verifikasi Klinis Post-OP → pilih pasien → centang tahapan pemulihan klinis
  └─ Monitoring Edukasi & Evaluasi Pasien → pantau progres guide & skor kuis tiap pasien
```

**Pasien:**

```
Login Pasien (No. RM)
  └─ Main Page Pasien → ringkasan progres
       └─ Pre-OP Guides & Checklist → baca materi → centang pemahaman
       └─ Post-OP Guides & Checklist → baca materi → centang pemahaman
       └─ Family Support Checklist → isi checklist untuk pendamping
       └─ Evaluasi Pemahaman (Quiz) → kerjakan kuis → skor otomatis tersimpan
```

### 8.3 Flow Angsmart

```
Dashboard Angsmart
  └─ List Pasien (Read-Only) → lihat detail
  └─ Asuhan Keperawatan → isi tindakan, shift, catatan (memperbarui status asuhan)
  └─ Diagnosa Keperawatan → kelola master (CRUD)
  └─ Rencana Keperawatan → pilih diagnosa dari master → auto-isi tujuan/intervensi
  └─ Laporan Keperawatan Pasien
       └─ Pilih pasien
       └─ Sistem tampilkan ringkasan gabungan (Asuhan + Rencana + catatan)
       └─ Generate / Export laporan → Finalisasi → tersimpan sebagai log riwayat
```

### 8.4 Flow ANSafe

```
Dashboard ANSafe
  └─ List Pasien (Read-Only identitas) & Asesmen
       └─ Pilih pasien → isi form MFS (radio button)
       └─ Sistem hitung skor otomatis → tentukan kategori risiko
       └─ Badge & dashboard ter-update otomatis
  └─ Education Center
       └─ Filter kategori (Semua/Pasien/Keluarga/Tips Keselamatan)
       └─ Putar video edukasi
```

### 8.5 Flow Master Data Pasien *(baru)*

```
Master Data Pasien
  └─ Tambah Pasien Baru → sistem auto-create record FK di:
       • Angsmart (asuhan_keperawatan)
       • ANSafe (slot asesmen MFS)
       • Surgicare-Pasien (progres edukasi & akun login No. RM)
  └─ Ubah / Arsipkan Data Pasien
  └─ Detail Pasien (360°) → lihat status gabungan lintas modul
```

---

## 9. Skema Data & Relasi Antar Modul (Konsep ERD)

### 9.1 Entitas Utama

- **Pasien** *(Master Data — dikelola sepenuhnya via Modul Master Data Pasien)* — id, nama, umur, no. RM, kamar/bed, diagnosa, jenis tindakan.
- **Akun Login Pasien** — pasien_id (FK), No. RM (kredensial), status aktif.
- **Asuhan Keperawatan** — pasien_id (FK), daftar tindakan, shift, tanggal update, catatan.
- **Log Laporan Keperawatan** *(pengganti "Handover Log")* — pasien_id (FK), ringkasan gabungan asuhan & rencana, catatan tambahan, status finalisasi, timestamp, perawat pengisi.
- **Diagnosa Keperawatan (Master Referensi)** — id, diagnosa, tujuan, intervensi.
- **Rencana Keperawatan** — pasien_id (FK), diagnosa_id (FK ke master), status, tanggal update.
- **Checklist Klinis Pre-OP / Post-OP (Perawat)** — pasien_id (FK), daftar item checklist klinis, status per item, timestamp, perawat pengisi.
- **Guide Konten (Pre-OP/Post-OP/Family Support)** — id, kategori, judul, konten (teks/video), urutan.
- **Checklist Pemahaman Pasien** — pasien_id (FK), guide_item_id (FK), status centang, timestamp.
- **Evaluasi Pemahaman (Quiz) & Hasil** — id soal, pasien_id (FK), jawaban, skor, waktu pengerjaan.
- **Asesmen MFS** — pasien_id (FK), jawaban per indikator, skor total, kategori risiko, timestamp, perawat penilai.
- **Video Edukasi** — id, judul, kategori, url/embed, durasi.

### 9.2 Relasi Kunci

- `Pasien (1) — (1) Akun Login Pasien` (dibuat otomatis saat pasien ditambahkan di Master Data Pasien).
- `Pasien (1) — (N) Asuhan Keperawatan` (record kosong dibuat otomatis via Master Data Pasien).
- `Pasien (1) — (N) Checklist Klinis Pre-OP/Post-OP`.
- `Pasien (1) — (N) Checklist Pemahaman Pasien` & `Pasien (1) — (N) Evaluasi Pemahaman` (riwayat, bukan overwrite).
- `Pasien (1) — (N) Asesmen MFS` (riwayat asesmen dari waktu ke waktu, bukan overwrite).
- `Diagnosa Keperawatan (1) — (N) Rencana Keperawatan`.
- `Pasien + Asuhan Keperawatan + Rencana Keperawatan → Log Laporan Keperawatan` (agregasi/query gabungan saat laporan dibuat, bukan tabel FK langsung).

> **Rekomendasi teknis:** gunakan `pasien_id` sebagai kunci federasi tunggal di seluruh modul. **Modul Master Data Pasien adalah satu-satunya pemilik tulis (write owner)** atas tabel `Pasien` inti; modul lain (Surgicare, Angsmart, ANSafe) hanya membaca (read) identitas dasar via `pasien_id`, namun tetap menjadi pemilik tulis penuh atas tabel turunan fungsionalnya masing-masing (checklist klinis, asuhan, asesmen MFS, checklist pemahaman, dsb.).

---

## 10. Kebutuhan Non-Fungsional

| Kategori | Kebutuhan |
| --- | --- |
| **Keamanan Data** | Data pasien adalah data sensitif — wajib enkripsi at-rest & in-transit, mematuhi regulasi perlindungan data pribadi yang berlaku (mis. UU PDP) |
| **Keamanan Autentikasi Pasien** | No. RM sebagai kredensial login tunggal memiliki risiko keamanan (dapat diketahui pihak lain, mis. tertera di gelang pasien) — direkomendasikan penambahan faktor verifikasi kedua (mis. tanggal lahir) pada fase lanjutan, serta rate-limiting percobaan login dan sesi otomatis logout |
| **Segregasi Sesi** | Sesi otentikasi Portal Staf (SSO) dan Portal Pasien (No. RM) harus terpisah sepenuhnya agar kompromi salah satu tidak berdampak ke yang lain |
| **Audit Trail** | Setiap perubahan checklist, asesmen MFS, laporan keperawatan, dan data Master Pasien harus tercatat (siapa, kapan, apa yang diubah) dan tidak dapat dihapus — menjadi kontrol akuntabilitas utama mengingat akses Perawat tidak dibatasi granular |
| **Performa** | Dashboard harus memuat data dalam \<2 detik untuk hingga \~500 pasien aktif |
| **Ketersediaan** | Target uptime 99.5% mengingat penggunaan di lingkungan klinis 24/7 |
| **Kompatibilitas** | Responsif di desktop (nurse station), tablet (mobile bedside), dan perangkat pribadi pasien (smartphone) untuk Portal Pasien |
| **Skalabilitas** | Struktur data mendukung penambahan modul/rumah sakit baru tanpa migrasi besar |
| **Aksesibilitas** | Kontras warna badge risiko harus tetap terbaca (color-blind friendly); Portal Pasien menggunakan bahasa sederhana dan UI ramah pengguna non-teknis (termasuk lansia) |

---

## 11. Catatan Logika & Arsitektur Teknis

1. **Pemisahan Verifikasi Klinis Pre-OP & Post-OP (Perawat)** Dipisah menjadi dua halaman agar validasi tahap operasi berjalan sekuensial dan mengurangi kebingungan petugas di lapangan. Status pasien tidak bisa "lompat fase" tanpa checklist klinis fase sebelumnya lengkap.
2. **Sinkronisasi Skor MFS ke Modul Lain** Skor & kategori risiko dari ANSafe sebaiknya tampil sebagai badge di list pasien Angsmart dan Surgicare, agar tim medis selalu waspada terhadap pasien berisiko tinggi meski sedang bekerja di modul lain.
3. **Mekanisme Finalisasi Laporan Keperawatan** Setelah "Finalisasi Laporan" ditekan, laporan menjadi read-only dan tersimpan sebagai log riwayat beraudit — mencegah manipulasi laporan setelah dianggap final. Berbeda dari mekanisme handover sebelumnya, laporan ini dapat dibuat kapan saja (tidak terikat momen pergantian shift) dan dapat diekspor sebagai dokumen.
4. **Perhitungan Otomatis MFS** Setiap radio button memiliki bobot skor. Total dihitung real-time di sisi client sebelum submit ke server, lalu divalidasi ulang di server-side untuk mencegah manipulasi skor dari front-end.
5. **Master Diagnosa Keperawatan sebagai Pustaka** Fitur Rencana Keperawatan memanfaatkan dropdown/search dari master Diagnosa Keperawatan (Angsmart) untuk auto-isi Tujuan & Intervensi.
6. **Pemisahan Dua Portal Surgicare** Surgicare memiliki dua front-end berbeda — Portal Perawat (verifikasi klinis & monitoring) dan Portal Pasien (edukasi & checklist pemahaman) — dengan basis data yang saling terhubung via `pasien_id`, namun UI, alur otentikasi, dan hak tulis yang terpisah total. Aktivitas pasien di Portal Pasien (checklist, skor kuis) bersifat read-only bagi perawat pada SURG-N05; sebaliknya, data klinis dari Portal Perawat tidak ditampilkan ke pasien.
7. **Master Data Pasien sebagai Single Entry Point** Seluruh operasi tambah/ubah data identitas inti pasien hanya dilakukan di Modul Master Data Pasien. List Pasien pada Surgicare/Angsmart/ANSafe menjadi tampilan read-only yang menarik data dari Master, sementara atribut fungsional modul (status asuhan, fase OP, tingkat risiko, dsb.) tetap dikelola lewat fitur masing-masing modul.
8. **Model Akses Perawat Non-Granular** Seluruh akun bertipe "Perawat" memiliki hak akses penuh ke seluruh modul internal (Surgicare-Perawat, Angsmart, ANSafe, Master Data Pasien) tanpa pembedaan role per unit. Karena RBAC granular dilepas untuk peran ini, audit trail (No. 2 di atas... lihat Bab 10) menjadi kontrol akuntabilitas utama, bukan pembatasan RBAC.

---

## 12. Metrik Keberhasilan (KPI)

| Metrik | Target Awal |
| --- | --- |
| Waktu rata-rata pengisian verifikasi klinis Pre-OP (perawat) | \< 3 menit per pasien |
| Waktu pembuatan Laporan Keperawatan per pasien | \< 5 menit |
| Kepatuhan pengisian asesmen MFS (setiap shift) | > 95% pasien rawat inap ter-asesmen |
| Tingkat penyelesaian checklist edukasi Pre-OP/Post-OP oleh pasien | > 90% pasien menyelesaikan sebelum tindakan/pemulangan |
| Rata-rata skor Evaluasi Pemahaman (Quiz) pasien | > 80% |
| Partisipasi Family Support Checklist | > 70% pasien memiliki minimal satu pendamping yang mengisi checklist |
| Insiden pasien jatuh pasca-implementasi | Turun dibanding baseline sebelum sistem |
| Adopsi Education Center oleh pasien/keluarga | > 50% pasien risiko sedang-tinggi mengakses video edukasi |

---

## 13. Asumsi & Batasan

**Asumsi:**

- Setiap pasien hanya memiliki satu identitas aktif (no. RM unik) di Master Data Pasien.
- Perawat memiliki perangkat (komputer/tablet) di titik layanan (point of care).
- Pasien memiliki akses perangkat (HP pribadi atau tablet yang disediakan rumah sakit) untuk mengakses Portal Pasien Surgicare.
- No. RM diberikan secara unik saat pasien pertama kali terdaftar di Master Data Pasien, dan menjadi kredensial login Portal Pasien sejak saat itu.
- Koneksi internet/intranet rumah sakit stabil di seluruh unit terkait.

**Batasan:**

- Fase awal belum terintegrasi dengan SIMRS/BPJS.
- Video edukasi di-host di platform pihak ketiga (bukan self-hosted) pada fase MVP.
- Mekanisme verifikasi keamanan tambahan untuk login pasien (di luar No. RM) belum didetailkan pada fase ini — akan dibahas pada desain keamanan Fase 2.

---

## 14. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
| --- | --- | --- |
| Duplikasi input pasien di lebih dari satu modul | Data pasien tidak konsisten | Master Data Pasien sebagai satu-satunya entry point CRUD + validasi no. RM unik |
| Petugas lupa memfinalisasi Laporan Keperawatan | Data bisa berubah setelah periode pelaporan seharusnya selesai | Reminder otomatis / auto-lock setelah jangka waktu tertentu |
| Skor MFS dimanipulasi dari sisi client | Kategori risiko salah, membahayakan pasien | Validasi ulang perhitungan skor di server-side |
| No. RM mudah diketahui pihak lain (mis. tertera di gelang pasien/dokumen) | Potensi akses tidak sah ke data pasien lain | Tambahkan faktor verifikasi kedua & rate-limiting percobaan login (Fase 2) |
| Tidak ada pembatasan role granular untuk Perawat | Potensi kesalahan/penyalahgunaan input lintas unit | Audit trail wajib per transaksi + kebijakan & pelatihan penggunaan sistem |
| Pasien (terutama lansia) tidak familiar dengan teknologi | Kepatuhan pengisian checklist/kuis edukasi rendah | Sediakan pendampingan oleh perawat/keluarga saat pengisian awal + UI sangat sederhana |
| Resistensi perubahan dari staf (masih terbiasa manual) | Adopsi rendah | Pelatihan bertahap + UI yang meniru alur kerja existing |

---

## 15. Roadmap Pengembangan

### Fase 1 — MVP (Prioritas Tinggi)

- Landing page dasar + Education Hub (dua tautan login: Staf & Pasien).
- Surgicare (Perawat): Dashboard, List Pasien (read-only), Verifikasi Klinis Pre-OP & Post-OP.
- Surgicare (Pasien): Login No. RM, Main Page, Pre-OP & Post-OP Guides & Checklist, Evaluasi Pemahaman (kuis dasar).
- Angsmart: Dashboard, List Pasien (read-only), Asuhan Keperawatan, Laporan Keperawatan Pasien (versi dasar: generate + finalisasi).
- ANSafe: Dashboard, List Pasien (read-only) & Asesmen MFS.
- Master Data Pasien: CRUD pasien terpusat + sinkronisasi FK otomatis ke seluruh modul + pembuatan akun login pasien otomatis.

### Fase 2 — Penyempurnaan

- Surgicare (Pasien): Family Support Checklist, penyempurnaan Evaluasi Pemahaman (bank soal, kebijakan percobaan ulang).
- Surgicare (Perawat): Penyempurnaan Monitoring Edukasi & Evaluasi Pasien (dashboard kepatuhan agregat, reminder untuk pasien yang belum selesai).
- Angsmart: Diagnosa Keperawatan (master) & Rencana Keperawatan; penyempurnaan Laporan Keperawatan (export PDF, template laporan).
- ANSafe: Education Center dengan filter kategori penuh.
- Keamanan login pasien tahap 2 (faktor verifikasi tambahan, rate-limiting).
- RBAC granular untuk peran non-Perawat (Kepala Ruangan, Admin) + audit log lengkap.
- Notifikasi/reminder (mis. checklist klinis belum lengkap, laporan keperawatan belum difinalisasi, checklist edukasi pasien mendekati jadwal operasi).

### Fase 3 — Integrasi Lanjutan

- Integrasi SIMRS/BPJS.
- Aplikasi mobile native.
- Analitik lanjutan (tren risiko jatuh, waktu tunggu OP, tren kepatuhan edukasi pasien, dsb.).

---

## 16. Glosarium

| Istilah | Penjelasan |
| --- | --- |
| **Pre-OP** | Fase sebelum tindakan operasi (persiapan) |
| **Post-OP** | Fase setelah tindakan operasi (pemulihan) |
| **MFS (Morse Fall Scale)** | Instrumen standar untuk menilai risiko jatuh pasien |
| **Guide Pasien** | Konten edukasi (teks/video) yang disediakan untuk pasien pada tahap Pre-OP/Post-OP/Family Support |
| **Checklist Pemahaman** | Daftar centang mandiri oleh pasien untuk menyatakan telah membaca/memahami suatu materi guide |
| **Evaluasi Pemahaman** | Kuis singkat untuk mengukur pemahaman pasien terhadap materi edukasi |
| **Laporan Keperawatan** | Dokumen terstruktur hasil agregasi asuhan & rencana keperawatan pasien, dapat difinalisasi sebagai log riwayat (menggantikan istilah "Handover") |
| **Master Data Pasien** | Modul terpusat yang menjadi satu-satunya titik pengelolaan (CRUD) data identitas inti pasien |
| **No. RM (Nomor Rekam Medis)** | Pengenal unik pasien; juga digunakan sebagai kredensial login pada Portal Pasien Surgicare |
| **Foreign Key (FK)** | Relasi basis data yang menghubungkan record antar tabel |
| **RBAC** | Role-Based Access Control, pengaturan hak akses berdasarkan peran pengguna |

---

## 17. Lampiran

- Lampiran A: Referensi tangkapan layar (snapshot) aplikasi existing dari folder *PK Kesehatan* (Surgicare, Angsmart, ANSafe) — untuk dijadikan acuan wireframe/UI.
- Lampiran B: Rencana pengembangan lanjutan — Desain ERD detail, Wireframe/High-Fidelity UI (termasuk Portal Pasien Surgicare), penetapan RBAC final, dan desain keamanan login pasien tahap lanjut.

---

*Dokumen ini merupakan revisi (v4) dari Draft v3, dengan penambahan aktor Pasien pada Surgicare, penggantian fitur Handover menjadi Laporan Keperawatan pada Angsmart, sentralisasi data pasien melalui Modul Master Data Pasien, dan penyederhanaan RBAC untuk peran Perawat.*