# Test Case - Toko ATK

Keterangan: v1 = `8dfcfb8`, v2 = `928a2d1`. Detail eksekusi ada di `03-evidence/Test_Evidence_Per_Case.md`.

## Integration (INT)

| ID | Prasyarat | Langkah | Data uji | Hasil diharapkan | v1 | v2 | Bukti |
|---|---|---|---|---|---|---|---|
| INT-01 | DB `toko`, tabel member/login | Jalankan query JOIN member+login dengan parameter | user=`admin`, pass=`admin` | 1 baris member/Ijay | Gagal: `FUNCTION toko.md5 does not exist` | Lulus: rows=1 | EV-07 V-02 |
| INT-02 | Barang BR001 tersedia | Klik tambah ke keranjang dari hasil cari | BR001 | Barang masuk `penjualan`, tanpa debug output | Gagal: `var_dump` tercetak | Lulus | EV-07 |
| INT-03 | BR001 stok 15 | Ubah jumlah di keranjang jadi 15 lalu 16 | 15 / 16 | 15 diterima, 16 ditolak | Gagal: 15 ditolak (`>`) | Lulus (`>=`) | EV-07 |
| INT-04 | Keranjang berisi 1 item | Bayar Rp.4.000 | bayar=4000 | `nota` + `detail_nota` tersimpan, stok berkurang 1 | Gagal: total bisa diubah, tanpa transaksi | Lulus; nota total=4000 | EV-07 V-03, E-01 |
| INT-05 | Nota periode 08-2024 ada | Buka laporan &rarr; Cari bulan 08 tahun 2024 | 08-2024 | 2 baris detail tampil, total 6000 | Gagal: `Unknown column 'nota.id_barang'` | Lulus | EV-07 V-05 |

## System (SYS)

| ID | Fokus | Langkah | Hasil diharapkan | v1 | v2 | Bukti |
|---|---|---|---|---|---|---|
| SYS-01 | Kinerja | 20 request konkuren, ukur rata-rata & p95 | rata-rata <2 dtk, p95 <3 dtk | Belum diukur | Belum diukur | &mdash; |
| SYS-02 | Keamanan | Uji input tanggal dengan wildcard, `foto2` dengan `../`, output dengan tag HTML | Tidak ada SQLi, path traversal, XSS | Gagal pada 3 vektor | Lulus pada review kode (belum pentest) | EV-07 |
| SYS-03 | Usability | Klik **Ganti Foto** tanpa memilih file | Alert muncul, kembali ke halaman user | Gagal: halaman kosong | Lulus | EV-07 V-06 |
| SYS-04 | Kompatibilitas | `php -l` + render halaman pada PHP 8 | 0 syntax error, 0 fatal | Gagal: TypeError `substr()+int` | Lulus | EV-07 V-01 |
| SYS-05 | Integritas data | Klik **Reset Keranjang** | Keranjang kosong, tidak ada nota baru, tanpa error FK | Gagal: error 1452 | Lulus | EV-07 V-04 |

## Acceptance (UAT) - format Diberikan&ndash;Ketika&ndash;Maka

| ID | Kriteria | Langkah | Hasil diharapkan | v2 | Bukti |
|---|---|---|---|---|---|
| UAT-01 | **Diberikan** akun admin `admin/admin`, **ketika** kredensial benar dimasukkan, **maka** dashboard tampil | Login via `login.php` | Session admin terbentuk, redirect `index.php` | Lulus | EV-01, screenshot 212921 |
| UAT-02 | **Diberikan** barang di keranjang, **ketika** pembayaran mencukupi, **maka** struk dengan kembalian benar tercetak | Bayar 4000/5000/5000 untuk item 4000/4000/3500 | Kembali 0 / 1000 / 1500 | Lulus | E-01, E-02, E-03 |
| UAT-03 | **Diberikan** tombol Ganti Foto, **ketika** diklik tanpa file, **maka** peringatan tampil dan pengguna kembali ke profil | Submit form tanpa file | Alert "Pilih foto terlebih dahulu", redirect `?error=foto` | Lulus | EV-03, screenshot 221057/221105 |

## Skenario negatif yang diuji
- Password salah &rarr; 0 baris (INT-01).
- Jumlah melebihi stok &rarr; ditolak (INT-03).
- Uang kurang &rarr; alert "Uang Kurang" (INT-04, alur lama; sudah diganti total server-side).
- File bukan gambar / >4 MB / nama sama &rarr; alert gagal (SYS-02/UAT-03).
- `page` dengan traversal &rarr; **belum diuji**, masuk R-08.
- Checkout konkuren 20 request &rarr; **belum diuji**, masuk R-09/R-10.
