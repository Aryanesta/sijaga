# Manual testing — Angsmart & ANSafe

## Setup

```bash
vendor/bin/sail artisan migrate:fresh --seed
vendor/bin/sail npm run build   # if JS changed
```

Logins (password `password`):

| Role | Email |
|------|--------|
| Nurse | nurse@rumahsakit.com |
| Patient | pasien@rumahsakit.com |

## ANSafe

### Dashboard (`/apps/ansafe`)

- [ ] Stat cards match patient / risk counts.
- [ ] Table title “Pasien Risiko Tinggi” — only **tinggi** rows by default.
- [ ] Search by No. RM finds **rendah/sedang** patients (lookup).
- [ ] Clear search restores high-risk-only list.
- [ ] Link “Lihat semua pasien” opens full list.

### Daftar Pasien (`/apps/ansafe/patients`)

- [ ] All catalog patients visible.
- [ ] Room / risk filters work client-side.

### Kuesioner (`/apps/ansafe/questionnaire`)

- [ ] Page loads Morse dimensions from DB (`mfs_indicator_master` / `mfs_indicator_options`).
- [ ] Default Morse options show **label** and **skor** separately (no `(25)` in label text; skor badge on the right).
- [ ] **Tambahkan** saves immediately; green toast (no full page reload).
- [ ] **Edit** on a **default** Morse question → change label/skor → **Simpan perubahan**; toast + skor badge updates without reload.
- [ ] **Hapus** on a default Morse question removes it from DB (fails with validation message if still referenced by past assessments).
- [ ] **Edit** on custom question → change label/skor → **Simpan perubahan** persists; toast describes change (e.g. skor 25 → 30).
- [ ] **Hapus** on custom question removes from DB; toast confirms.
- [ ] Leaving via sidebar with an open edit draft auto-saves (silent PUT + toast) then navigates.
- [ ] Patient assessment form shows custom blocks after add.
- [ ] **Reset ke Default** removes custom questions and restores seeded Morse set.

### MFS assessment

- [ ] Submit assessment → redirect + DB row in `mfs_assessments`.
- [ ] Risk badge updates on list/dashboard.

### Education & portal

- [ ] Create/edit video persists to `education_videos`.
- [ ] Patient portal: **Video untuk Pasien** (kategori pasien + tips) dan **Video untuk Keluarga** terpisah; “Sudah dipahami” tanpa pilihan penonton (ditetapkan dari kategori video).
- [ ] Patient portal: asesmen MFS dapat diisi/disimpan oleh akun pasien (`POST` → `mfs_assessments`).
- [ ] Patient portal “understood” → `education_video_engagements`; staff **Family monitoring** riwayat edukasi dari DB (kolom **Yang Mengakses** = Pasien/Keluarga).

## Angsmart

- [ ] Patient role **403** on `/apps/angsmart`.
- [ ] Nurse can open dashboard, patient list (read-only, no add patient route).
- [ ] Nursing care form POST saves `nursing_cares`.
- [ ] Care plan modal adds `nursing_care_plans`.
- [ ] Handover POST creates locked `shift_reports`.

## Regression

- [ ] Surgicare patient portal (`/apps/surgicare/patient`) still works after seed.
