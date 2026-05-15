# PRD — SpellMaster: Spelling Bee Practice Web App
**Version:** 1.2  
**Author:** Eko Aji Prasetyo, S.Pd.  
**Date:** 14 Mei 2026  
**Status:** Draft  
**Changelog v1.1:** Update tech stack ke versi terbaru yang telah diverifikasi (14 Mei 2026)  
**Changelog v1.2:** Perjelas arsitektur frontend Livewire + Alpine.js hybrid, tambah sub-section 7.2, update F-03 dan checklist Phase 3 (14 Mei 2026)

---

## 1. Ringkasan Proyek

**SpellMaster** adalah aplikasi web latihan spelling bee berbasis mobile-first yang memungkinkan siswa SMA/MA/SMK berlatih mengeja kata secara mandiri menggunakan suara. Sistem memainkan audio kata (TTS natural), siswa mengeja huruf per huruf secara lisan, dan sistem memvalidasi ejaan melalui speech-to-text. Admin mengelola bank kata, kategori, dan konfigurasi melalui panel tersendiri.

**Tujuan utama:**
- Membantu siswa mempersiapkan diri menghadapi kompetisi spelling bee
- Menyediakan platform latihan mandiri yang menyenangkan dan terukur
- Mendukung guru/panitia dalam mengelola materi lomba secara efisien

---

## 2. Lingkup Proyek

### Dalam Lingkup
- Halaman publik (landing page + sesi bermain) tanpa login siswa
- Input nama siswa dan penyimpanan session sebelum bermain
- Pemutaran audio kata (TTS natural, pre-generated)
- Speech-to-text untuk ejaan huruf per huruf + tombol "Selesai"
- Validasi ejaan dan notifikasi hasil (benar/salah)
- Riwayat sesi dan skor per siswa (session-based)
- Panel admin: manajemen kata, kategori, trigger generate TTS
- Statistik penggunaan kata

### Di Luar Lingkup (v1.0)
- Autentikasi siswa / akun siswa permanen
- Multiplayer / kompetisi real-time antar siswa
- Integrasi dengan platform LMS
- Aplikasi mobile native (Android/iOS)
- Leaderboard publik lintas sekolah

---

## 3. Target Pengguna

| Peran | Deskripsi |
|---|---|
| **Siswa** | Pelajar SMA/MA/SMK yang berlatih spelling bee secara mandiri, tanpa akun, mobile-first |
| **Admin/Guru** | Guru bahasa Inggris atau panitia lomba yang mengelola bank kata dan kategori |

---

## 4. User Stories

### Siswa
- Sebagai siswa, saya ingin menginput nama saya sebelum bermain agar sesi latihan tercatat.
- Sebagai siswa, saya ingin mendengar audio pengucapan kata dengan suara yang jelas dan natural.
- Sebagai siswa, saya ingin mengeja kata huruf per huruf menggunakan suara saya.
- Sebagai siswa, saya ingin melihat huruf yang saya ucapkan muncul satu per satu di layar.
- Sebagai siswa, saya ingin mengklik tombol "Selesai" untuk mengonfirmasi ejaan saya.
- Sebagai siswa, saya ingin mendapat feedback langsung apakah ejaan saya benar atau salah.
- Sebagai siswa, saya ingin mendengar ulang audio kata jika belum yakin (max 2x di mode ujian).
- Sebagai siswa, saya ingin memilih kategori kata sebelum memulai latihan.
- Sebagai siswa, saya ingin melihat ringkasan skor di akhir sesi.

### Admin
- Sebagai admin, saya ingin menambah, mengedit, dan menghapus kata dalam bank kata.
- Sebagai admin, saya ingin mengelompokkan kata ke dalam kategori dan level kesulitan.
- Sebagai admin, saya ingin mengimpor kata secara massal via file CSV/Excel.
- Sebagai admin, saya ingin men-trigger generate audio TTS untuk kata yang baru ditambahkan.
- Sebagai admin, saya ingin mempreview audio sebelum kata dipublikasikan.
- Sebagai admin, saya ingin melihat statistik kata mana yang paling sering salah dieja.

