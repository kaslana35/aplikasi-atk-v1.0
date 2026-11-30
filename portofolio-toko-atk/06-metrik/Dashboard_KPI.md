# Dashboard KPI - Toko ATK

Periode: 29 November 2026 &middot; Sumber: `03-evidence/EV-LOG-01_hasil_verifikasi.txt`, defect log, laporan akhir.

Status: **Hijau** = target tercapai, **Kuning** = belum terukur/sebagian, **Merah** = di bawah target.

| No | Indikator | Target SMART | Nilai v1 | Nilai v2 | Status | Bukti |
|---:|---|---|---|---|---|---|
| 1 | Pass rate | &ge; 95% pada 29-11-2026 | 0% (0/12) | 100% (12/12) | Hijau | EV-07 |
| 2 | DRE (defect removal effectiveness) | &ge; 90% sebelum go-live | &mdash; | 100% (8/(8+0)) | Hijau | Defect_Log.md |
| 3 | Defect density | &le; 5 defek/KLOC | 3,80/KLOC | 0,00/KLOC terbuka | Hijau | EV-07 V-07 |
| 4 | Requirement coverage | &ge; 95% dari 8 requirement | &mdash; | 100% (8/8) | Hijau | Test_Plan.md, Test_Case |
| 5 | Waktu respons rata-rata | < 2 detik dari 20 request | Belum diukur | 0,0126 detik | Hijau | EV-07 V-13 |
| 6 | Waktu respons p95 | < 3 detik dari 20 request | Belum diukur | 0,0248 detik | Hijau | EV-07 V-13 |
| 7 | Availability | &ge; 99% per hari operasional | Belum diukur | 100% (20/20 sesi uji, bukan 24 jam) | Kuning | EV-07 V-13 |
| 8 | Go-live checklist readiness | &ge; 80% sebelum rollout penuh | &mdash; | 82% (9/11) | Hijau | Laporan &sect;3 |

## Catatan perhitungan
- Pass rate = lulus &divide; dieksekusi &times; 100% = 12 &divide; 12 &times; 100% = 100%.
- DRE = E &divide; (E + D) = 8 &divide; (8 + 0) = 100%; D = 0 defek baru teramati sampai 29-11-2026, perlu diperbarui setelah pilot.
- Defect density = 8 &divide; 2,106 KLOC = 3,80/KLOC (baseline v1). Total 2.106 baris PHP dihitung dari seluruh `*.php` di direktori `toko/`.
- Requirement coverage = 8 requirement &divide; 8 &times; 100% = 100%. Daftar requirement: (1) login; (2) cari &amp; tambah keranjang; (3) update jumlah/stok; (4) bayar &amp; nota; (5) struk cetak; (6) reset keranjang; (7) laporan penjualan; (8) ganti foto.
- Indikator 5&ndash;6 sudah diukur (20 request). Indikator 7 baru mencakup sesi uji singkat, bukan availability 24 jam, sehingga tetap Kuning.
- Indikator 8 hijau (9/11 = 82%), tetapi keputusan tetap **Conditional Go** karena availability 24 jam (R-03) belum lengkap; R-02 sudah selesai (12 test otomatis + requirement coverage 100%).

## Tindakan terkait KPI
| Indikator | Rekomendasi |
|---|---|
| 5&ndash;6 | Selesai (EV-07 V-13) |
| 7 | R-03 lanjutan: probe availability 24 jam |
| 8 | Selesai: R-06/R-07/R-08/R-09/R-10; tertunda: pelatihan & rekonsiliasi |
