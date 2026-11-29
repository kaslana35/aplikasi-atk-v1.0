# Smoke Test Browser - Toko ATK (pasca-hardening)

**Tujuan:** memastikan alur `bayar → print → reset → laporan` masih berjalan setelah perubahan
R-08/R-11/R-12 (commit `0e824cc`), terutama karena `print.php` sekarang membaca data dari session.

**Waktu pelaksanaan:** [isi tanggal & jam]
**Pelaksana:** [Nama]
**Environment:** `http://localhost:8080/`, PHP 8, MySQL 26.10, DB `toko`
**Browser:** [Chrome / Edge, versi ...]

## Prasyarat
1. Server web berjalan di `http://localhost:8080/`.
2. Akun uji: `admin` / `admin`.
3. Barang uji: `BR001 Pulpen Hitam`, harga Rp.4.000, stok &ge; 3.
4. Keranjang dikosongkan terlebih dahulu via tombol **RESET KERANJANG**.
5. Siapkan folder screenshot, misalnya `03-evidence/smoke-20261129/`.

## Langkah uji

| ID | Aksi | Hasil diharapkan | Hasil aktual | Status | Bukti |
|---|---|---|---|---|---|
| ST-01 | Buka `login.php`, login `admin`/`admin` | Alert "Login Sukses", masuk dashboard |  |  |  |
| ST-02 | Menu **Transaksi Jual**, klik **RESET KERANJANG** | Keranjang kosong, tidak ada error FK 1452 |  |  |  |
| ST-03 | Cari `Pulpen`, tambah BR001 ke keranjang, set jumlah = 1 | Baris keranjang: Pulpen Hitam, jumlah 1, total Rp.4.000 |  |  |  |
| ST-04 | Isi **Bayar** = `3000`, klik **Bayar** | Alert "Uang Kurang! Rp.1000", tidak ada nota baru |  |  |  |
| ST-05 | Ulangi dengan **Bayar** = `4000`, klik **Bayar** | Alert "Belanjaan Berhasil Di Bayar!", Kembali Rp.0 |  |  |  |
| ST-06 | Klik **Print Untuk Bukti Pembayaran** | Tab baru `print.php` **tanpa query string**; menampilkan No. Nota, Pulpen Hitam 1 &times; 4.000, Total 4.000, Bayar 4.000, Kembali 0 |  |  |  |
| ST-07 | Kembali ke transaksi, klik **RESET KERANJANG** | Keranjang kosong, tanpa error 1452, jumlah nota tidak bertambah |  |  |  |
| ST-08 | Menu **Laporan Penjualan**, pilih bulan/tahun berjalan, klik **Cari** | Transaksi ST-05 muncul di laporan dengan periode `mm-yyyy` |  |  |  |
| ST-09 | Menu **User**, klik **Ganti Foto** tanpa memilih file | Alert "Ganti foto gagal...", kembali ke halaman User |  |  |  |
| ST-10 | Buka `D:\aplikasi atk v1.0\logs\php_error.log` | Tidak ada entri error baru yang berkaitan dengan ST-01&ndash;ST-09 (atau dicatat jika ada) |  |  |  |

**Status:** `Lulus` / `Gagal` / `Tertunda`. Isi kolom "Hasil aktual" dengan kalimat singkat, bukan hanya centang.

## Cara mengambil bukti
1. Tekan `Ctrl+Shift+S` (Chrome/Edge) atau pakai fitur screenshot untuk menyimpan layar.
2. Simpan dengan nama: `ST-01_login.png`, `ST-05_bayar_sukses.png`, `ST-06_struk.png`, dst.
3. Untuk struk, bisa juga `Ctrl+P` &rarr; **Save as PDF** menjadi `ST-06_struk.pdf`.
4. Cantumkan path file di kolom **Bukti** pada tabel.

## Pemeriksaan khusus R-11
- Address bar saat struk terbuka harus persis `http://localhost:8080/print.php`.
- Kalau masih ada `?nm_member=...&bayar=...&kembali=...`, berarti halaman lama/cache atau perubahan belum terpakai &rarr; **ST-06 Gagal**.
- Cek juga bahwa struk menampilkan **No. Nota** (sebelumnya tidak ada).

## Pemeriksaan khusus R-12
- Setelah ST-10, kalau log bertambah, salin baris terakhir ke catatan di bawah dan laporkan sebagai temuan, bukan langsung gagal.

## Ringkasan hasil
| Item | Nilai |
|---|---|
| Total langkah | 10 |
| Lulus | [isi] |
| Gagal | [isi] |
| Tertunda | [isi] |
| Pass rate smoke = lulus &divide; 10 &times; 100% | [isi] % |

## Temuan & tindakan
| ID | Temuan | Dampak | Tindakan | Status |
|---|---|---|---|---|
| SM-01 | [isi] |  |  |  |

## Jika ada yang gagal
1. Cek `logs/php_error.log` untuk detail error PHP.
2. Cek session: pastikan checkout sukses sebelum membuka `print.php` (`$_SESSION['struk']` harus terisi).
3. Pastikan browser tidak membuka URL struk lama dari bookmark/history.
4. Ulangi dari ST-02 (reset keranjang) agar data uji bersih.

> Catatan: dokumen ini berupa **rencana + template**. Setelah diisi hasil nyata, saya bisa
> menambahkannya ke evidence index laporan sebagai EV-18 dan memperbarui angka smoke test.
