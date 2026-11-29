# Uji Restore Backup (R-06)

Tanggal: 2026-11-29
Backup: `D:\aplikasi atk v1.0\backups\toko_sebelum_fase12.sql`
Perintah dump:
```
mysqldump -u root --set-gtid-purged=OFF --single-transaction toko > backups\toko_sebelum_fase12.sql
```

## Prosedur dan hasil
| Langkah | Perintah | Hasil |
|---|---|---|
| 1 | `DROP DATABASE IF EXISTS toko_test; CREATE DATABASE toko_test;` | DB uji dibuat |
| 2 | `mysql -u root toko_test < backups\toko_sebelum_fase12.sql` | Restore sukses |
| 3 | Hitung durasi | **0,33 detik** (target < 30 menit) |
| 4 | Bandingkan jumlah baris | Semua cocok (tabel di bawah) |

| Tabel | Produk (`toko`) | Restore (`toko_test`) | Cocok |
|---|---:|---:|---|
| barang | 4 | 4 | Ya |
| nota | 6 | 6 | Ya |
| detail_nota | 7 | 7 | Ya |

## Kesimpulan
Prosedur restore terbukti berhasil dan jauh di bawah target waktu. Bukti ini memenuhi item
checklist "Skrip dan uji restore/rollback" (R-06). DB uji `toko_test` dihapus setelah verifikasi
agar tidak mengganggu lingkungan.

## Catatan
- Backup dibuat sebelum perubahan fase 1–2, sehingga dapat dipakai sebagai rollback jika migrasi
  `password_hash()` menimbulkan masalah.
- Uji ini tidak mengubah data produksi.
