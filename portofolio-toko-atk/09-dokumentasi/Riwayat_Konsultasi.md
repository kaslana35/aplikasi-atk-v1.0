# Riwayat Konsultasi — Toko ATK

- **Periode:** 29–30 November 2026
- **Objek:** aplikasi kasir Toko ATK (PHP 8 + MySQL 26.10)
- **Repositori:** https://github.com/kaslana35/aplikasi-atk-v1.0
- **Versi akhir:** v2 — commit `e4166a2`
- **Catatan:** dokumen ini adalah **ringkasan kronologis** dari sesi konsultasi, bukan transkrip kata-per-kata. Semua angka merujuk ke bukti di `03-evidence/` dan laporan akhir.

---

## 29 November 2026 — Perbaikan awal

| Topik | Ringkasan | Commit |
|---|---|---|
| Login gagal | Error `FUNCTION toko.md5 does not exist` karena MySQL 26.x sudah menghapus `MD5()`. Hashing dipindah ke PHP, lalu Later dimigrasikan ke `password_hash()`. | `dfc0f51` |
| Audit transaksi & laporan | Ditemukan masalah total bisa diubah klien, query nomor nota disusun string, tanpa transaksi, reset keranjang melanggar FK, struk dari GET, laporan default fatal. | `93e3902`, `0e824cc` |
| Reset keranjang | `INSERT INTO nota SELECT * FROM penjualan` menyebabkan error 1452. Diubah menjadi `DELETE FROM penjualan` saja. | `93e3902` |
| Laporan penjualan | `jual()` meng-join `nota.id_barang` yang tidak ada; diubah lewat `detail_nota`. | `928a2d1` |
| Ganti foto | Klik tanpa file menampilkan halaman kosong; ditambahkan validasi + alert + `required`. | `928a2d1` |
| Laporan akhir & portofolio | Disusun 7 bagian laporan, portofolio 8 folder + README, skrip demo, refleksi, serta versi HTML/PDF/DOCX. | `0c3b556`, `6a29d10` |
| Git | `.gitignore` dibuat untuk log runtime dan file lokal. | `4cb1ea4` |

---

## 30 November 2026 — Rekomendasi, hardening, dan finalisasi

| Topik | Ringkasan | Commit |
|---|---|---|
| Hardening R-08/R-11/R-12 | Whitelist modul `page`, struk dari session/DB, error logging ke file. | `0e824cc` |
| Fase 1–2 (R-01, R-02, R-03, R-04, R-05, R-06, R-07) | `password_hash()` + upgrade MD5, validasi MIME server-side, CSRF di form POST & AJAX, kredensial dari environment, uji restore 0,33 detik, runner otomatis, probe availability. Test otomatis 12 → 15. | `12bbb26`, `6a29d10` |
| R-09 + R-10 | Nomor nota diamankan dengan `GET_LOCK`; stok dicek/dipotong satu kali per barang (agregasi quantity). Diuji 20 checkout konkuren: 10 sukses, 10 gagal karena stok, 10 nomor unik, stok tidak minus. | `5775ebc`, `b76bcdd` |
| R-02 final | Runner `06-metrik/run_tests.php` + GitHub Actions. Menggunakan requirement coverage 100% sebagai alternatif rubrik P12. | `c46b06d` |
| R-03 final | Availability diukur 60 probe / 10 menit → 100% UP; target ditulis "≥99% selama 10 menit observasi". | `5499106` |
| Bug pasca-final D-09…D-12 | Edit/Details barang balik dashboard (whitelist), CSRF form laporan, stok dianggap kurang pada baris keranjang ganda, warning PHP di home/footer. | `42a7c20` |
| Bug D-13 | Laporan per bulan menampilkan `nota.total` karena `SELECT *` menimpa `detail_nota.total`; total 581.500 menjadi 131.500. `periode_jual()` diubah ke kolom eksplisit. | `aae24d4`, `9658cca` |
| Aset | Aset statis hilang (`style-responsive.css`, gritter, sparkline, `nav-expand.png`) dibuatkan. | `0e824cc`, `aae24d4` |
| Bukti & rilis | `bukti 4.pdf` ditambahkan; link GitHub dicantumkan di README, laporan, dan slide; commit terakhir diberi label v2. | `93435f8`, `422777e` |

---

## Final regression pass

Dijalankan pada DB uji `toko_regresi` (dibuat dari salinan DB, lalu dihapus setelah uji). Data produksi dan file repo tidak diubah.

