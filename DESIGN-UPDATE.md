# DESIGN.md — EngLearn CBT

> `DESIGN-UPDATE.md` adalah catatan lama. Untuk desain, `DESIGN.md` ini yang berlaku.

Panduan desain untuk proyek `english-cbt` (Laravel Blade, Tailwind CDN, DataTables, Font Awesome). Taruh file ini di root proyek dan baca sebelum mengubah view atau `public/css/englearn-theme.css`. Kalau ada konflik antara prompt dan file ini, file ini yang dipakai.

## 1. Arah desain

EngLearn dipakai guru dan siswa untuk pekerjaan yang serius: mengerjakan kuis dengan timer, mengumpulkan tugas, membaca nilai. Tampilannya harus tenang, rapi, dan cepat dipindai, seperti alat kerja yang dirancang dengan teliti.

- **Isi lebih penting dari hiasan.** Struktur dibangun dari tipografi, garis tipis, dan jarak, bukan dari bayangan, gradasi, atau bentuk dekoratif.
- **Satu aksen.** Ungu merek dipakai solid dan hemat, hanya untuk aksi utama, tautan, dan status aktif.
- **Angka adalah bintang.** Skor, timer, dan tenggat memakai angka tabular yang besar dan jelas.
- **Warna tidak pernah satu-satunya penanda.** Status selalu punya teks atau ikon.

## 2. Kondisi saat ini (temuan dari kode)

| Temuan | Dampak |
| --- | --- |
| `englearn-theme.css` mengubah warna dengan menimpa kelas Tailwind memakai `!important` (mis. `.app-main .bg-blue-600` menjadi gradasi ungu-koral) | Sulit dirawat; view tetap menulis `blue-600` padahal tampilannya ungu |
| Gradasi ungu ke koral di tombol, paginasi, brand mark, dan banner dashboard, plus lingkaran dekoratif di banner (`:after`) | Tampak generik dan ramai |
| Radius tidak seragam: `rounded-xl` (198 kali), `rounded-2xl` (69 kali), override 11px, 12px, 19px | Bentuk tidak konsisten |
| CSS memanggil font `Inter`, tetapi tidak ada tag yang memuatnya | Pengguna melihat font sistem yang berbeda-beda |
| Font Awesome 6.5.1 di `layouts/app`, 6.0.0 di `login.blade.php` | Ikon bisa berbeda antar halaman |
| `login.blade.php` memakai navy `#1c293d` dan `blue-600`, tidak mengikuti tema | Halaman pertama tidak mirip aplikasinya |
| `welcome.blade.php` masih halaman bawaan Laravel | Belum ada halaman depan yang sesungguhnya |

## 3. Token

Nama variabel `--el-*` lama dipertahankan agar kode yang ada tetap jalan. Nilai diganti, token baru ditambahkan.

```css
:root{
  /* permukaan */
  --el-bg:#FAF7F4;            /* latar halaman */
  --el-card:#FFFFFF;          /* kartu, tabel, form */
  --el-subtle:#F4EFEA;        /* header tabel, baris hover */
  --el-line:#E7DFD8;          /* garis pemisah */
  --el-border-input:#857C8B;  /* tepi input, kontras 4.0:1 */

  /* teks */
  --el-ink:#1D1A22;           /* teks utama */
  --el-muted:#5E5663;         /* teks sekunder, tetap terbaca */
  --el-faint:#8A818F;         /* hanya placeholder dan disabled */

  /* aksen merek (nama lama dipertahankan) */
  --el-purple:#6F2CAF;        /* tombol utama, tautan, status aktif */
  --el-purple-dark:#59228F;   /* hover dan pressed */
  --el-purple-tint:#F1E9F8;   /* latar badge dan pilihan terpilih */

  /* semantik */
  --el-success:#276A45;  --el-success-tint:#E8F4EC;
  --el-warning:#8F4A19;  --el-warning-tint:#FBEFE3;
  --el-danger:#B3363F;   --el-danger-tint:#FBEAEA;
  --el-coral:#B4532F;    /* hanya teks tenggat mendesak */

  /* sidebar */
  --el-side:#201B27;  --el-side-text:#F4EFEA;  --el-side-muted:#B9AEC2;

  /* bentuk dan bayangan */
  --el-radius-sm:6px;   /* tombol, input, badge */
  --el-radius:8px;      /* kartu, tabel, alert */
  --el-shadow:0 1px 2px rgba(29,26,34,.06);
}
```

