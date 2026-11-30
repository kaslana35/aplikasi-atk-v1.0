# Hasil Test Otomatis (R-02)

Tanggal: 2026-12-01 06:24:53
Runner: `06-metrik/run_tests.php`

| ID | Status | Nama | Detail |
|---|---|---|---|
| AUT-01 | LULUS | Koneksi PDO ke database uji |  |
| AUT-02 | LULUS | Kredensial dibaca dari environment | toko_test_otomatis |
| AUT-03 | LULUS | Hash MD5 lama masih diverifikasi |  |
| AUT-04 | LULUS | password_verify benar/salah |  |
| AUT-05 | LULUS | CSRF token valid diterima, invalid ditolak |  |
| AUT-06 | LULUS | Whitelist modul menolak traversal |  |
| AUT-07 | LULUS | File teks berekstensi .jpg ditolak | text/plain |
| AUT-08 | LULUS | Error dicatat ke log, tidak ditampilkan |  |
| AUT-09 | LULUS | Checkout sukses, total dari DB, stok berkurang | Belanjaan Berhasil Di Bayar ! |
| AUT-10 | LULUS | Stok kurang ditolak & transaksi di-rollback | Stok Pulpen Hitam tidak cukup (diminta 2, tersedia 0) |
| AUT-11 | LULUS | Struk diambil dari detail_nota |  |
| AUT-12 | LULUS | Query laporan penjualan valid |  |
| AUT-13 | LULUS | Whitelist menerima sub-modul & menolak traversal |  |
| AUT-14 | LULUS | Form cari laporan memiliki token CSRF |  |
| AUT-15 | LULUS | Stok diagregat per barang (2 baris @2) | Stok Pulpen Hitam tidak cukup (diminta 4, tersedia 3) |
| AUT-16 | LULUS | Laporan periode memakai total item, bukan nota.total | total=8000 |

Pass rate = **100% (16/16)**