---

## 5. Alur Aplikasi

### 5.1 Alur Siswa (Happy Path)

```
[Landing Page]
     │
     ▼
[Input Nama Siswa] → [Pilih Kategori / Level]
     │
     ▼
[Halaman Bermain]
     │
     ├─ [Tekan PLAY] → Audio kata diputar
     │
     ├─ [Siswa bicara huruf per huruf] → STT menangkap & menampilkan huruf
     │
     ├─ [Huruf muncul satu per satu di layar]
     │
     ├─ [Tekan SELESAI] → Sistem assembles kata dari huruf
     │
     ├─ [Validasi: kata cocok?]
     │     ├─ ✅ BENAR → Notifikasi sukses + poin + kata berikutnya
     │     └─ ❌ SALAH → Notifikasi gagal + tampilkan jawaban benar + kata berikutnya
     │
     └─ [Setelah semua kata] → [Ringkasan Skor Sesi]
```

### 5.2 Alur Admin

```
[Login Admin]
     │
     ├─ [Manajemen Kata]
     │     ├─ Tambah / Edit / Hapus kata
     │     ├─ Set kategori & level
     │     ├─ Import CSV
     │     └─ Generate TTS → Preview audio → Publikasi
     │
     └─ [Dashboard Statistik]
           ├─ Kata paling sering salah
           ├─ Total sesi & siswa
           └─ Distribusi skor per kategori
```

---

## 6. Fitur Detail

### 6.1 Modul Publik

#### F-01 — Onboarding Siswa
- Form input nama siswa (required, max 60 karakter)
- Pilihan kategori kata (dropdown atau card pilihan)
- Pilihan mode: **Latihan** (dengar ulang unlimited) atau **Ujian** (max 2x play)
- Session disimpan di `localStorage` atau `sessionStorage` browser

#### F-02 — Audio Playback
- Tombol PLAY memutar file audio TTS yang telah di-generate admin
- Indikator visual saat audio sedang berjalan
- Tombol ulang dengan counter tersisa (mode ujian: maks 2x)
- Opsional: siswa bisa meminta definisi kata (text only, tanpa audio)

#### F-03 — Speech-to-Text Ejaan
Seluruh logika F-03 diimplementasikan di **Alpine.js** (client-side) — tidak ada round-trip ke server selama proses mengeja berlangsung.

- Gunakan **Web Speech API** (SpeechRecognition) — native browser, gratis, diinisialisasi dari Alpine component
- Mode: continuous recognition dengan silence detection (jeda ~1.5 detik = 1 huruf terkunci)
- Setiap huruf yang dikenali ditampilkan sebagai kartu/chip individual di layar, dirender oleh Alpine
- Siswa bisa menghapus huruf terakhir jika salah (tombol backspace — dikontrol Alpine)
- Tombol **SELESAI** mengunci input Alpine dan mengirim assembled word ke Livewire via `$wire.validateAnswer()` untuk divalidasi di server

#### F-04 — Letter Assembly & Validasi
- Huruf-huruf yang terkumpul di-join menjadi string kata
- Dibandingkan dengan `correct_word` dari database (case-insensitive)
- Hasil:
  - ✅ Benar: animasi sukses + suara ding + poin bertambah
  - ❌ Salah: animasi gagal + tampilkan jawaban benar + penjelasan singkat

#### F-05 — Skor & Riwayat Sesi
- Skor dihitung: +10 per kata benar, -0 per kata salah (bisa dikonfigurasi)
- Streak counter: berapa kata benar berturut-turut
- Ringkasan akhir sesi: nama, kategori, skor, akurasi %, daftar kata salah

### 6.2 Modul Admin

#### F-06 — Autentikasi Admin
- Login dengan email + password
- Satu akun super-admin (awal), bisa tambah akun admin lain

