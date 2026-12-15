# Manual testing checklist — full platform

Master checklist for manual QA of the RSUP web platform (landing, auth, launcher, Manajemen Data Pasien, Surgicare, Angsmart, ANSafe). Use checkbox lists to track progress.

**Related docs**

- [Manual testing — Angsmart & ANSafe (deep)](manual-testing-angsmart-ansafe.md) — questionnaire, MFS, education edge cases
- [Responsive design](RESPONSIVE_DESIGN.md) — viewport widths, touch targets, table scroll rules
- [Color palette](COLOR_PALLETE.md) — visual tokens (`rs-*`)

---

## 1. Environment and reset

### Start stack

```bash
vendor/bin/sail up -d
```

### Fresh database (local/demo only)

```bash
vendor/bin/sail artisan migrate:fresh --seed
```

**Warning:** `migrate:fresh` drops all data. Use only on local or dedicated demo environments.

### Frontend assets

After **any pull that changes `package.json` or `package-lock.json`**, install dependencies before building (otherwise `npm run build` fails and pages load **without CSS**):

```bash
vendor/bin/sail npm install
```

After JS, Alpine, or Vite changes:

```bash
vendor/bin/sail npm run build
```

For active development:

```bash
vendor/bin/sail npm run dev
```

### Base URL

Resolve the app URL:

```bash
vendor/bin/sail open
# or
vendor/bin/sail artisan boost:get-absolute-url
```

Typical local default: `http://localhost` (port from `.env` / Sail).

### Record for sign-off

- [ ] Git branch and commit hash
- [ ] `migrate:fresh --seed` run (yes/no)
- [ ] `npm run build` run after frontend changes (yes/no)

---

## 2. Test accounts

Password for nurse/patient/demo seeded users: **`password`**

Superadmin password comes from **`SEED_SUPERADMIN_PASSWORD`** in `.env` (see `.env.example`). On **local**, if unset, seeding falls back to **`password`**. Staging/production must set the env var.

| Role | Email | Launcher / access |
|------|--------|-------------------|
| Superadmin | superadmin@rumahsakit.com | Staff launcher: Surgicare, Angsmart, ANSafe, Manajemen Data Pasien |
| Nurse 1 | nurse@rumahsakit.com | Same staff modules (primary clinical tester) |
| Nurse 2 | nurse2@rumahsakit.com | Second nurse demo account |
| Patient 1 | pasien@rumahsakit.com | Patient launcher: Surgicare + ANSafe portals only |
| Patient 2 | test@example.com | Second portal account (different MFS risk profile) |

### Seeded patients (clinical data)

| Name | No. RM | Bed | Portal user |
|------|--------|-----|-------------|
| TEST_PASIEN_1 | 123456789123456789 | A-12 | pasien@rumahsakit.com |
| TEST_PASIEN_2 | 987654321987654321 | B-08 | test@example.com |

Source: [`database/seeders/DemoPatientRegistry.php`](../database/seeders/DemoPatientRegistry.php).

---

## 3. Database verification

### Tools

| Method | Usage |
|--------|--------|
| **GUI** | TablePlus, DBeaver, etc. — connect using Sail MySQL settings from `.env` (`DB_HOST=mysql`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) |
| **CLI** | `vendor/bin/sail artisan tinker --execute '...'` for counts or latest row |
| **Sail MySQL shell** | `vendor/bin/sail mysql` then `SELECT ...` |

### What to note per test

- Table name and primary key / foreign keys (`patient_id`, `patient_admission_id`)
- Columns that should change after the UI action
- `created_at` / `updated_at` on new or updated rows

### Example tinker snippets

Latest MFS assessment:

```bash
vendor/bin/sail artisan tinker --execute 'echo \App\Models\MfsAssessment::query()->latest("id")->first()?->toJson();'
```

Patient guide log status for TEST_PASIEN_1:

```bash
vendor/bin/sail artisan tinker --execute '$p = \App\Models\Patient::query()->where("medical_record_no", "123456789123456789")->first(); echo $p?->guideLogs()->get(["guide_type","checklist_status"])->toJson();'
```

### Table index by module

