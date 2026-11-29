# Hasil Test Otomatis (R-02)

Tanggal: 2026-11-30 00:27:51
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
| AUT-10 | LULUS | Stok kurang ditolak & transaksi di-rollback | Stok Pulpen Hitam tidak cukup |
| AUT-11 | LULUS | Struk diambil dari detail_nota |  |
| AUT-12 | LULUS | Query laporan penjualan valid |  |

Pass rate = **100% (12/12)**