#### F-07 — Manajemen Kata (Word Bank)
- CRUD kata dengan field:
  - `word` (string, required)
  - `category_id` (relasi)
  - `difficulty` (easy / medium / hard)
  - `definition` (text, opsional — untuk hint siswa)
  - `audio_path` (path file TTS yang di-generate)
  - `is_published` (boolean)
- Import massal via CSV/XLSX (kolom: word, category, difficulty, definition)
- Filter & search di tabel

#### F-08 — Generate TTS
- Admin memilih kata (satu atau massal) → klik "Generate Audio"
- Backend memanggil **Google Cloud TTS API** (free tier: 1 juta karakter/bulan WaveNet, 4 juta karakter Neural2)
- File audio disimpan sebagai `.mp3` di storage lokal / cloud storage
- Status audio: `pending` → `generated` → `published`
- Preview audio langsung dari panel admin

#### F-09 — Manajemen Kategori
- CRUD kategori (nama, deskripsi, warna label)
- Aktif/nonaktif kategori di halaman publik

#### F-10 — Statistik & Dashboard
- Total kata per kategori & level
- Total sesi hari ini / minggu / bulan
- Top 10 kata paling sering salah
- Grafik distribusi skor siswa

---

## 7. Spesifikasi Teknis

### 7.1 Tech Stack

| Layer | Teknologi | Versi Stabil | Keterangan |
|---|---|---|---|
| Runtime | PHP | **8.4.x** | 8.4 = production-safe, fully supported hingga Des 2028. PHP 8.5 sudah rilis tapi masih awal — tunggu beberapa patch sebelum produksi |
| Backend Framework | Laravel | **13.x** (13.6.0) | Dirilis 17 Mar 2026, zero breaking changes dari L12, minimum PHP 8.3. Termasuk Laravel AI SDK first-party |
| Admin Panel | Filament | **v5.x** (5.6.3) | Versi terbaru stabil (11 Mei 2026). Sudah support Tailwind v4 native, performa lebih cepat, nested resources, MFA built-in |
| Frontend Reaktif | Livewire | **v4.x** (4.3.0) | Stabil sejak awal 2026. 60% lebih sedikit DOM update, parallel requests, single-file components. Wajib untuk Filament v5 |
| CSS Framework | Tailwind CSS | **v4.3** | Dirilis 8 Mei 2026. CSS-first config, Lightning CSS engine, 5x faster builds. Sudah terintegrasi native di Filament v5 |
| Database | MySQL | **8.0.x** | cPanel shared hosting, LTS, stabil dan didukung penuh Laravel 13 |
| TTS Provider | Google Cloud TTS | v1 | Neural2 / WaveNet voice, free tier 1 juta karakter/bulan |
| STT Engine | Web Speech API | Native | Browser built-in, gratis, tanpa dependensi eksternal |
| JS Interactivity | Alpine.js | **v3.x** | Sudah termasuk dalam Livewire v4 / Filament v5. **Wajib** sebagai layer client-side untuk Web Speech API, letter chip rendering, silence detection, dan animasi feedback — bukan opsional |
| Storage Audio | Laravel Storage | — | Local disk / S3-compatible via Flysystem |
| Hosting | cPanel Shared | — | Sama seperti englishfun.my.id |
| Version Control | Git + GitHub | — | Deployment via GitHub Actions atau manual pull |

> **Catatan kompatibilitas:** Laravel 13 + Filament v5 + Livewire v4 + Tailwind v4 adalah kombinasi yang dirancang berjalan bersama — Filament v5 secara resmi hanya mendukung Livewire v4 dan Tailwind v4. Jangan mix versi lama dari salah satu komponen ini.

### 7.2 Arsitektur Frontend: Livewire + Alpine.js (Hybrid)

Halaman publik (game) menggunakan **pendekatan hybrid** — bukan Livewire murni, bukan React, melainkan Livewire untuk state server-side dan Alpine.js untuk semua interaksi client-side yang tidak membutuhkan server.