Kontras teks yang sudah dihitung: ink di atas bg 16,1:1; muted di atas bg 6,6:1; teks putih di atas ungu 7,9:1; ungu di atas tint 6,7:1; success, warning, danger di atas tint masing-masing 5,8:1, 5,9:1, 5,1:1; teks sidebar 14,7:1 dan 7,9:1.

## 4. Tipografi

Tambahkan satu tag di `layouts/app.blade.php` dan halaman publik:
`https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,600&display=swap`

| Peran | Font | Ukuran | Aturan |
| --- | --- | --- | --- |
| Judul halaman | Source Serif 4, 600 | 28px (mobile 24px) | `line-height:1.15`, satu per halaman |
| Judul kartu dan bagian | Instrument Sans, 600 | 16–18px | tanpa huruf kapital |
| Isi dan UI | Instrument Sans, 400/500 | 14px (input di mobile 16px) | `line-height:1.5` |
| Label kecil | Instrument Sans, 500 | 12–13px | boleh `--el-muted`, jangan di bawah 12px |
| Angka skor dan timer | Source Serif 4, 600 | 32–72px | `font-variant-numeric:tabular-nums` |

Panjang baris teks maksimal 68 karakter. Header tabel boleh huruf kapital kecil, tidak lebih.

## 5. Layout dan jarak

- Grid 4px. Jarak umum: 8, 12, 16, 24, 32, 48.
- Shell aplikasi: sidebar 248px tetap di kiri, konten maksimal 1120px, padding sisi 32px (mobile 16px).
- Topbar 64px, garis bawah `--el-line`, berisi judul halaman di kiri dan chip pengguna di kanan.
- Kartu: latar putih, border 1px `--el-line`, radius 8px, padding 20–24px, `--el-shadow`. Kartu tidak bersarang lebih dari satu tingkat.
- Satu halaman, satu hierarki: judul, lalu aksi utama di kanan atas, lalu isi.

## 6. Komponen

| Komponen | Kelas | Spesifikasi |
| --- | --- | --- |
| Tombol utama | `.btn .btn-primary` | latar `--el-purple`, teks putih, tinggi 40px, radius 6px, hover `--el-purple-dark`, tanpa gradasi |
| Tombol sekunder | `.btn .btn-secondary` | latar putih, border `--el-border-input`, teks `--el-ink` |
| Tombol bahaya | `.btn .btn-danger` | hanya untuk hapus; teks dan border `--el-danger`, latar putih |
| Tautan | `.link` | `--el-purple`, garis bawah saat hover dan fokus |
| Input | `.field` | tinggi 40px, border `--el-border-input`, radius 6px, label selalu terlihat di atas, pesan galat di bawah dengan ikon |
| Badge status | `.badge .badge-{accent,success,warning,danger,neutral}` | radius 6px, teks 12px/500, latar tint, **selalu ada kata** (Dikumpulkan, Dinilai, Terlambat) |
| Alert | `.alert .alert-{success,danger,warning}` | border kiri 3px, ikon, teks 14px |
| Tabel | `.table` (dan DataTables) | header `--el-subtle`, baris dipisah garis, tinggi baris 48px, angka rata kanan, tanpa zebra |
| Ringkasan angka | `.summary` | kartu datar berisi label kecil dan angka serif besar; dua sampai empat sejajar |
| Keadaan kosong | `.empty` | satu kalimat konkret dan satu tombol aksi, tanpa ilustrasi |
| Sidebar | `.app-sidebar` | latar `--el-side`, ikon Font Awesome solid 16px, menu aktif berlatar `--el-purple` dengan teks putih |
| Paginasi DataTables | `.dt-paging-button.current` | solid `--el-purple`, tanpa gradasi |

