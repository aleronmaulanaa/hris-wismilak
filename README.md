# HRIS Mini - Technical Test System Development Intern PT Wismilak Inti Makmur Tbk

Aplikasi web internal untuk mengelola data induk pegawai, memantau komposisi pegawai, menampilkan struktur organisasi sesuai hierarki Manager, dan menyajikan analitik hasil kuis serta keahlian pegawai.

**Stack:** Laravel 13 · PHP 8.3+ · MySQL · Bootstrap 5 · jQuery · DataTables · Chart.js · OrgChart - semua library disimpan lokal (Zero CDN).

## Fitur

| Fitur | Ringkasan | Akses |
|---|---|---|
| Daftar & CRUD Pegawai | Tambah, ubah, hapus (soft delete `active = 0`), cari & filter departemen/gender - semua via AJAX + validasi server-side (HTTP 422) | Lihat: publik · Ubah: login |
| Grafik Statistik | Pie Chart per gender, Bar Chart per departemen (departemen tanpa pegawai tetap tampil 0), data via AJAX | Publik |
| Struktur Organisasi | Org Chart hierarki departemen Manager yang login, dengan warna per level jabatan dan zoom | Manager saja (403 untuk lainnya) |
| Dashboard Analitik (bonus) | 5 metrik kuis & keahlian, hanya menghitung bawahan | Login |

## Instalasi

1. **Clone repository dan pasang dependency PHP.**

   ```bash
   git clone https://github.com/aleronmaulanaa/hris-wismilak.git hris-wismilak && cd hris-wismilak
   composer install
   ```