**Mengapa tidak React.js?**
React lebih tepat untuk aplikasi SPA berat dengan state kompleks, real-time multiplayer, atau tim yang sudah fasih React. Untuk SpellMaster v1.0, React menambah overhead yang tidak perlu: build tooling lebih kompleks, tidak cocok dengan cPanel shared hosting, dan menciptakan dua paradigma berbeda dalam satu project (React untuk publik, Livewire untuk admin Filament).

**Pembagian tanggung jawab:**

```
LIVEWIRE menangani (server-driven):
├── Memuat kata dari database per sesi
├── Menerima hasil assembled word dari Alpine
├── Validasi jawaban (benar/salah) di server
├── Menyimpan jawaban ke session_answers
├── Update skor dan streak
└── Navigasi ke kata berikutnya

ALPINE.JS menangani (client-driven, tanpa round-trip server):
├── Web Speech API — start/stop recognition
├── Letter normalization map (real-time)
├── Silence detection timer (1.5 detik)
├── Letter chip rendering per huruf
├── Animasi chip masuk satu per satu
├── Tombol backspace (hapus huruf terakhir)
├── Audio playback control + counter play
└── Animasi feedback benar/salah
```

**Komunikasi Alpine → Livewire:**
Alpine.js berkomunikasi ke Livewire via `$wire` object yang sudah tersedia built-in di Livewire v4. Saat siswa klik SELESAI, Alpine mengirim assembled word ke Livewire method untuk divalidasi:

```javascript
// Contoh di Alpine component
$wire.validateAnswer(this.assembledWord)
```

Dengan pola ini, semua logika STT yang cepat dan frekuensi tinggi (per huruf) tetap di client — tidak membebani server. Hanya satu request ke server saat validasi akhir.

### 7.3 TTS: Google Cloud TTS Setup

```
Provider    : Google Cloud Text-to-Speech API
Voice       : en-US-Neural2-F atau en-US-Neural2-D
Format      : MP3, 24000 Hz
Free Tier   : 1 juta karakter/bulan (Neural2/WaveNet)
Trigger     : Admin panel → backend Laravel memanggil API → simpan .mp3
```

Catatan: Audio di-generate SATU KALI saat admin input kata, bukan real-time saat siswa bermain. Ini memastikan stabilitas dan tidak memboroskan API quota.

### 7.4 STT: Web Speech API — Strategi Penanganan Huruf Tunggal

Problem utama: browser STT mengenali `"B"` sebagai `"be"` atau `"bee"`.

**Solusi yang diimplementasikan:**

```
1. Transcript normalization:
   - "be" → "B", "bee" → "B"
   - "see" → "C", "sea" → "C"  
   - "are" → "R", "why" → "Y"
   - "you" → "U", "double u" → "W"
   - Mapping lengkap untuk semua 26 huruf

2. Confidence threshold:
   - Hanya terima hasil STT dengan confidence >= 0.7
   - Di bawah threshold: minta ulang / ignore

3. Silence detection:
   - Jeda >= 1.5 detik setelah bicara → huruf dikunci
   - Visual indicator: huruf berubah dari "mendengarkan..." ke chip terkunci

4. Fallback manual:
   - Tombol keyboard on-screen tersedia sebagai fallback
   - Berguna di lingkungan dengan mikrofon buruk
```

### 7.5 Database Schema (Simplified)

```sql
categories
  id, name, description, color, is_active, created_at, updated_at

words
  id, category_id, word, difficulty, definition
  audio_path, audio_status (pending/generated/published)
  is_published, created_at, updated_at

sessions
  id, student_name, category_id, mode (practice/exam)
  score, total_words, correct_count, started_at, ended_at

session_answers
  id, session_id, word_id, student_answer, is_correct, created_at
```

---

## 8. Desain & UI/UX

### 8.1 Filosofi Desain

**Nama desain:** *"Chalk & Neon"*

Menggabungkan estetika papan tulis sekolah yang familiar dengan aksen neon yang energik — menyampaikan rasa kompetisi dan semangat belajar. Bukan tampilan SaaS generik, bukan flat design korporat. Terasa seperti arena lomba, bukan aplikasi kuis biasa.

