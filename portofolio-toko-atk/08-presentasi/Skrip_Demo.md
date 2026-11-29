# Skrip Demo - Toko ATK

Durasi demo: **4 menit** (slide 16&ndash;17). Format setiap langkah: **Aksi &rarr; Hasil diharapkan &rarr; Bukti**.
Jika demo live gagal, pakai **Rencana Cadangan** di bagian akhir.

## Persiapan (sebelum rekaman/presentasi)
1. Pastikan server berjalan di `http://localhost:8080/` dan database `toko` tersedia.
2. Pastikan keranjang kosong: buka **Transaksi Jual** &rarr; klik **RESET KERANJANG** jika ada item.
3. Siapkan akun: `admin` / `admin`.
4. Siapkan barang uji: `BR001 Pulpen Hitam`, harga jual Rp.4.000, stok &ge; 3.
5. Siapkan screenshot cadangan (lihat bagian akhir).

---

## Skenario 1 — Alur normal (sekitar 2 menit)

| Langkah | Aksi | Hasil diharapkan | Bukti |
|---:|---|---|---|
| 1 | Buka `login.php`, masukkan `admin` / `admin`, klik login | Alert "Login Sukses", masuk dashboard | E-01 (screenshot 212921), EV-07 V-02 |
| 2 | Menu **Transaksi Jual** &rarr; kolom **Cari Barang**, ketik `Pulpen`, tekan Enter | Barang `BR001 Pulpen Hitam` muncul di "Hasil Pencarian" | EV-07 |
| 3 | Klik link tambah ke keranjang pada BR001 | Keranjang menampilkan 1 baris: Pulpen Hitam, jumlah 0, total 0 | E-03 |
| 4 | Isi **Jumlah** = `1`, klik **Update** | Jumlah menjadi 1, total menjadi Rp.4.000 | EV-07 |
| 5 | Isi kolom **Bayar** = `5000`, klik **Bayar** | Alert "Belanjaan Berhasil Di Bayar!", kolom Kembali = Rp.1.000 | E-02 (`bukti kedua.pdf`) |
| 6 | Klik **Print Untuk Bukti Pembayaran** | Tab baru berisi struk: No. Nota `TAA…`, Pulpen Hitam 1 &times; 4.000, Total 4.000, Bayar 5.000, Kembali 1.000 | E-02, EV-07 V-09 |
| 7 | Menu **Laporan Penjualan** &rarr; pilih bulan/tahun berjalan &rarr; **Cari** | Transaksi baru muncul di laporan dengan periode `mm-yyyy` | EV-07 V-05 |

**Poin yang ditekankan:** nomor nota dibuat otomatis; total dihitung server-side; struk berasal dari
session/DB (`print.php` tanpa parameter URL) sehingga tidak bisa dimanipulasi.

---

## Skenario 2 — Skenario negatif (sekitar 1 menit)

| Langkah | Aksi | Hasil diharapkan | Bukti |
|---:|---|---|---|
| 1 | Menu **User**, klik tombol **Ganti Foto** **tanpa memilih file** | Alert "Ganti foto gagal, silakan pilih foto terlebih dahulu", kembali ke halaman User, foto lama tidak berubah | EV-07 V-06, E-02 (screenshot 221057/221105) |
| 2 | (Opsional) Coba login dengan password salah | Alert "Login Gagal", tidak masuk dashboard | EV-07 V-02 (`rows=0`) |
| 3 | (Opsional) Isi jumlah keranjang melebihi stok | Alert "Keranjang Melebihi Stok Barang Anda!" | EV-07 |

**Poin yang ditekankan:** error ditampilkan sebagai pesan yang jelas, bukan halaman kosong;
validasi terjadi di sisi server dan dicatat ke log (R-12).

---

## Skenario 3 — Pemulihan dari gangguan (sekitar 1 menit)

| Langkah | Aksi | Hasil diharapkan | Bukti |
|---:|---|---|---|
| 1 | Siapkan 1 barang di keranjang (total Rp.4.000) | Keranjang berisi 1 baris | E-03 |
| 2 | Isi **Bayar** = `3000` (kurang), klik **Bayar** | Alert "Uang Kurang! Rp.1000", **tidak ada** nota baru | EV-07 V-03 |
| 3 | Ulangi dengan **Bayar** = `4000`, klik **Bayar** | Alert sukses, nota & detail_nota tersimpan, stok berkurang 1 | E-01, EV-07 V-03 |
| 4 | Klik **RESET KERANJANG** | Keranjang kosong, tanpa error FK (`1452`), jumlah nota tidak bertambah | EV-07 V-04 |
| 5 | Refresh halaman laporan | Data nota tetap ada &rarr; reset hanya menghapus keranjang, bukan transaksi | EV-07 V-05 |

**Poin yang ditekankan:** transaksi dibungkus transaksi DB + rollback; reset keranjang tidak
lagi membuat nota duplikat; pemulihan dari kesalahan input pengguna berjalan mulus.

---

## Rencana cadangan (jika demo live gagal)

| Gangguan | Cadangan |
|---|---|
| Server/DB tidak bisa diakses | Putar video demo yang sudah direkam, atau tunjukkan screenshot E-01&ndash;E-03 + EV-07 |
| Print tab tidak muncul | Tunjukkan `bukti kedua.pdf` / `bukti 3.pdf` yang sudah berisi struk nyata |
| Pesan error tidak muncul | Tunjukkan potongan kode di `fungsi/edit/edit.php` blok `?gambar=user` + EV-07 V-06 |
| Nomor nota bentrok saat demo | Jelaskan R-09 (atomisasi nomor nota) dan tunjukkan bukti V-03 |
| Waktu habis | Lewati skenario opsional; fokus alur normal + reset keranjang |

**Aturan cadangan:** tetap sebut ID bukti untuk setiap klaim, dan nyatakan dengan jujur jika
sebuah langkah tidak sempat dijalankan.

## Checklist sebelum presentasi
- [ ] Nama anggota diisi di `README.md` dan slide 1.
- [ ] Form peer review (EV-14) sudah dikembalikan kelompok reviewer.
- [ ] Screenshot cadangan disalin ke folder `03-evidence/`.
- [ ] Latih demo 1&times; dengan timing 4 menit.
- [ ] Siap menjawab dengan format: *"Angka tersebut bersumber dari EV-… halaman … laporan."*
