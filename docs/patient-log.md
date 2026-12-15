# Patient medial log (history)

## Identifikasi Masalah
Saat ini belum ada mekanisme untuk memisahkan data pasien antar periode rawat (admission). Akibatnya:
- Jika seorang pasien dirawat lebih dari sekali (re-admisi), data keperawatan dari periode rawat lama berpotensi tercampur dengan periode rawat yang baru, pada seluruh module.
- Pasien yang sudah dipulangkan masih muncul di *patient list* aktif pada masing-masing module.
- Belum ada cara baku untuk menelusuri riwayat (history) data keperawatan pasien per periode rawat, padahal dibutuhkan untuk audit, rekam medis, atau referensi saat pasien re-admisi.

## Tujuan
- Setiap periode rawat pasien (dari masuk sampai dipulangkan) tercatat sebagai satu **admission/episode** yang jelas.
- Data keperawatan pada seluruh module otomatis terikat ke admission yang sedang berjalan, sehingga tidak pernah tercampur antar periode rawat.
- Saat status pasien menjadi **dipulangkan (discharged)**, pasien otomatis hilang dari *patient list* aktif pada semua module, tanpa proses hapus atau pemindahan data apa pun.
- Riwayat (medical log/history) tersedia dan tetap dapat ditelusuri secara relasional (bukan berupa snapshot statis), untuk keperluan audit maupun referensi re-admisi.

## Penyelesaian
Alih-alih menghapus atau memindahkan data pasien saat discharged, pendekatan yang digunakan adalah **admission-scoping**:
- Setiap kali pasien mulai dirawat, dibuatkan satu baris `patient_admissions` baru (episode rawat).
- Seluruh data keperawatan di Surgicare, Angsmart, dan Ansafe menyimpan referensi `admission_id`, bukan hanya `patient_id`.
- *Patient list* aktif dan *medical log* (history) sebenarnya adalah **query yang sama**, hanya dibedakan oleh filter status admission (`active` vs `closed`).
- Tidak ada proses "reset"/"pindahkan data", begitu status admission berubah menjadi `closed`, data itu otomatis berpindah konteks dari "aktif" ke "history" hanya karena filter query berbeda.

> **Catatan istilah — dua level status yang berbeda, jangan tertukar:**
> - **Status pasien** (`patients.status`): `in_patient` / `discharged`, dikelola fitur manajemen pasien.
> - **Status admission** (`patient_admissions.status`): `active` / `closed`, berubah otomatis mengikuti status pasien di atas.
> - Kata `discharged` **hanya** dipakai di level status pasien. Level admission tidak pernah pakai kata `discharged`, agar tidak ambigu ketika ditulis di kode maupun query.

## Rancangan Alur

### Saat pasien mulai dirawat (belum pernah dirawat)
1. Admin di fitur manajemen pasien input data pasien baru (nama, NIK/no. rekam medis, tanggal lahir, dll) → sistem buat baris baru di tabel pasien.
2. Sistem langsung buat baris baru di tabel admisi, patient_id merujuk ke pasien yang baru dibuat tadi, status = active.
3. Pasien langsung muncul di patient list semua module.

### Saat pasien mulai dirawat (re-admisi)
1. Admin tidak input data pasien baru dari nol. Yang dilakukan adalah mencari pasien yang sudah ada.
2. Kalau ketemu, sistem tidak membuat baris baru di tabel pasien, cukup pakai patient_id yang sudah ada.
3. Sistem buat baris baru di tabel admisi (episode baru), patient_id-nya sama dengan yang lama, tapi id admisi-nya beda, status = active.
4. Pasien muncul lagi di patient list semua module, tapi datanya "kosong", karena terikat ke admission_id yang baru, bukan yang lama.

### Saat pasien dipulangkan (discharged)
1. Fitur manajemen pasien mengubah `status` admission menjadi `discharged` dan mengisi `discharged_at`.
2. Sistem menerbitkan event `patient.discharged` berisi `admission_id`.
3. **Tidak ada module yang perlu melakukan aksi tambahan** — data tidak dipindah, tidak dihapus, tidak diarsipkan. Perubahan status ini sudah cukup membuat:
   - *Patient list* di semua module otomatis mengecualikan pasien ini (karena query mereka memfilter `admission.status = active`).
   - *Medical log* otomatis "menampilkan" data periode ini (karena query history memfilter `admission.status = discharged`).

