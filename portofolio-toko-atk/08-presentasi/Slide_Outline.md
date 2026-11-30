# Outline Slide Presentasi - Toko ATK

Total: **15 menit presentasi + 5 menit tanya jawab**. Struktur mengikuti bagian 6 tugas.
Setiap slide mencantumkan ID bukti yang bisa dirujuk saat Q&A.

## Pemetaan waktu (sesuai tugas)

| Bagian | Durasi | Slide |
|---|---:|---|
| Pembuka | 1 menit | 1&ndash;2 |
| Metode dan rencana uji | 2 menit | 3&ndash;6 |
| Hasil pengujian | 3 menit | 7&ndash;11 |
| Keputusan go/no-go dan implementasi | 3 menit | 12&ndash;14 |
| Demo | 4 menit | 15&ndash;17 |
| Penutup | 2 menit | 18&ndash;19 |
| Tanya jawab | 5 menit | &mdash; |

---

### Slide 1 — Judul (0:00&ndash;0:30)
- Judul: *Dari Pengujian sampai Keputusan Go-Live: Evaluasi Aplikasi Toko ATK*
- MK35 Testing dan Implementasi Sistem &middot; Semester V &middot; 29 November 2026
- Kelompok & anggota: `[Nama]`, `[Nama]`, `[Nama]`, `[Nama]`
- Dosen pengampu: Fatima Felawati, M.Kom
- Repositori: https://github.com/kaslana35/aplikasi-atk-v1.0
- **Catatan pembicara:** sapa, sebut peran masing-masing, sebut link repo jika dosen menanyakan keterlacakan commit.

### Slide 2 — Masalah & tujuan (0:30&ndash;1:00)
- Klien meminta rekomendasi tertulis: *"Apakah versi ini siap diluncurkan, dan apa yang harus diperbaiki?"*
- Tujuan: uji 3 level &rarr; ukur ISO/IEC 25010 &rarr; putuskan Go/Conditional Go/No-Go &rarr; buktikan perbaikan.
- **Bukti:** tugas &sect;1.

### Slide 3 — Objek & versi (1:00&ndash;1:30)
- Aplikasi kasir Toko ATK: PHP 8 + MySQL 26.10, 6 modul terhubung.
- Alur utama: login &rarr; cari barang &rarr; keranjang &rarr; bayar &rarr; struk &rarr; laporan.
- v1 = `8dfcfb8`, v2 = `928a2d1`, hardening R-08/R-11/R-12.
- **Bukti:** EV-01, EV-02, EV-03.

### Slide 4 — Metode uji & peran (1:30&ndash;2:00)
- Integration, System, Acceptance; verifikasi CLI + browser; alat: PHP CLI, `mysql.exe`, struk PDF, screenshot.
- Peran: Test Lead, Integration/System Tester, Quality Analyst, Implementation/Documentation Lead.
- **Bukti:** `01-test-plan/Test_Plan.md` (EV-08).

### Slide 5 — Rencana & kriteria go/no-go (2:00&ndash;2:30)
- 13 test case: 5 INT + 5 SYS + 3 UAT (1 SYS kinerja tertunda).
- Exit criteria: 0 fatal, pass rate &ge;95%, 0 defek kritis, rantai bukti utuh.
- **Bukti:** EV-09, laporan &sect;2.

### Slide 6 — Prioritas risiko (2:30&ndash;3:00)
- Tinggi: transaksi uang, autentikasi, keamanan input (SQLi/XSS/LFI/CSRF).
- Sedang: laporan, usability, kinerja.
- Suite regression dipilih 10 test case berbasis risiko.
- **Bukti:** laporan &sect;2 "Strategi pemilihan suite regression".

### Slide 7 — Hasil per level (3:00&ndash;4:00)
- INT 5/5 lulus; SYS 4/4 dieksekusi lulus (1 tertunda); UAT 3/3 lulus.
- **Pass rate = 12/12 = 100%**.
- **Bukti:** EV-07 V-01&ndash;V-07, `03-evidence/Test_Evidence_Per_Case.md` (EV-10).

### Slide 8 — Defek & perbaikan (4:00&ndash;5:00)
- 8 defek ditemukan &rarr; 8 fixed, 0 terbuka. DRE = 8/(8+0) = 100%.
- Kritis: login `md5()`, laporan `nota.id_barang`. Tinggi: total klien, FK reset, stok ganda.
- **Bukti:** `04-defect-log/Defect_Log.md` (EV-11).

### Slide 9 — Analisis akar (5:00&ndash;6:00)
- Pareto: skema/relasi 37,5%, keamanan input 25%, error/usability 25%, kompatibilitas runtime 12,5%.
- 5 Whys: asumsi `nota.id_barang` &rarr; tidak ada test integration &rarr; skema tidak dipetakan ke test case &rarr; tidak ada checklist kompatibilitas.
- **Bukti:** laporan &sect;4.

