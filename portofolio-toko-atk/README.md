# Portofolio Testing - Aplikasi Toko ATK

## Deskripsi aplikasi
Aplikasi web kasir toko alat tulis (PHP 8 + MySQL 26.10) dengan alur utama:
login &rarr; cari barang &rarr; keranjang &rarr; pembayaran &rarr; nota/struk &rarr; laporan penjualan.
Enam modul yang saling terhubung: autentikasi, keranjang, pembayaran/cetak struk, reset keranjang, laporan, profil/ganti foto.

- Baseline v1: commit `8dfcfb8`
- Versi perbaikan v2: commit `928a2d1`
- Periode pengujian: 29 November 2026

## Anggota dan peran
| Peran | Nama | Tugas utama |
|---|---|---|
| Test Lead | [Nama] | Rencana uji, kriteria go/no-go, fasilitasi review |
| Integration/System Tester | [Nama] | Test case INT/SYS, eksekusi CLI, bukti per case |
| Quality Analyst (metrik) | [Nama] | KPI, Pareto, 5 Whys, analisis v1&ndash;v2 |
| Implementation/Documentation Lead | [Nama] | Perbaikan, commit, rollback, laporan akhir |

> Catatan: nama diisi sesuai pembagian tugas kelompok. Peran dipakai sebagai pemilik rekomendasi di laporan.

## Struktur folder
```
portofolio-toko-atk/
├─ 01-test-plan/        Test_Plan.md
├─ 02-test-case/        Test_Case_INT_SYS_UAT.md
├─ 03-evidence/         EV-LOG-01_hasil_verifikasi.txt,
│                       Test_Evidence_Per_Case.md,
│                       Peer_Review_Antar_Kelompok.md
├─ 04-defect-log/       Defect_Log.md
├─ 05-laporan/          Laporan_Akhir.html, Laporan_Akhir.pdf
├─ 06-metrik/           Dashboard_KPI.md
├─ 07-refleksi/         Refleksi_Tim.md
├─ 08-presentasi/       Slide_Outline.md, Skrip_Demo.md
└─ README.md
```

## Cara menelusuri bukti
Contoh rantai keterlacakan:

```
UAT-01 → INT-01 → 03-evidence/Test_Evidence_Per_Case.md
       → 04-defect-log/Defect_Log.md (D-01)
       → commit dfc0f51 → retest EV-LOG-01 (V-02)
```

Setiap angka di laporan memiliki ID bukti (EV-01…EV-07, E-01…E-03) yang lokasinya
tercantum di Bagian 7.1 laporan akhir.

## Riwayat commit perbaikan
- `dfc0f51` &mdash; perbaikan login (hash MD5 dipindah ke PHP)
- `93e3902` &mdash; perbaikan transaksi, reset keranjang, dan struk
- `928a2d1` &mdash; perbaikan laporan penjualan dan ganti foto

## Status kelengkapan
- Test case, defect log, bukti eksekusi, KPI, dan laporan: **tersedia**
- Template peer review antar kelompok: **tersedia, belum diisi** (menunggu kelompok reviewer)
- Slide outline dan skrip demo: **tersedia** (`08-presentasi/`); video cadangan belum direkam

## Pernyataan penggunaan AI
Dokumen-dokumen di portofolio ini disusun dengan bantuan asisten AI (OpenCode).
Seluruh angka dan hasil berasal dari eksekusi nyata yang tercatat di `03-evidence/`;
tidak ada hasil pengujian yang direkayasa. Tim bertanggung jawab penuh atas keakuratannya.