Keadaan wajib untuk semua kontrol: hover, fokus (outline 2px `--el-purple`, offset 2px), disabled (`--el-faint`, kursor `not-allowed`), dan loading (teks "Menyimpan…", tombol dinonaktifkan).

## 7. Halaman kunci

**Login dan auth** (`login.blade.php`, `auth/*`): dua kolom di layar lebar. Kiri `--el-side` dengan wordmark EngLearn dan satu kalimat nilai guna, kanan formulir di atas `--el-bg`. Di mobile hanya formulir. Tidak ada ilustrasi dekoratif.

**Landing** (`welcome.blade.php`): ganti total. Urutan: topbar (logo, Masuk), hero dengan judul serif besar rata kiri, satu kalimat penjelasan, tombol Masuk dan Daftar; daftar tiga keterampilan (Listening, Writing, Speaking) sebagai baris teks dengan keterangan nyata; tiga langkah penggunaan; footer polos. Gunakan data nyata aplikasi (level Easy, Medium, Hard; timer dalam menit), bukan angka karangan.

**Dashboard siswa dan guru**: judul serif, ringkasan angka (`.summary`) untuk hal yang perlu dikerjakan sekarang, lalu daftar tugas dan kuis terdekat berurutan menurut tenggat. Banner gradasi dan lingkaran dekoratif dihapus; sapaan cukup "Halo, {nama}".

**Daftar dan tabel** (materi, tugas, kuis, nilai): judul halaman, aksi utama di kanan atas, pencarian, tabel. Kolom status memakai badge.

**Pengerjaan kuis** (`siswa/quizzes/attempt`): timer serif besar di pojok kanan atas dan tetap terlihat saat scroll; satu pertanyaan per blok dengan nomor; opsi A–D sebagai baris selebar kolom dengan radio asli (`<input type="radio">`), baris terpilih berlatar `--el-purple-tint` dan border `--el-purple`; navigasi nomor soal sebagai kotak 40px (terjawab solid, belum kosong). Timer berubah teks menjadi "Sisa 5 menit" pada 5 menit terakhir dan memakai `--el-danger` pada 1 menit terakhir; umumkan hanya pada ambang itu lewat `aria-live="polite"`, bukan setiap detik. **Form, timer, dan logika kirim yang ada tidak diubah.**

**Hasil kuis dan rekap nilai**: skor sebagai angka serif besar dengan keterangan "dari 100" dan jumlah benar; di bawahnya daftar soal dengan jawaban siswa dan kunci. Rekap guru berupa tabel DataTables dengan tombol Unduh Excel di kanan atas.

## 8. Gerak

Transisi hanya pada warna, border, dan bayangan, 120–160ms, `ease-out`. Pergeseran posisi maksimal 2px. Tidak ada animasi masuk halaman, tidak ada efek paralaks, dan tidak ada animasi yang berjalan terus. Perkecualian: indikator loading dan toast sukses (fade 200ms). Semua dimatikan di bawah `prefers-reduced-motion: reduce`. Tidak perlu pustaka animasi.

## 9. Aksesibilitas

- Kontras teks minimal 4,5:1, tepi input minimal 3:1.
- Target sentuh minimal 40×40px.
- Semua ikon yang membawa arti punya teks atau `aria-label`; ikon dekoratif `aria-hidden="true"`.
- Fokus keyboard selalu terlihat. Urutan tab mengikuti urutan baca.
- Input memakai `<label for>`; galat dihubungkan dengan `aria-describedby`.
- Lebar 375px harus bisa dipakai penuh; tabel lebar digulir di dalam wadahnya sendiri.

## 10. Tulisan antarmuka

