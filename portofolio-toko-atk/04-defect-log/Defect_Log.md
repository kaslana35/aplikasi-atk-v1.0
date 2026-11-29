# Defect Log - Toko ATK

| ID | Defek | Severity | Ditemukan | Status | Commit perbaikan | Retest | Bukti |
|---|---|---|---|---|---|---|---|
| D-01 | Login gagal: fungsi SQL `md5()` tidak ada di MySQL 26.x | Kritis | P9 | Fixed | `dfc0f51` | EV-07 V-02 | EV-01 |
| D-02 | Laporan default fatal: join ke `nota.id_barang` yang tidak ada | Kritis | P13 | Fixed | `928a2d1` | EV-07 V-05 | EV-03 |
| D-03 | Total bayar berasal dari input klien; query nota disusun string; tanpa transaksi | Tinggi | P13 | Fixed | `93e3902` | EV-07 V-03 | EV-02, E-01&ndash;E-03 |
| D-04 | Reset keranjang: `INSERT INTO nota SELECT *` melanggar FK (error 1452) | Tinggi | P13 | Fixed | `93e3902` | EV-07 V-04 | EV-02 |
| D-05 | Klik Ganti Foto tanpa file menampilkan halaman kosong | Sedang | P13 | Fixed | `928a2d1` | EV-07 V-06 | EV-03 |
| D-06 | Hapus item keranjang menambah stok ganda | Tinggi | P13 | Fixed | `93e3902` | EV-07 V-04 | EV-02 |
| D-07 | PHP 8 TypeError: `substr(null, 13, 4) + 1` saat nota hari pertama kosong | Sedang | P13 | Fixed | `93e3902` | EV-07 V-03 | EV-02 |
| D-08 | Path traversal pada hapus foto lama; XSS pada output; `var_dump` di produksi | Sedang | P13 | Fixed | `93e3902`, `928a2d1` | Review kode | EV-02, EV-03 |

## Rincian contoh (D-04)

- **Langkah reproduksi v1:** tambah barang ke keranjang &rarr; klik **RESET KERANJANG**.
- **Hasil v1:** `Fatal error: SQLSTATE[23000] ... 1452 Cannot add or update a child row ... toko.nota_ibfk_1` di `fungsi/hapus/hapus.php:48`.
- **Akar:** `INSERT INTO nota SELECT * FROM penjualan` memetakan `id_member` dari `id_barang` (`BR001`), bukan dari `member.id_member`.
- **Perbaikan:** blok reset cukup `DELETE FROM penjualan`; nota sudah dibuat di proses bayar.
- **Hasil v2:** `reset_execute=true`, `sisa_keranjang=0`, `nota_tetap=3`, tanpa error FK.
- **Rantai:** UAT-02 &rarr; INT-04/SYS-05 &rarr; EV-07(V-04) &rarr; D-04 &rarr; `93e3902` &rarr; EV-07(V-04).

## Ringkasan metrik defek
- Total defek ditemukan (E): 8
- Defek terbuka (D): 0
- DRE = 8 &divide; (8+0) = 100%
- Defect density baseline = 8 &divide; 2,106 KLOC = 3,80/KLOC; v2 (terbuka) = 0,00/KLOC