### Slide 10 — Kualitas ISO/IEC 25010 (6:00&ndash;7:00)
- 5 karakteristik produk + 1 quality in use; indikator dengan target SMART.
- Hijau: functional correctness, security (review), compatibility, task completion.
- Kuning: reliability, performance, maintainability. Merah: checklist readiness.
- **Bukti:** laporan &sect;4.1, `06-metrik/Dashboard_KPI.md` (EV-12).

### Slide 11 — Bukti peningkatan v1 &rarr; v2 (7:00&ndash;8:00)
- Pass rate 0% &rarr; 100%; defek terbuka 8 &rarr; 0; defect density 3,80 &rarr; 0,00/KLOC.
- Alur utama bebas fatal; rantai bukti: requirement &rarr; test &rarr; run &rarr; defect &rarr; commit &rarr; retest.
- **Bukti:** EV-04, EV-05, EV-06; laporan &sect;7.2.

### Slide 12 — Keputusan go/no-go (8:00&ndash;9:00)
- **CONDITIONAL GO**.
- Lulus: 0 fatal, pass rate 100%, 0 defek kritis, keamanan dasar.
- Tertunda: p95, uji restore/rollback &mdash; non-blocking untuk pilot, wajib sebelum rollout penuh.
- **Bukti:** laporan &sect;1.

### Slide 13 — Strategi implementasi (9:00&ndash;10:00)
- Phased/pilot: 1 kasir internal satu hari &rarr; monitoring log & rekonsiliasi nota &rarr; rollout penuh.
- Konversi data: tanpa perubahan skema; hash MD5 tetap agar data lama kompatibel.
- Backup DB sebelum deploy; checklist 6/11 (55%).
- **Bukti:** laporan &sect;3, EV-07 V-10 (error logging aktif).

### Slide 14 — Rollback & risiko residual (10:00&ndash;11:00)
- Rollback: maintenance mode &rarr; restore dump &rarr; `git revert` &rarr; restart &rarr; ulang UAT-01/UAT-02 (&lt;30 menit).
- Residual: MD5, konkurensi nota/stok, beban, MIME upload, CSRF.
- **Bukti:** laporan &sect;3.

### Slide 15 — Rekomendasi prioritas (11:00&ndash;12:00)
- P1: R-08 (done), R-06, R-07, R-01, R-09, R-10, R-05, R-02.
- P2: R-03, R-04, R-11 (done), R-12 (done).
- Semua punya dampak, usaha, pemilik, dan target terukur.
- **Bukti:** laporan &sect;5.

### Slide 16 — Demo: alur normal (12:00&ndash;13:00)
- Login `admin/admin` &rarr; cari `Pulpen Hitam` &rarr; tambah keranjang &rarr; bayar Rp.5.000 &rarr; struk &rarr; cek laporan.
- **Lihat `Skrip_Demo.md` skenario 1.** Bukti: E-01&ndash;E-03, EV-07 V-03.

### Slide 17 — Demo: negatif & pemulihan (13:00&ndash;14:00)
- Negatif: klik **Ganti Foto** tanpa file &rarr; alert, kembali ke profil.
- Pemulihan: bayar kurang &rarr; alert "Uang Kurang" &rarr; bayar cukup &rarr; sukses; reset keranjang &rarr; bersih tanpa error FK.
- **Lihat `Skrip_Demo.md` skenario 2 &amp; 3.** Bukti: EV-07 V-04/V-06.

### Slide 18 — Refleksi tim (14:00&ndash;14:30)
- Start: checklist kompatibilitas &amp; pemetaan skema ke test case.
- Stop: hashing di SQL, `$_FILES['type']`, `var_dump`, transaksi tanpa rollback.
- Continue: verifikasi CLI ringan, transaksi DB, bukti bernomor.
- **Bukti:** `07-refleksi/Refleksi_Tim.md` (EV-13).

### Slide 19 — Penutup & Q&A (14:30&ndash;15:00, lalu 5 menit Q&A)
- Rekomendasi R-01&ndash;R-12 sudah selesai; sisa administratif: peer review, slide/video, nama anggota.
- Keputusan tetap **Conditional Go** dengan syarat pilot + monitoring.
- **Pernyataan AI:** laporan dan slide disusun dengan bantuan OpenCode; angka berasal dari bukti eksekusi nyata.
- Siap menjawab dengan merujuk **ID bukti** atau halaman laporan.

## Tips penyampaian
- Jangan hafal angka tanpa bukti: sebut ID bukti tiap kali menyebut angka.
- Jika ditanya kinerja/availability: sebut rata-rata 0,0126 dtk, p95 0,0248 dtk, availability 100% pada 60 probe/10 menit (EV-07 V-13/V-23).
- Jika ditanya kenapa Conditional Go bukan Go: sebut checklist 9/11 (item 8 sebagian, item 9 belum) dan sisa administratif presentasi.