| Area | Tables to spot-check |
|------|----------------------|
| Auth / users | `users`, `roles` |
| Manajemen Data Pasien (MDP) | `patients`, `patient_admissions` |
| Surgicare — staff content | `guide_contents`, `guide_checklist_items`, `guide_quiz_questions`, `guide_quiz_options` |
| Surgicare — patient activity | `patient_guide_logs`, `patient_guide_checklist_answers`, `patient_family_question_notes`, `patient_guide_quiz_attempts`, `patient_guide_quiz_answers`, `family_support_checklist_answers` |
| Surgicare — staff monitoring | Same patient tables; join via `patient_id` / `patient_admission_id` |
| ANSafe | `mfs_indicator_master`, `mfs_indicator_options`, `mfs_assessments`, `mfs_assessment_details`, `education_videos`, `education_video_engagements` |
| Angsmart | `nursing_cares`, `nursing_care_plans`, `shift_reports`, `nursing_diagnosis_master` |

---

## 4. Cross-cutting tests

### 4.1 RBAC and navigation

| Actor | Expected | Verify |
|-------|----------|--------|
| Guest | Can open `/`, `/login`, `/register` | `/dashboard` and `/apps/*` redirect to login |
| Patient | `/dashboard` shows **Surgicare** and **ANSafe** only | No Angsmart or MDP cards |
| Patient | Staff URLs | **403** on `/apps/angsmart`, `/apps/surgicare` (staff), `/apps/ansafe` (staff), `/integration/patients` |
| Nurse / superadmin | `/dashboard` shows four cards | Surgicare, Angsmart, ANSafe, **Manajemen Data Pasien** |
| Nurse | Patient-only portals | **403** on `/apps/surgicare/patient`, `/apps/ansafe/patient` (use patient account instead) |
| Anyone | Legacy URL | `/apps/surgicon/...` → **301** to `/apps/surgicare/...` |

Checklist:

- [ ] Guest cannot access authenticated routes
- [ ] Patient launcher matches [`ApplicationLauncher`](../app/Support/ApplicationLauncher.php)
- [ ] Staff launcher shows four modules
- [ ] Surgicon redirect works

### 4.2 Profile (`/profile`)

**Expected view:** Settings/profile aligned with light aesthetic (glass cards, readable labels in Indonesian where applicable).

- [ ] Update name and/or email → success message; `users` row updated
- [ ] Change password with valid confirmation → can log in with new password
- [ ] Cancel / validation errors show without corrupting data
- [ ] (Optional) Delete account on a throwaway registered user only

**DB:** `users.name`, `users.email`, `users.password` (hashed) after save.

### 4.3 Responsive design and UX

Apply per [RESPONSIVE_DESIGN.md](RESPONSIVE_DESIGN.md). Test **at least one route per surface**: landing, launcher, MDP table, each module dashboard, one long form (nursing care or MFS assessment), one patient portal page.

**Viewport widths (px):** 320, 375, 768, 1024, 1280 — also 20px below/above `md` (768) and `lg` (1024) where layout shifts.

- [ ] No page-level horizontal scroll on primary content at **320px** (wide tables may scroll inside their container)
- [ ] Module navigation: collapsed menu vs persistent sidebar at `lg`
- [ ] Tables use inner horizontal scroll before the whole page scrolls
- [ ] **200% browser zoom** on one staff dashboard and one form-heavy screen remains usable
- [ ] Tablet **portrait and landscape** (768–1024) on Angsmart nursing-care flow if used on ward tablets
- [ ] Touch targets feel comfortable on tablet (aim for ~44px tap areas on primary actions)

**Browsers (minimum):** Chrome or Edge on desktop; spot-check Firefox; iOS Safari or Android Chrome for landing/login or patient portal if pilot devices differ.

### 4.4 Toasts, Alpine, and console

- [ ] ANSafe questionnaire inline saves show success toast without full page reload (see [deep ANSafe doc](manual-testing-angsmart-ansafe.md))
- [ ] MDP create/edit/discharge modals complete without JS errors
- [ ] Surgicare patient checklist saves without console errors (DevTools → Console)
- [ ] No uncaught Alpine or 404 asset errors on pages under test

---

## 5. Per-surface checklists

### 5.1 Public landing (`/`)

**Expected view:** Hospital landing (hero, education/CTA sections, path to staff login).

- [ ] Page loads without authentication
- [ ] Primary CTAs and navigation work
- [ ] Readable on mobile (320–375px); no broken layout on video/embed sections
- [ ] Staff can reach login from landing