| Alur | Hasil |
|---|---|
| Login benar/salah + CSRF | Lulus |
| Barang: tambah, edit (`barang/edit`), details, hapus | Lulus |
| Kategori & pengaturan | Lulus |
| Profil & ganti foto (tanpa file dan dengan file valid) | Lulus |
| Transaksi: cari AJAX, keranjang, update qty, bayar kurang/cukup, struk, reset, stok tepat | Lulus |
| Dua baris keranjang barang sama @2 → stok turun 4 | Lulus |
| Laporan default dan per bulan sesuai DB | Lulus |
| Dashboard, aset, log error | Lulus, tidak ada fatal/warning/404 baru |

**Tidak ada bug baru ditemukan.** Dua baris "BUG" yang sempat muncul saat uji laporan adalah kesalahan regex skrip penguji (menangkap angka quantity), bukan bug aplikasi.

---

## 01 Desember 2026 — Adaptasi FlyEnv & hardening lanjutan

| Topik | Ringkasan |
|---|---|
| Lingkungan | Server lokal beralih dari `php -S localhost:8080` ke **FlyEnv** `http://aplikasiatk.test:8080`; host DB diset `127.0.0.1` di `config.php`, `.env.example`, dan `run_tests.php`. |
| Schema | `barang.harga_beli`, `harga_jual`, `stok`, dan `penjualan.jumlah` diubah ke **INT UNSIGNED**. `database/toko.sql` disesuaikan; backup di `backups/toko_sebelum_int.sql`. |
| Validasi angka | `integer_valid()` (`FILTER_VALIDATE_INT`) menggantikan `angka_valid()` untuk harga, stok, restok, dan bayar. Notasi `1e3`/`1E3`, desimal `1000.5`, dan angka negatif ditolak. Form memakai `inputmode="numeric" pattern="[0-9]+"` + JS `.angka-saja`. |
| Sanitasi | Kategori memakai `teks_bersih()`. Output `nama_kategori`, `nm_member`, `alamat_member`, data toko, dan nama toko di header di-escape dengan `htmlspecialchars()`. |
| Format rupiah | Helper `rupiah()` menghasilkan `Rp 3.000`, menggantikan format lama `Rp.3,000,-` di 12 titik (barang, jual, laporan, struk). |
| Keamanan hapus & session | `hapus.php` kini hanya menerima **POST + token CSRF**; link hapus di kategori dan jual diubah jadi form POST. `login.php` menambah `session_regenerate_id(true)`. |
| Uji keamanan | GET hapus tanpa token → ditolak; POST dengan token → berhasil; login tetap sukses setelah regenerasi session. |
| Test | Fixture memakai periode unik `99-2099` agar tidak tabrakan dengan nota hasil test saat tanggal berubah; **16/16 tetap LULUS**. |
| Aset presentasi | Dibuat deck final `Laporan_Akhir_Presentasi_v2.pptx` (19 slide, validasi PASSED), `README_Presentasi.md`, dan `Video_Cadangan_Checklist.md`. Nama anggota & peer review masih placeholder. |
| Commit | `8d27a5a`, `ab69f82`, `e8c552b`, `fd69bca`, `eaeff6f`, `e4166a2`. |

---

## Status akhir

| Indikator | Nilai |
|---|---|
| Aplikasi | Semua alur lolos uji, tidak ada bug terbuka |
| Test otomatis | **16/16 LULUS** (`AUT-01`…`AUT-16`) |
| UAT | **3/3 LULUS**, format Diberikan–Ketika–Maka, bukti E-01…E-03 |
| Temuan | **13** (8 defek awal + 5 defek regresi D-09…D-13), semua **Fixed** |
| DRE | **100%** = 13/(13+0) |
| Defect density | Baseline v1 3,80/KLOC; kumulatif 6,17/KLOC (Kuning) |
| Requirement coverage | **100% (8/8)** |
| Availability | **100%** pada 60 probe / 10 menit |
| Checklist go-live | **9/11 (82%)** |
| Keputusan | **Conditional Go** — bukan karena test gagal, tapi item 8 (rekonsiliasi nota harian) sebagian dan item 9 (pelatihan kasir) belum |
| Laporan | HTML, PDF, dan DOCX konsisten; EV-01…EV-26; D-01…D-13 |
| Git | `git status` bersih pada commit `e4166a2` |

---

## Sisa yang bersifat administratif

1. Isi `[Nama]` anggota di `README.md` dan slide 1.
2. Isi form peer review (`EV-14`) oleh kelompok lain — tidak boleh dikarang.
3. Buat file slide asli (PPTX/Google Slides) dari `Slide_Outline.md` (19 slide).
4. Siapkan video cadangan demo 4 menit atau kompilasi screenshot fallback.
5. Bobot rubrik di PDF berjumlah **95%**, bukan 100% — sebaiknya dikonfirmasi ke dosen.

Semua item di atas tidak mengubah angka teknis di laporan.
