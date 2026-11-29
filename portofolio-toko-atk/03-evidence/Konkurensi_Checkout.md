# Uji Konkurensi Checkout (R-09 + R-10)

Tanggal: 2026-11-30
Objek: fungsi `proses_checkout()` di `toko/fungsi/checkout.php`
Database uji: `toko_konkuren` (dibuat dari `backups/toko_sebelum_fase12.sql`, trigger sudah diperbarui)

## Skenario
- Stok awal BR004 (Pensil Mekanik) = **10**.
- Keranjang berisi 1 item BR004, jumlah 1, total Rp.3.500.
- 20 proses PHP dijalankan **paralel**, masing-masing memanggil `proses_checkout($config, $cart, 4000)`.

## Hasil

| Metrik | Hasil | Harapan |
|---|---:|---|
| Total proses | 20 | 20 |
| Sukses | 10 | 10 (terbatas stok) |
| Gagal | 10 | 10 |
| Nomor nota unik | 10 | 10, tanpa duplikat |
| Duplikat nomor nota | 0 | 0 |
| Jumlah nota di DB | 16 (6 awal + 10) | 16 |
| Stok BR004 akhir | 0 | 0, tidak minus |
| Detail nota baru | 10 | 10 |

Contoh pesan gagal: `Stok Pensil Mekanik tidak cukup`.

## Uji tambahan
| Kasus | Hasil |
|---|---|
| Checkout normal, bayar Rp.4.000 untuk total Rp.3.500 | sukses, nota `TAA2026-11-300001`, kembalian Rp.500, stok berkurang 1 |
| Checkout dengan stok = 0 | gagal, pesan "Stok Pensil Mekanik tidak cukup", nota tidak bertambah, stok tetap 0 |
| Render `index.php?page=jual` setelah refactor | tidak ada fatal, token CSRF hadir, form bayar ada |

## Kesimpulan
- **R-09 terpenuhi:** `GET_LOCK` mencegah duplikat nomor nota pada 20 checkout konkuren.
- **R-10 terpenuhi:** potongan stok berada di dalam transaksi yang sama dengan syarat `stok >= jumlah`;
  stok tidak pernah negatif dan rollback terjadi saat stok kurang.
- Trigger `ubahStok` sudah diubah hanya memperbarui `nota.total`, sehingga tidak ada double-decrement.

Database uji dihapus setelah pengujian. Data produksi tidak diubah.