**DB:** None expected from read-only browsing.

---

### 5.2 Authentication

Routes: `/login`, `/register`, `/forgot-password`, `/reset-password/{token}`, `/verify-email` (if enforced).

- [ ] Valid login → redirect to `/dashboard` (role-appropriate launcher)
- [ ] Invalid credentials → error message (Indonesian copy as implemented)
- [ ] Register new user (if enabled in your environment) → can verify email if required
- [ ] Forgot password flow sends link / shows confirmation (mail config dependent)
- [ ] Logout → cannot access `/dashboard` until login again
- [ ] Unverified user blocked from `verified` routes when email verification is required

**DB:** New row in `users` on register; `email_verified_at` when verified.

---

### 5.3 Staff launcher (`/dashboard`)

Login as **nurse@rumahsakit.com** or **superadmin@rumahsakit.com**.

**Expected view:** Light theme launcher — greeting, glass-style module cards, profile panel (role badge, email, logout). See [redesign dashboard doc](redesign_ui_ux_dashboard_utama.md).

- [ ] Time-based greeting displays
- [ ] Four cards: **Surgicare**, **Angsmart**, **ANSafe**, **Manajemen Data Pasien**
- [ ] Each card navigates to the correct module home
- [ ] Profile panel shows correct name, role, and email
- [ ] Logout returns to guest state

**DB:** None required for navigation-only test.

---

### 5.4 Manajemen Data Pasien (MDP)

Staff only: `role:nurse,doctor,superadmin,admin` on `/integration/patients`.

#### Active patients — `/integration/patients`

**Expected view:** Sidebar (MDP), table of active patients, actions for create/edit/discharge.

- [ ] Columns present: nama, nomor rekam medis, kamar, tanggal lahir, gender, status fase, aksi (per [crud-patient.md](crud-patient.md))
- [ ] Seeded rows include TEST_PASIEN_1 (`123456789123456789`) and TEST_PASIEN_2 (`987654321987654321`)
- [ ] **Tambah / create** modal → submit → row appears in table
- [ ] **Edit** modal → changes persist in table
- [ ] **Discharge** confirmation → patient leaves active list or shows discharged state per UI

**DB after create:**

- [ ] New row in `patients` (`medical_record_no` unique, `slug`, `phase_status`, `status`)
- [ ] Active row in `patient_admissions` (`status` = active, `admitted_at`, snapshot fields)

**DB after discharge:**

- [ ] Active admission closed (`patient_admissions.status` no longer active)
- [ ] `patients.status` = `discharged` (and phase reflects discharge where applicable)

#### Admission history — `/integration/patients/history`

- [ ] History table lists past admissions
- [ ] **Readmit** flow creates a new active admission for eligible patients

**DB after readmit:**

- [ ] New `patient_admissions` row with active status

#### Discharged patient + Surgicare portal

After discharging the patient linked to **pasien@rumahsakit.com**:

- [ ] Patient can still open `/apps/surgicare/patient` (read-only home)
- [ ] POST actions (checklist, understanding check, family notes) blocked with flash or **403** JSON — middleware [`EnsureDischargedPatientPortalReadOnly`](../app/Http/Middleware/EnsureDischargedPatientPortalReadOnly.php)
- [ ] Message along the lines of *Pasien sudah dipulangkan* / portal read-only

Re-seed or readmit before continuing Surgicare patient flow tests.

---

### 5.5 Surgicare — staff

Login as nurse. Base path: `/apps/surgicare`.

| Route | What you should see | Actions | DB |
|-------|---------------------|---------|-----|
| `/apps/surgicare` | Dashboard, stats / quick links to module areas | Navigate sidebar | `patients` counts match list |
| `/apps/surgicare/patients` | Daftar pasien from database | Open patient context if linked from UI | `patients` |
| `/apps/surgicare/guide-content` | Editable pre/post/family guide sections | Save content changes | `guide_contents` updated |
| `/apps/surgicare/guide-quiz` | Quiz questions and options | Add/edit/delete with confirmation where implemented | `guide_quiz_questions`, `guide_quiz_options` |
| `/apps/surgicare/monitoring` | Pemantauan akun pasien / progress list | Open patient detail links | `patient_guide_logs` per admission |
| `/apps/surgicare/monitoring/{patient}/pre-operative-checklist` | Staff view of pre-op checklist progress | Read-only mirror of patient data | `patient_guide_checklist_answers`, log `checklist_status` |
| `.../post-operative-checklist` | Post-op checklist progress | Same | Same tables, `POST_OP` guide type |
| `.../family-checklist` | Family support checklist | Same | `family_support_checklist_answers` |
| `.../understanding-check` | Quiz / understanding results | Same | `patient_guide_quiz_attempts`, `patient_guide_quiz_answers` |