Bahasa Indonesia yang ringkas dan konkret. Tombol memakai kata kerja: "Kumpulkan tugas", "Mulai kuis", "Simpan nilai". Tanpa tanda seru, tanpa "Selamat datang kembali!", tanpa teks isian. Galat menjelaskan apa yang salah dan cara memperbaikinya ("Tugas melewati tenggat 12 Mei, 23.59"). Istilah tetap sama di seluruh aplikasi: kuis, tugas, materi, nilai.

## 11. Yang dilarang

- Gradasi apa pun (latar, tombol, teks), bayangan berwarna, efek glow.
- Lingkaran, blob, atau bentuk dekoratif di latar; ilustrasi stok.
- Radius lebih dari 8px, kecuali avatar dan pil status (999px).
- Emoji sebagai ikon; lebih dari satu keluarga ikon.
- Grid tiga kartu berikon dengan teks generik; kartu di dalam kartu.
- Lebih dari satu warna aksen; warna sebagai satu-satunya penanda status.
- `!important` pada kode baru.

## 12. Peta migrasi kelas

Ganti kelas Tailwind mentah di view dengan kelas semantik, per folder, lalu hapus aturan timpa di `englearn-theme.css`.

| Sekarang | Menjadi |
| --- | --- |
| `bg-blue-600 text-white …` pada tombol dan tautan tombol | `.btn .btn-primary` |
| `text-blue-600` pada tautan | `.link` |
| `bg-white rounded-xl` atau `rounded-2xl` dengan `border-slate-100`/`200` dan `shadow-sm` | `.card` |
| `bg-blue-50` atau `100` dengan `text-blue-600`/`700` | `.badge .badge-accent` |
| `bg-emerald-50 text-emerald-600` atau `700` | `.badge .badge-success` |
| `bg-amber-50` atau `100` dengan `text-amber-600`/`700` | `.badge .badge-warning` |
| `bg-red-50 text-red-700` | `.badge .badge-danger` atau `.alert .alert-danger` |
| `text-slate-900` atau `800` | warna `--el-ink` (kelas `.t-1`) |
| `text-slate-400` sampai `700` | warna `--el-muted` (kelas `.t-2`) |
| `input`, `select`, `textarea` dengan border `slate` | `.field` |
| banner `bg-blue-600 rounded-2xl` di dashboard | `.summary` datar tanpa gradasi |

## 13. Peta file dan urutan kerja

1. `public/css/englearn-theme.css`: tulis ulang dengan token di atas dan kelas semantik; simpan aturan timpa lama sementara.
2. `resources/views/layouts/app.blade.php`: muat font, samakan Font Awesome ke 6.5.1.
3. `resources/views/components/sidebar.blade.php`.
4. `resources/views/login.blade.php`, `auth/*.blade.php`.
5. `resources/views/welcome.blade.php`.
6. `siswa/dashboard`, `guru/dashboard`.
7. Folder `siswa/` dan `guru/` per fitur: materials, assignments, quizzes, grades, schedules, agendas, announcements, submissions, writing, speaking, progress.
8. `siswa/quizzes/attempt.blade.php` dan `result.blade.php`.
9. Hapus aturan `!important` di `englearn-theme.css` yang sudah tidak terpakai.

Jangan mengubah route, controller, model, migration, atau logika CBT.

## 14. Checklist selesai

- [ ] Tidak ada gradasi, lingkaran dekoratif, atau bayangan berwarna yang tersisa (`grep -rn "gradient" resources public/css`).
- [ ] Hanya satu versi Font Awesome, dan font Instrument Sans serta Source Serif 4 termuat.
- [ ] Tidak ada kelas `bg-blue-*` atau `text-blue-*` di view.
- [ ] Setiap badge status berisi teks.
- [ ] Halaman kuis: timer terlihat saat scroll, opsi memakai radio asli, form tidak berubah.
- [ ] Diuji pada 375px, 768px, dan 1280px; semua kontrol bisa dipakai dengan keyboard.
- [ ] `php artisan test` tetap hijau.