2. **Buat database kosong** bernama `hris_wismilak` (ganti `root` dengan user MySQL Anda):

   ```bash
   mysql -u root -p -e "CREATE DATABASE hris_wismilak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

3. **Salin file environment**, lalu buka `.env` dan isi `DB_USERNAME` serta `DB_PASSWORD` sesuai akun MySQL masing-masing. `DB_DATABASE` sudah berisi `hris_wismilak`.

   ```bash
   cp .env.example .env
   ```

4. **Buat application key.**

   ```bash
   php artisan key:generate
   ```

5. **Buat tabel dan isi data soal.**

   ```bash
   php artisan migrate --seed
   ```

6. **Tambahkan akun uji non-Manager** (`Dani`, untuk menguji penolakan 403).

   ```bash
   php artisan db:seed --class=DemoUserSeeder
   ```

7. **Jalankan aplikasi**, lalu buka http://127.0.0.1:8000.

   ```bash
   php artisan serve
   ```

Library frontend sudah tersedia di `public/assets/vendor`, jadi `npm install` tidak diperlukan untuk menjalankan aplikasi. Untuk memperbarui library: `npm install && npm run copy-vendor`.

Session, cache, dan queue memakai driver `file`/`sync`, sehingga database hanya berisi 9 tabel soal (+ tabel `migrations`).

## Cara Penggunaan

1. **Tanpa login:** buka halaman Pegawai untuk melihat, mencari, dan memfilter pegawai per departemen/gender, lalu halaman Statistik untuk melihat Pie Chart gender dan Bar Chart departemen.
2. **Login sebagai Manager** (contoh `Nadia` / `123456`):
   - tambah, ubah, dan hapus pegawai lewat tombol di halaman Pegawai;
   - buka Struktur Organisasi; zoom dengan tombol `-`, `+`, `Reset`, pinch trackpad, atau Ctrl + scroll;
   - buka Dashboard untuk melihat 5 metrik kuis & keahlian bawahan.
3. **Login sebagai `Dani` / `123456`** (non-Manager): menu Struktur Organisasi tidak muncul, membuka `/struktur-organisasi` langsung menghasilkan 403, dan Dashboard hanya berisi data pribadi.
4. **Logout** lewat tombol di navbar.

## Akun uji (password semua: `123456`)

| Username | Pegawai | Jabatan | Keterangan |
|---|---|---|---|
| Nadia | Nadia (id 64) | Manager HR | Data soal |
| Joni | Joni (id 16) | Manager IT | Data soal |
| Ayu | Ayu (id 48) | Manager AUDIT | Data soal |
| Agus · Bayu · Basuki · Irfan | - | Manager SUPPORT · PRODUCTION · SALES · FACTORY | Data soal |
| Dani | Dani (id 6) | Supervisor HR | **Tambahan** dari `DemoUserSeeder` untuk menguji penolakan 403 |

## Asumsi

Hal-hal berikut tidak diatur eksplisit di dokumen soal, sehingga saya tetapkan sebagai berikut:

1. **Hierarki Org Chart** (dikonfirmasi tim rekrutmen). Pegawai dengan jabatan `iskepaladepartement = 1` adalah kepala departemennya; seluruh pegawai aktif lain di departemen yang sama (alur pegawai → jabatan → departemen) adalah bawahannya.
2. **Level jabatan.** Hanya untuk urutan dan warna node: Manager = `iskepaladepartement = 1`; Supervisor = nama jabatan diawali "Supervisor"; sisanya Staff.
3. **Cakupan Dashboard.** Manager: hanya bawahan (pegawai aktif di departemennya, tanpa dirinya). Non-Manager: hanya data dirinya.
4. **Hak akses halaman Pegawai.** Daftar dan grafik statistik dapat dilihat tanpa login; tambah, ubah, dan hapus wajib login.
5. **Akun uji non-Manager.** Seluruh akun `auth` di soal adalah Manager, sehingga ditambahkan akun `Dani` di seeder terpisah.
6. **Nilai kuis.** Nilai = jumlah soal benar ÷ jumlah soal aktif × 100. Soal yang tidak dijawab dihitung salah; pegawai tanpa jawaban kuis tidak ikut dirata-rata.
7. **Login.** Berhasil hanya jika akun dan pegawainya sama-sama aktif.

### Temuan pada data soal

- Detail_Jawaban_Pegawai tertulis 480 baris tetapi berisi 479; jawaban soal 5 milik pegawai Bunga (id 49) tidak ada dan dihitung salah.
- Kolom keahlian berisi ID duplikat (mis. `2,5,5`); rekap keahlian menghitung pegawai unik.

## Struktur proyek

```
app/Http/Controllers   Controller tipis per halaman (Pegawai, Statistik, Auth, OrgChart, Dashboard)
app/Http/Middleware    EnsureManager (role guard Org Chart, BR-04)
app/Http/Requests      PegawaiRequest (validasi BR-03), PegawaiFilterRequest, LoginRequest
app/Models             9 model sesuai tabel soal (tabel `auth` → AuthAccount)
app/Services           HierarchyService (bawahan & tree), QuizAnalyticsService (metrik dashboard)
app/View/Composers     NavigationComposer (data navbar, agar tidak ada query di Blade)
app/helpers.php        asset_v() untuk asset versioning (?v=<filemtime>)
database/seeders/data  Dataset soal (JSON)
resources/views        Blade per halaman + components/ (modal, kartu KPI, kartu grafik)
public/assets          vendor/ (library lokal), css/, js/ per halaman
tests/Feature          Uji CRUD, validasi, akses, statistik, org chart, dan angka dashboard
tests/Unit             Uji normalisasi & pencocokan jawaban kuis (BR-06)
```

## Pengujian

```bash
php artisan test
```

Test memakai SQLite in-memory (lihat `phpunit.xml`), jadi tidak menyentuh database MySQL lokal.

Angka dashboard diverifikasi terhadap perhitungan terpisah untuk ketujuh Manager; contoh untuk Manager HR (Nadia): 11 bawahan, 5 bernilai sempurna, rata-rata 76,36.

## Penggunaan AI

Saya menggunakan Claude (Anthropic) sebagai asisten: Claude chat untuk berdiskusi dan mereview hasil, serta Claude Code untuk menulis kode per tahap berdasarkan spesifikasi yang saya susun.

- **Analisis soal:** AI membantu mencari solusi atas kejanggalan pada data contoh soal (detail jawaban 479 baris, bukan 480; keahlian berisi ID ganda; tidak ada kolom atasan). Hal yang belum jelas saya konfirmasi langsung ke tim rekrutmen, misalnya aturan hierarki per departemen.
- **Dataset:** data yang diolah adalah data dummy dari dokumen soal, bukan data pegawai riil. AI membantu mengubahnya menjadi file seed, lalu jumlah baris dan sampelnya saya cek ulang.
- **Keputusan desain tetap di tangan saya:** asumsi pada bagian Asumsi, pemilihan versi library (orgchart 5 agar konsisten dengan jQuery), dan perbaikan arsitektur saat review (pengecekan Manager dipindah dari Blade ke View Composer agar tidak ada query di View).
- **Review dan pengujian:** setiap tahap saya uji manual sebelum commit. Dari situ saya menemukan bug penomoran tabel saat melompat halaman, lalu menelusuri akar masalahnya dan memperbaikinya. Angka dashboard saya cocokkan dengan perhitungan pembanding yang terpisah.
- **Kerahasiaan data:** untuk data perusahaan yang sebenarnya, misalnya data pegawai, saya hanya akan memasukkannya ke layanan AI jika diizinkan dan sesuai kebijakan perusahaan.

Alasan saya memakai AI: mempercepat pekerjaan yang repetitif dan rawan salah ketik, sehingga waktu saya bisa difokuskan pada keputusan, pemahaman alur kode, dan pengujian. Seluruh kode tetap menjadi tanggung jawab saya dan siap saya jelaskan pada sesi demo.
