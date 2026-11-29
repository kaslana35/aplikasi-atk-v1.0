# Refleksi Tim - Siklus Gibbs & Start–Stop–Continue

## 1. Description (apa yang terjadi)
Kelompok menguji aplikasi Toko ATK versi v1 (`8dfcfb8`), menemukan 8 defek, lalu memperbaikinya
menjadi v2 (`928a2d1`). Pengujian mencakup integration, system, dan acceptance dengan bukti
berupa catatan eksekusi CLI, struk PDF, dan screenshot. Keputusan yang diambil: **Conditional Go**.

## 2. Feelings (apa yang dirasakan)
- Awalnya frustrasi karena login langsung error dan halaman laporan kosong/fatal.
- Merasa lega setelah perbaikan dapat diverifikasi dengan perintah yang dapat diulang.
- Sadar bahwa banyak masalah baru terlihat setelah data dan alur nyata dijalankan, bukan saat kode dibaca.

## 3. Evaluation (apa yang baik dan buruk)
**Yang baik:** bukti eksekusi dicatat sejak awal; setiap perbaikan diberi commit sendiri;
transaksi DB dipakai untuk operasi multi-tabel; angka tidak direkayasa.

**Yang buruk:** tidak ada checklist kompatibilitas versi PHP/MySQL di awal; tidak ada
pemetaan skema ke test case; validasi error sering diabaikan (`error_reporting(1)`);
bekerja di satu environment tanpa alat ukur kinerja.

## 4. Analysis (mengapa)
Akar masalah dominan adalah **ketiadaan pemetaan skema/runtime ke dalam perencanaan pengujian**.
Akibatnya, asumsi seperti `nota.id_barang` dan ketersediaan fungsi SQL `MD5()` tidak pernah
diuji. Hal ini diperparah oleh belum adanya automated test suite dan oleh kebiasaan
menghilangkan notice PHP.

## 5. Conclusion (apa yang dipelajari)
- Verifikasi kompatibilitas runtime dan skema adalah bagian dari pengujian, bukan dokumentasi belaka.
- Operasi yang menyentuh uang harus berada dalam satu transaksi dan total harus dihitung server-side.
- Error yang ditampilkan dengan jauh lebih baik daripada halaman kosong.
- Bukti yang dapat diulang lebih berharga daripada klaim "sudah dicoba".

## 6. Action plan (tindakan berikutnya)
| Tindakan | Pemilik (peran) | Target | Terkait |
|---|---|---|---|
| Whitelist parameter `page` | Implementation Lead | Sebelum pilot | R-08 |
| Uji restore backup & rollback | Implementation Lead | < 30 menit, sebelum pilot | R-06 |
| Migrasi `password_hash()` | Implementation Lead | 2 sprint | R-01 |
| Suite PHPUnit + CI | Integration/System Tester | 12 test, coverage 60% | R-02 |
| Ukur k6 & availability | Test Lead | 1 sprint setelah pilot | R-03 |

## Start–Stop–Continue (ringkas, sesuai laporan &sect;6)
- **Start:** checklist kompatibilitas versi &amp; pemetaan skema ke test case; commit per perbaikan + bukti.
- **Stop:** hashing di query SQL; `$_FILES['type']` sebagai satu-satunya validasi; `var_dump`/halaman kosong; transaksi multi-tabel tanpa rollback.
- **Continue:** verifikasi CLI ringan sebelum serah terima; transaksi DB; dokumentasi bukti bernomor.