### 8.2 Palet Warna

| Token | Hex | Penggunaan |
|---|---|---|
| `--ink-black` | `#1A1A2E` | Background utama, deep navy-black |
| `--chalk-white` | `#F0EDE6` | Text utama, terasa seperti chalk |
| `--neon-teal` | `#00F5D4` | Aksen utama, CTA, highlight aktif |
| `--neon-amber` | `#FFB830` | Status benar, poin, streak |
| `--neon-coral` | `#FF6B6B` | Status salah, error |
| `--slate-card` | `#16213E` | Card & panel background |
| `--muted-border` | `#2A2D5E` | Border, divider, disabled |

### 8.3 Tipografi

| Peran | Font | Keterangan |
|---|---|---|
| Heading / Display | **Space Grotesk** | Geometric, modern, sedikit quirky |
| Body / UI | **Inter** | Sangat legible di mobile |
| Letter Display (chip huruf) | **JetBrains Mono** | Monospace, jelas satu per satu |
| Semua font dari | Google Fonts | Gratis, CDN cepat |

### 8.4 Komponen Kunci

**Halaman Onboarding:**
- Dark background dengan ilustrasi tipografi abstrak (CSS/SVG, bukan gambar)
- Card input nama mengapung di tengah layar
- Tombol kategori berbentuk pill dengan warna label kategori

**Halaman Bermain:**
- Layar dibagi dua zona: zona atas (audio + status) dan zona bawah (huruf + kontrol)
- Tombol PLAY berukuran besar, ikon speaker dengan animasi ripple saat diputar
- Area huruf: chip per huruf muncul satu per satu dengan animasi slide-in
  ```
  [ B ] [ E ] [ A ] [ U ] [ T ] [ I ] [ _ ]  ← sedang mendengarkan
  ```
- Huruf terkunci: chip berwarna `--chalk-white` dengan border solid
- Huruf aktif (sedang dikenali): chip beranimasi pulse dengan border `--neon-teal`
- Tombol SELESAI: full-width, warna `--neon-teal`, ukuran besar (44px height min)
- Tombol backspace: icon saja, di pojok kanan area huruf

**Feedback Modal:**
- ✅ Benar: overlay hijau neon, animasi confetti ringan (CSS), teks "CORRECT!"
- ❌ Salah: overlay coral, teks "WRONG", tampilkan ejaan benar dengan animasi huruf satu per satu

**Ringkasan Sesi:**
- Dark card dengan breakdown: skor, akurasi, streak terbaik
- Daftar kata salah dengan ejaan benar
- Tombol "Main Lagi" dan "Ganti Kategori"

### 8.5 Prinsip Mobile-First

- Minimum touch target: 44×44px untuk semua tombol interaktif
- Font size minimum: 16px (mencegah auto-zoom di iOS)
- Tidak ada hover-only interaction
- Tombol PLAY dan SELESAI harus bisa dicapai jempol tanpa menggeser (bottom 1/3 layar)
- Orientasi: portrait-first, landscape disupport tapi bukan prioritas

### 8.6 Admin Panel (Filament v5)

- Gunakan tema default Filament v5 dengan override warna primary ke `#00F5D4` via CSS `@theme`
- Filament v5 sudah CSS-first — kustomisasi warna langsung di CSS, tanpa `tailwind.config.js`
- Desain admin tidak perlu seindah publik — prioritaskan efisiensi kerja
- Tambahkan widget dashboard dengan chart statistik kata
- Manfaatkan fitur nested resources Filament v5 untuk relasi kategori → kata

---

## 9. Tahapan Pengembangan

### Phase 0 — Setup & Fondasi (Estimasi: 3–5 hari)

**Goal:** Project siap dikembangkan, environment berjalan.

