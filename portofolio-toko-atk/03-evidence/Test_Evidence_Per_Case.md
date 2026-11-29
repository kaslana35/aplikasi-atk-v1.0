# Lembar Test Evidence per Test Case

Tanggal eksekusi: 29 November 2026 &middot; Pelaksana: Integration/System Tester &middot;
Sumber ringkas: `EV-LOG-01_hasil_verifikasi.txt`.

| ID | Pelaksana | Ringkasan eksekusi | Output kunci | Lokasi bukti | Status |
|---|---|---|---|---|---|
| INT-01 | System Tester | Query JOIN member/login dengan `md5($pass)` di PHP | `pass=admin rows=1`, `pass=salah rows=0` | EV-LOG-01 V-02 | Lulus v2 |
| INT-02 | System Tester | Tambah BR001 ke keranjang | Baris `penjualan` bertambah, tanpa `var_dump` | EV-LOG-01; commit `93e3902` | Lulus v2 |
| INT-03 | System Tester | Update jumlah 15 dan 16 pada BR001 (stok 15) | 15 diterima, 16 ditolak | Commit `93e3902` (`>=`) | Lulus v2 |
| INT-04 | System Tester | Simulasi checkout dengan transaksi, di-rollback | `cart=1 total=4000 bayar=4000`, `nota=TAA2026-11-290001`, `nota_total_setelah_trigger=4000`, `rollback=ok` | EV-LOG-01 V-03; `bukti perbaikan.pdf`, `bukti kedua.pdf`, `bukti 3.pdf` | Lulus v2 |
| INT-05 | System Tester | Render laporan default dan `?cari=ok` bln=08 thn=2024 | `fatal=tidak`, 6 baris detail query terbaca | EV-LOG-01 V-05 | Lulus v2 |
| SYS-01 | Test Lead | Belum dijalankan (alat beban tidak tersedia) | `belum diukur` | &mdash; | Tertunda |
| SYS-02 | System Tester | Review kode: binding SQL, `basename`, `htmlspecialchars` | 0 temuan pada review terbatas | EV-LOG-01; commit `93e3902`, `928a2d1` | Lulus v2* |
| SYS-03 | System Tester | POST `?gambar=user` tanpa `$_FILES` | Alert "Ganti foto gagal...", redirect `?error=foto`, `fatal=tidak`, foto lama utuh | EV-LOG-01 V-06; screenshot 221057/221105 | Lulus v2 |
| SYS-04 | System Tester | `php -l` + render halaman PHP 8 | `No syntax errors detected`, `render=ok` | EV-LOG-01 V-01 | Lulus v2 |
| SYS-05 | System Tester | Simulasi `DELETE FROM penjualan` dalam transaksi | `reset_execute=true`, `sisa_keranjang=0`, `nota_tetap=3`, `rollback=ok` | EV-LOG-01 V-04 | Lulus v2 |
| UAT-01 | System Tester | Login browser `admin/admin` | Dashboard tampil | EV-01; screenshot 212921 | Lulus v2 |
| UAT-02 | System Tester | 3 transaksi browser: 4000/4000, 5000/4000, 5000/3500 | Kembali 0 / 1000 / 1500; struk tercetak | E-01 (`bukti perbaikan.pdf`), E-02 (`bukti kedua.pdf`), E-03 (`bukti 3.pdf`) | Lulus v2 |
| UAT-03 | System Tester | Klik Ganti Foto tanpa file di browser | Alert muncul, halaman user kembali | EV-03; screenshot 221057/221105 | Lulus v2 |

\* Lulus pada ruang lingkup review kode dan uji terbatas; bukan hasil pentest penuh.

## Keterangan ID bukti
- EV-01, EV-02, EV-03 = commit `dfc0f51`, `93e3902`, `928a2d1`.
- EV-04, EV-05, EV-06 = tiga berkas struk PDF di direktori `toko/`.
- EV-07 = `03-evidence/EV-LOG-01_hasil_verifikasi.txt`.
- E-01, E-02, E-03 = screenshot di direktori `toko/` (lihat evidence index laporan &sect;7.1).

## Pengulangan bukti
Semua perintah pada EV-LOG-01 dapat diulang. Untuk V-03/V-04/V-06 gunakan transaksi/rollback
atau session uji agar data produksi tidak berubah.
