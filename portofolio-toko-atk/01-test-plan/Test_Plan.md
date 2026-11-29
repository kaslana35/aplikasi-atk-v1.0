# Test Plan - Toko ATK (v1 &rarr; v2)

## 1. Tujuan
Menilai kualitas dan kesiapan go-live aplikasi melalui pengujian integration, system, dan
acceptance, mengukur kualitas dengan ISO/IEC 25010, serta membuktikan perbaikan v1 &rarr; v2.

## 2. Objek dan versi
| Item | Nilai |
|---|---|
| Aplikasi | Toko ATK (PHP 8, MySQL 26.10) |
| v1 (baseline) | commit `8dfcfb8` |
| v2 (perbaikan) | commit `928a2d1` |
| Lingkungan | localhost:8080, database `toko` |
| Tanggal eksekusi | 29 November 2026 |

## 3. Ruang lingkup
**Included:** autentikasi, keranjang, update jumlah/stok, pembayaran + trigger nota/detail,
struk cetak, reset keranjang, laporan per periode, profil/ganti foto.

**Excluded:** pengujian beban/kinerja, pentest penuh, uji restore backup (dicatat sebagai
keterbatasan dan masuk rekomendasi R-03/R-06).

## 4. Level pengujian
| Level | Fokus | Jumlah test case |
|---|---|---:|
| Integration (INT) | Aliran data antar tabel: login, penjualan, nota, detail_nota | 5 |
| System (SYS) | Keamanan, usability, kompatibilitas PHP 8, integritas data, kinerja | 5 (4 dieksekusi, 1 tertunda) |
| Acceptance (UAT) | 3 kriteria format Diberikan&ndash;Ketika&ndash;Maka | 3 |

## 5. Teknik dan alat
- Verifikasi berbasis CLI: PHP CLI untuk simulasi query/render, klien `mysql.exe` untuk cek skema/data.
- Verifikasi browser: screenshot dan cetak struk ke PDF sebagai bukti eksekusi.
- Pemeriksaan sintaks: `php -l`.
- Analisis kualitas: ISO/IEC 25010, Pareto, 5 Whys.
- Rumus: Pass rate = lulus &divide; dieksekusi &times; 100%; DRE = E &divide; (E+D);
  Defect density = defect &divide; KLOC.

## 6. Peran
| Peran | Tanggung jawab |
|---|---|
| Test Lead | Menetapkan kriteria go/no-go dan memimpin review |
| Integration/System Tester | Menulis & menjalankan test case INT/SYS, mencatat bukti |
| Quality Analyst | Menghitung KPI, analisis Pareto/5 Whys, perbandingan v1&ndash;v2 |
| Implementation/Documentation Lead | Melaksanakan perbaikan, commit, rollback, dokumentasi |

## 7. Kriteria masuk dan keluar
**Entry criteria:** aplikasi dapat dijalankan, database `toko` tersedia, kredensial uji `admin/admin`.

**Exit criteria:**
- 0 error fatal pada alur utama.
- Pass rate &ge; 95% untuk test case yang dieksekusi.
- 0 defek kritis terbuka.
- Rantai bukti requirement &rarr; test &rarr; run &rarr; defect &rarr; commit &rarr; retest lengkap.

## 8. Prioritas berbasis risiko
| Risiko | Prioritas | Test case terkait |
|---|---|---|
| Transaksi keuangan (total, nota, stok) | Tinggi | INT-03, INT-04, SYS-05, UAT-02 |
| Autentikasi & otorisasi | Tinggi | INT-01, UAT-01 |
| Keamanan input (SQLi, XSS, path traversal, LFI) | Tinggi | SYS-02, R-08 |
| Ketersediaan laporan manajemen | Sedang | INT-05 |
| Pengalaman pengguna (error handling) | Sedang | SYS-03, UAT-03 |
| Kinerja & availability | Sedang | SYS-01 (tertunda) |

## 9. Jadwal dan artefak
| Pertemuan | Artefak |
|---|---|
| 9 | Test plan, test case, evidence INT/SYS/UAT, defect log v1 |
| 10 | Quality checklist ISO 25010 |
| 11 | Implementation Readiness Report (di laporan akhir &sect;3) |
| 12 | Dashboard KPI (`06-metrik/Dashboard_KPI.md`) |
| 13 | Hasil regression & perbandingan v1&ndash;v2 (laporan &sect;2, &sect;4) |
| 14 | Laporan akhir terintegrasi |
| 15 | Presentasi, demo, peer assessment, refleksi |