- [ ] Inisialisasi project Laravel 12
- [ ] Install & konfigurasi Filament v3 + Livewire v3
- [ ] Konfigurasi Tailwind CSS v4
- [ ] Setup database MySQL, buat migration awal (categories, words, sessions, session_answers)
- [ ] Konfigurasi Laravel Storage untuk file audio
- [ ] Setup Google Cloud TTS: buat project GCP, aktifkan API, generate service account key
- [ ] Test koneksi TTS API dengan satu kata sample
- [ ] Setup Git repository & struktur folder
- [ ] Deploy skeleton ke hosting (cPanel) untuk verifikasi environment production

**Deliverable:** Laravel berjalan di production, TTS API terkoneksi, database terbuat.

---

### Phase 1 — Admin Panel (Estimasi: 5–7 hari)

**Goal:** Admin bisa kelola kata dan generate audio.

- [ ] Filament Resource: `CategoryResource` (CRUD kategori)
- [ ] Filament Resource: `WordResource` (CRUD kata, filter, search)
- [ ] Filament Action: "Generate Audio" untuk satu kata
- [ ] Filament Action: "Generate Audio Massal" (bulk action)
- [ ] Backend service: `TtsService` — wrapper Google Cloud TTS, simpan `.mp3` ke storage
- [ ] Filament: preview audio di tabel word list (HTML audio player inline)
- [ ] Import CSV/XLSX untuk bulk import kata
- [ ] Toggle `is_published` per kata
- [ ] Autentikasi admin (Filament Shield atau default auth)

**Deliverable:** Admin bisa input kata, generate audio, preview, dan publish.

---

### Phase 2 — Halaman Publik: Onboarding & Pilih Kategori (Estimasi: 3–4 hari)

**Goal:** Siswa bisa masuk dan memilih sesi latihan.

- [ ] Landing page dengan branding SpellMaster
- [ ] Form input nama siswa (validasi, simpan ke session)
- [ ] Halaman pilih kategori (tampilkan kategori aktif dari DB)
- [ ] Pilih mode: Latihan vs Ujian
- [ ] Buat session record di database saat siswa mulai
- [ ] Routing: `/play/{category}/{mode}`

**Deliverable:** Siswa bisa onboarding dan masuk ke halaman bermain (belum ada fitur eja).

---

### Phase 3 — Core Game: Audio + STT + Validasi (Estimasi: 7–10 hari)

**Goal:** Fitur inti spelling bee berjalan end-to-end.

**Livewire (`SpellingGame` component):**
- [ ] Livewire component: `SpellingGame`
- [ ] Load kata random dari kategori terpilih (exclude kata sudah dimainkan dalam sesi)
- [ ] Method `validateAnswer(string $word)` — terima assembled word dari Alpine, validasi server-side
- [ ] Simpan jawaban ke `session_answers`
- [ ] Update skor & streak, emit event ke Alpine untuk trigger feedback
- [ ] Load kata berikutnya setelah feedback selesai
- [ ] Progress indicator: kata ke-N dari total

**Alpine.js (client-side, tanpa server round-trip):**
- [ ] Inisialisasi Web Speech API (SpeechRecognition) dari Alpine component
- [ ] Letter normalization map: "be" → B, "see" → C, dst. (semua 26 huruf)
- [ ] Silence detection timer: jeda 1.5 detik = huruf dikunci ke array
- [ ] Letter chip rendering: huruf muncul satu per satu dengan animasi slide-in
- [ ] Tombol backspace: hapus huruf terakhir dari array
- [ ] Tombol fallback keyboard on-screen
- [ ] Audio playback control + counter play (mode ujian: maks 2x)
- [ ] Tombol SELESAI: join array huruf → kirim ke `$wire.validateAnswer()`
- [ ] Animasi feedback: benar (confetti CSS) / salah (tampilkan jawaban benar)

**Deliverable:** Alur game lengkap berjalan end-to-end di mobile.

---

### Phase 4 — Ringkasan Sesi & Polish (Estimasi: 3–4 hari)

**Goal:** Pengalaman lengkap dari awal sampai akhir, terasa polished.

