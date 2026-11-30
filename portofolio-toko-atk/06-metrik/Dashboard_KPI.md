# Dashboard KPI - Toko ATK

Periode: 29 November 2026, diperbarui 30 November 2026 · Sumber: `03-evidence/EV-LOG-01_hasil_verifikasi.txt`, defect log, laporan akhir.

Status: **Hijau** = target tercapai, **Kuning** = belum terukur/sebagian, **Merah** = di bawah target.

| No | Indikator | Target SMART | Nilai v1 | Nilai v2 | Status | Bukti |
|---:|---|---|---|---|---|---|
| 1 | Pass rate | &ge; 95% pada 29-11-2026 | 0% (0/12) | 100% (12/12 manual; 16/16 otomatis) | Hijau | EV-07 |
| 2 | DRE (defect removal effectiveness) | &ge; 90% sebelum go-live | &mdash; | 100% (13/(13+0)) | Hijau | Defect_Log.md |
| 3 | Defect density | &le; 5 defek/KLOC | 3,80/KLOC | 0,00/KLOC terbuka; kumulatif 6,17/KLOC | Kuning | Defect_Log.md |
| 4 | Requirement coverage | &ge; 95% dari 8 requirement | &mdash; | 100% (8/8) | Hijau | Test_Plan.md, Test_Case |
| 5 | Waktu respons rata-rata | < 2 detik dari 20 request | Belum diukur | 0,0126 detik | Hijau | EV-07 V-13 |
| 6 | Waktu respons p95 | < 3 detik dari 20 request | Belum diukur | 0,0248 detik | Hijau | EV-07 V-13 |
| 7 | Availability (10 menit observasi) | &ge; 99% selama 10 menit | Belum diukur | 100% (60/60 UP) | Hijau | EV-07 V-23 |
| 8 | Go-live checklist readiness | &ge; 80% sebelum rollout penuh | &mdash; | 82% (9/11) | Hijau | Laporan &sect;3 |

## Catatan perhitungan
- Pass rate manual = 12 &divide; 12 &times; 100% = 100%; test otomatis 16 &divide; 16 = 100% (EV-07 V-20/V-25/V-26).
- DRE = E &divide; (E + D) = 13 &divide; (13 + 0) = 100%; D = 0 defek terbuka.
- Defect density baseline v1 = 8 &divide; 2,106 KLOC = 3,80/KLOC (dipakai untuk perbandingan v1&ndash;v2).
- Defect density kumulatif = 13 &divide; 2,106 = 6,17/KLOC → melebihi target &le;5, status **Kuning**.
- Requirement coverage = 8 requirement &divide; 8 &times; 100% = 100%. Daftar requirement: (1) login; (2) cari &amp; tambah keranjang; (3) update jumlah/stok; (4) bayar &amp; nota; (5) struk cetak; (6) reset keranjang; (7) laporan penjualan; (8) ganti foto.
- Indikator 7 memakai jendela observasi 10 menit (60 probe), bukan 24 jam; sudah dinyatakan di laporan.
- Indikator 8 hijau (9/11 = 82%), tetapi keputusan tetap **Conditional Go** karena item 8 (rekonsiliasi nota harian) baru sebagian dan item 9 (pelatihan kasir) masih rencana.

## Tindakan terkait KPI
| Indikator | Rekomendasi |
|---|---|
| 1&ndash;2 | Selesai (EV-07, Defect_Log.md) |
| 3 | 5 defek regresi pasca-final (D-09&ndash;D-13) sudah diperbaiki; density kumulatif 6,17/KLOC perlu ditekan pada sprint berikutnya |
| 5&ndash;7 | Selesai (EV-07 V-13/V-23) |
| 8 | Selesai: R-01&ndash;R-12; tertunda: pelatihan &amp; rekonsiliasi nota harian |
