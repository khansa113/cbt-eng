# Catatan Perbaikan EngLearn CBT

## Perubahan
- Sidebar menggunakan satu tombol toggle yang sama untuk desktop dan mobile. Status buka/tutup, ikon, dan atribut aksesibilitas disinkronkan.
- Notifikasi login, registrasi, dan logout ditampilkan sementara, lalu hilang otomatis.
- Pilihan keterampilan tugas dan kuis sekarang mencakup Listening, Reading, Writing, dan Speaking.
- Fitur latihan Writing dan Speaking yang sebelumnya sudah memiliki controller serta halaman tetapi belum memiliki route, sekarang sudah dihubungkan dan ditambahkan ke sidebar siswa.
- Perekaman Speaking menangani kondisi browser atau izin mikrofon yang tidak tersedia, serta mengaktifkan kembali tombol setelah rekaman berhenti otomatis.
- Halaman Rekap Nilai memiliki filter kelas, jenis penilaian (Tugas/Kuis), keterampilan, tahun, dan semester. Filter yang sama ikut diterapkan saat ekspor Excel.
- Tampilan rekap nilai dirapikan dan menyediakan tombol reset filter.

## Pemeriksaan
- `php -l` untuk seluruh file PHP di `app`, `routes`, dan `database`: lulus.
- `php artisan route:list --except-vendor`: lulus, 97 route terdaftar.
- `php artisan test` dan `php artisan view:cache` belum dapat dijalankan pada lingkungan pemeriksaan ini karena ekstensi PHP DOM, mbstring, dan xmlwriter tidak tersedia. Aktifkan ekstensi tersebut pada PHP lokal sebelum menjalankan pengujian penuh.

## Setelah mengekstrak
1. Pastikan file `.env` lokal tetap digunakan dan sesuaikan koneksi database.
2. Jalankan `composer install` jika folder `vendor` belum ada.
3. Jalankan `php artisan migrate` untuk menerapkan migration baru, termasuk kolom keterampilan tugas dan remedial.
4. Jalankan `php artisan test` setelah ekstensi PHP yang dibutuhkan aktif.