Checklist:

- [ ] No hardcoded-only patient list; data matches seed after fresh migrate
- [ ] Guide content save survives refresh
- [ ] Quiz CRUD reflects in DB
- [ ] Monitoring updates after patient completes portal steps (coordinate with §5.6)

---

### 5.6 Surgicare — patient

Login as **pasien@rumahsakit.com**. Base: `/apps/surgicare/patient`.

**Gating:** Pre-operative checklist must be completed before post-operative guide is fully accessible; understanding checks align with guide progress — see [`EnsurePatientPortalGuideAccess`](../app/Http/Middleware/EnsurePatientPortalGuideAccess.php) and [patient-ui.md](patient-ui.md).

| Route | Expected view | Actions | DB |
|-------|---------------|---------|-----|
| `/apps/surgicare/patient` | Portal home, navigation to guides | Dismiss welcome (POST `/welcome`) → alert hidden for session | Session key `surgicare_portal_welcome_dismissed`; optional `patients.surgicare_portal_welcomed_at` |
| `/apps/surgicare/patient/pre-operative` | Pre-op education + checklist | Save checklist items | `patient_guide_checklist_answers`, `patient_guide_logs` (`PRE_OP`) |
| `/apps/surgicare/patient/post-operative` | Post-op content (locked until pre complete) | Complete checklist after unlock | `POST_OP` log/answers |
| `/apps/surgicare/patient/family-support` | Family education + checklist | Save notes/checklist | `patient_family_question_notes`, `family_support_checklist_answers` |
| `/apps/surgicare/patient/understanding-check/pre-operative` | Pre-op quiz | Submit answers | `patient_guide_quiz_attempts`, `patient_guide_quiz_answers` |
| `/apps/surgicare/patient/understanding-check/post-operative` | Post-op quiz | Submit after post guide allowed | Same tables |

**Legacy redirects (301):**

- [ ] `/apps/surgicare/patient/sebelum-operasi` → `pre-operative`
- [ ] `/apps/surgicare/patient/setelah-operasi` → `post-operative`
- [ ] `/apps/surgicare/patient/keluarga` → `family-support`
- [ ] `/apps/surgicare/patient/cek-pemahaman` → `understanding-check/pre-operative`

**Recommended sequence:**

1. [ ] Complete pre-operative checklist → finalize if UI requires
2. [ ] Confirm post-operative route unlocks (no redirect to pre-op)
3. [ ] Complete post-operative checklist
4. [ ] Submit understanding checks
5. [ ] As nurse, open monitoring routes for TEST_PASIEN_1 — values match patient actions

---

### 5.7 Angsmart — staff only

Login as nurse. Base: `/apps/angsmart`. Patients must **not** access this module (**403**).

**UI expectations:** No duplicate module title in content area; dashboard **doughnut** chart with center total and legend cards (counts / %). See [refactor_ui_ux_modul.md](refactor_ui_ux_modul.md).

| Route | What you should see | Actions | DB |
|-------|---------------------|---------|-----|
| `/apps/angsmart` | Dashboard chart + quick access | Sidebar navigation | — |
| `/apps/angsmart/patients` | Read-only patient list | No “add patient” route | `patients` |
| `/apps/angsmart/nursing-care` | Nursing care workspace | Open patient panel | — |
| `/apps/angsmart/patients/{patient}/nursing-care` | Form for selected patient | POST save | `nursing_cares` new/updated row |
| `/apps/angsmart/patients/{patient}/care-plan` | Rencana keperawatan; patient header (name, RM, bed) prominent | **+ Tambah Diagnosa** modal → save | `nursing_care_plans` |
| `/apps/angsmart/handover` | Serah terima shift form | Submit report | `shift_reports` (locked after submit per app rules) |

Checklist:

- [ ] Patient account gets **403** on `/apps/angsmart`
- [ ] Nursing care POST persists after refresh
- [ ] Care plan modal creates plan row
- [ ] Handover submit creates shift report

**Deep Angsmart items:** also run the Angsmart section in [manual-testing-angsmart-ansafe.md](manual-testing-angsmart-ansafe.md).

---

### 5.8 ANSafe — staff and patient

#### Staff (nurse) — `/apps/ansafe`

| Route | Summary |
|-------|---------|
| `/apps/ansafe` | Dashboard: stat cards, **Pasien Risiko Tinggi** table (tinggi only by default), RM search lookup |
| `/apps/ansafe/patients` | Full patient list; room / risk filters |
| `/apps/ansafe/questionnaire` | MFS questionnaire settings (Morse dimensions from DB) |
| `/apps/ansafe/patients/{patient}/assessment` | Staff MFS assessment form |
| `/apps/ansafe/education` | Video list |
| `/apps/ansafe/education/create`, `.../education/{video}` | Create / edit videos |
| `/apps/ansafe/patients/{patient}/family-monitoring` | Education history; **Yang Mengakses** = Pasien/Keluarga |

**Questionnaire (short smoke — full list in linked doc):**

- [ ] Dimensions load from `mfs_indicator_master` / `mfs_indicator_options`
- [ ] **Tambahkan** / **Simpan perubahan** / **Hapus** persist with toast (no full reload)
- [ ] **Reset ke Default** restores seeded Morse set
- [ ] Submit patient assessment → `mfs_assessments` + `mfs_assessment_details`; risk badge updates on lists

**Education:**

- [ ] Create/edit video → `education_videos`

#### Patient — `/apps/ansafe/patient`

Login as **pasien@rumahsakit.com** or **test@example.com**.

- [ ] **Video untuk Pasien** vs **Video untuk Keluarga** sections separated
- [ ] **Sudah dipahami** records engagement without manual “who watched” picker (category-driven)
- [ ] Patient MFS self-assessment saves to `mfs_assessments`
- [ ] Engagements appear on staff **Family monitoring** for that patient

**Run the full ANSafe and Angsmart checklists in [manual-testing-angsmart-ansafe.md](manual-testing-angsmart-ansafe.md)** (dashboard search, questionnaire edge cases, regression on Surgicare patient portal).

---

## 6. End-to-end smoke path (~30–45 min)

Recommended order for release sign-off (fresh seed, nurse + patient sessions):

1. [ ] `migrate:fresh --seed` + `npm run build` if needed
2. [ ] Landing + login as nurse → launcher (four cards)
3. [ ] MDP: view active patients; optional create/discharge/readmit on a test patient
4. [ ] Surgicare staff: skim guide-content / quiz; open monitoring for TEST_PASIEN_1
5. [ ] Logout → login as **pasien@rumahsakit.com** → pre-op → post-op → understanding check
6. [ ] ANSafe patient: video engagement + self MFS; staff family-monitoring shows history
7. [ ] Nurse: ANSafe dashboard assessment or questionnaire smoke
8. [ ] Angsmart: nursing care save + handover submit
9. [ ] Spot-check DB tables from §3 for one action per module
10. [ ] Responsive pass at 320 / 768 / 1024 on launcher + one module dashboard

```mermaid
flowchart LR
  seed[Fresh_seed] --> launcher[Staff_launcher]
  launcher --> mdp[MDP_create_or_view]
  mdp --> surgStaff[Surgicare_content]
  surgStaff --> surgPatient[Patient_pre_post_quiz]
  surgPatient --> ansafe[MFS_and_education]
  ansafe --> angsmart[Nursing_care_handover]
  angsmart --> db[Spot_check_DB]
```

---

## 7. Sign-off

| Field | Value |
|-------|--------|
| Tester | |
| Date | |
| Branch / commit | |
| Environment | local Sail / other |
| Browsers tested | |
| Viewports tested | |
| Fresh seed? | |
| Known failures / ticket links | |

---

## 8. Regression quick list

After any cross-module UI merge:

- [ ] Surgicare patient portal (`/apps/surgicare/patient`) works on fresh seed
- [ ] ANSafe questionnaire Alpine bindings (no silent save failures)
- [ ] Patient role still blocked from staff routes and Angsmart
- [ ] MDP discharge still enforces Surgicare portal read-only mutations