- [ ] Halaman ringkasan sesi: skor, akurasi, streak, daftar kata salah
- [ ] Animasi feedback (CSS confetti, transisi antar kata)
- [ ] Tombol "Main Lagi" dan "Ganti Kategori"
- [ ] Responsiveness audit di berbagai ukuran layar mobile
- [ ] Cross-browser test STT (Chrome Android prioritas)
- [ ] Loading state & error handling (mikrofon tidak diizinkan, audio gagal load)
- [ ] Pesan fallback jika browser tidak support Web Speech API

**Deliverable:** Aplikasi terasa selesai dan nyaman digunakan siswa.

---

### Phase 5 — Admin Dashboard & Statistik (Estimasi: 3–4 hari)

**Goal:** Admin punya visibilitas terhadap penggunaan.

- [ ] Filament Dashboard widget: total sesi, total kata, siswa hari ini
- [ ] Chart: top 10 kata paling sering salah
- [ ] Chart: distribusi skor per kategori
- [ ] Tabel log sesi: nama siswa, kategori, skor, waktu
- [ ] Export data sesi ke CSV

**Deliverable:** Admin bisa monitoring dan evaluasi efektivitas kata.

---

### Phase 6 — Hardening & Launch (Estimasi: 2–3 hari)

**Goal:** Siap digunakan siswa secara publik.

- [ ] Security review: CSRF, rate limiting (anti-spam generate TTS)
- [ ] Optimize audio file serving (caching headers, CDN jika ada)
- [ ] SEO dasar: meta tags, open graph
- [ ] Error monitoring setup (Laravel Telescope atau log sederhana)
- [ ] Final UAT bersama 3–5 siswa
- [ ] Dokumentasi singkat untuk admin (cara input kata & generate audio)
- [ ] Go live

**Deliverable:** Aplikasi live dan siap diakses publik.

---

## 10. Risiko & Mitigasi

| Risiko | Probabilitas | Dampak | Mitigasi |
|---|---|---|---|
| STT tidak akurat untuk huruf tunggal | Tinggi | Tinggi | Normalization map + fallback keyboard on-screen |
| Google Cloud TTS quota habis | Rendah | Sedang | Monitor usage; pre-generate semua kata sekali saja |
| Web Speech API tidak didukung browser | Sedang | Tinggi | Deteksi awal + fallback keyboard + pesan informatif |
| Audio file tidak ter-load (jaringan lambat) | Sedang | Sedang | Preload audio sebelum game mulai + loading indicator |
| Mikrofon tidak diizinkan siswa | Sedang | Tinggi | Prompt izin yang jelas + fallback keyboard selalu tersedia |

---

## 11. Kriteria Keberhasilan (v1.0)

- [ ] Siswa bisa menyelesaikan satu sesi 10 kata tanpa error fatal di Chrome Android
- [ ] Akurasi STT untuk huruf tunggal ≥ 80% (dengan normalization map)
- [ ] Audio TTS terdengar natural dan jelas (Neural2 voice)
- [ ] Admin bisa menambah 50 kata dan generate audio dalam < 10 menit
- [ ] Halaman bermain load di bawah 3 detik pada koneksi 4G
- [ ] Tidak ada data sesi yang hilang jika siswa refresh halaman

---

## 12. Referensi & Resource

- Google Cloud TTS Documentation: https://cloud.google.com/text-to-speech/docs
- Web Speech API MDN: https://developer.mozilla.org/en-US/docs/Web/API/Web_Speech_API
- Laravel 13 Documentation: https://laravel.com/docs/13.x
- Filament v5 Documentation: https://filamentphp.com/docs/5.x
- Livewire v4 Documentation: https://livewire.laravel.com/docs/4.x
- Tailwind CSS v4 Documentation: https://tailwindcss.com/docs
- Space Grotesk Font: https://fonts.google.com/specimen/Space+Grotesk
- Inter Font: https://fonts.google.com/specimen/Inter
- JetBrains Mono Font: https://fonts.google.com/specimen/JetBrains+Mono

---

*PRD ini dibuat sebagai panduan pengembangan SpellMaster v1.0. Setiap perubahan scope harus didiskusikan dan dicatat sebagai revisi dokumen.*