## Checklist Kebutuhan

### 1. Skema Data & Migrasi
- [ ] Pastikan tabel `patient_admissions` tersedia dan konsisten dengan fitur manajemen pasien (koordinasi lintas tim)
- [ ] Tambahkan kolom `admission_id` pada seluruh tabel data keperawatan di Surgicare, Angsmart, Ansafe
- [ ] Migrasi data lama: petakan data existing ke admission yang sesuai (atau buatkan admission "retroaktif" per pasien jika data lama tidak punya batas episode yang jelas)
- [ ] Index pada kolom `admission_id` dan `status` untuk menjaga performa query di tabel yang terus bertambah besar

### 2. Pembatasan Akses Pasien Discharged — Surgicare
- [ ] Pasien yang sudah discharged tidak dapat mengakses seluruh fitur checklist dan quiz kecuali beranda (yang read-only)

### 3. Patient List (Data Aktif)
- [ ] Update query patient list Surgicare agar hanya menampilkan pasien dengan admission berstatus `active`
- [ ] Update query patient list Angsmart agar hanya menampilkan pasien dengan admission berstatus `active`
- [ ] Update query patient list Ansafe agar hanya menampilkan pasien dengan admission berstatus `active`
- [ ] Verifikasi pasien re-admisi muncul sebagai entri baru (terikat admission baru), bukan menyambung data admission lama

### 4. Medical Log (History)
- [ ] Endpoint GET daftar riwayat admission (episode) per pasien
- [ ] Pastikan endpoint history bersifat read-only (tidak ada operasi ubah/hapus dari sisi UI history)

## Testing

### Unit Test
- [ ] Helper/service pengambilan `admission_id` aktif per pasien
- [ ] Query patient list dan query medical log menghasilkan hasil yang saling eksklusif (tidak ada admission yang muncul di keduanya)

### Integration/API Test
- [ ] Alur end-to-end: pasien admisi baru → data tercatat dengan `admission_id` benar → pasien discharged → otomatis hilang dari patient list & muncul di medical log
- [ ] Skenario re-admisi: data admission lama dan baru tidak saling tercampur di respons API mana pun
- [ ] Percobaan create data pada admission yang sudah discharged menghasilkan error yang sesuai
- [ ] Endpoint medical log mengembalikan data yang tetap lengkap dan konsisten dengan data pada saat admission masih aktif

### Manual/UI Test
- [ ] Verifikasi pasien hilang dari list begitu status admission berubah menjadi discharged
- [ ] Verifikasi data periode rawat lama tetap bisa ditelusuri melalui fitur history/medical log
- [ ] Verifikasi pasien re-admisi tampil sebagai "pasien baru" di patient list, dengan checklist/quiz/asuhan keperawatan yang kosong (bukan menyambung data lama)

## Kriteria Penerimaan (Definition of Done)
- Semua item checklist tercentang dan seluruh test lulus.
- Tidak ada proses hapus maupun pemindahan data pasien di mana pun dalam sistem ini.
- Data riwayat pasien tetap dapat ditelusuri secara relasional melalui medical log setelah pasien dipulangkan.
- Tidak ada pasien dengan admission berstatus `discharged` yang masih muncul di patient list module manapun.
- Tidak ada module selain fitur manajemen pasien yang dapat mengubah status admission.
- Setiap method memiliki dokumentasi.

##  Catatan Extra
- Setiap method yang dibuat **wajib** disertai method documentation (tujuan, parameter, return value, dan exception/error yang mungkin terjadi).
- Semua penamaan file, properti, method, tabel, kolom, dan endpoint (kecuali konten halaman) menggunakan **bahasa Inggris**.
- Konten halaman (label, teks dialog, dll) tetap dalam bahasa Indonesia.
- Status admission (`active`/`discharged`) **berbeda konsep** dari sub-status internal yang mungkin dimiliki suatu module, misalnya `phase` (`in_patient dan discharged`).