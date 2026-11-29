# Hasil Pengukuran Kinerja & Availability (R-03)

Tanggal: 2026-11-29 16:26:15 WIB
Skrip: `03-evidence/perf_check.php`
Objek: `http://localhost:8080/login.php`
Metode: 20 request HTTP berurutan, diukur dengan `microtime(true)`.

## Hasil

| Indikator | Target | Hasil | Status |
|---|---|---|---|
| Waktu respons rata-rata | < 2 detik | **0,0126 detik** | Hijau |
| Waktu respons p95 | < 3 detik | **0,0248 detik** | Hijau |
| Availability selama sesi uji | ≥ 99% | **100% (20/20 berhasil)** | Hijau* |

Output mentah:

```
request=20 gagal=0
rata_rata_detik=0.0126
p95_detik=0.0248
availability_sesi=100.00%
```

## Monitoring berkala (R-03 lanjutan)
Skrip: `03-evidence/availability_probe.php`
Log: `03-evidence/availability_log.csv` (kolom: waktu, status, durasi detik)

Sampel yang sudah dijalankan:
```
php 03-evidence/availability_probe.php 10 3
probe=10 up=10 down=0
availability_sesi=100%
```
Artinya 10 probe dengan jarak 3 detik, semuanya **UP**, availability sampel 100%.
Data ini **belum** setara availability 24 jam (target ≥99% per hari operasional), jadi indikator
tetap berstatus **Kuning** sampai log 24 jam tersedia.

### Cara mengumpulkan data 24 jam (Windows Task Scheduler)
1. Buat task baru dengan trigger **Daily**, repeat every **1 minute** for **24 hours**.
2. Action: `php.exe`
   Arguments: `D:\aplikasi atk v1.0\portofolio-toko-atk\03-evidence\availability_probe.php 1 0`
3. Setelah 24 jam, hitung:
   `availability = jumlah baris UP ÷ total baris × 100%`
4. Salin ringkasan ke tabel di atas dan ubah status indikator 7 menjadi Hijau jika ≥99%.

## Batasan (dilaporkan apa adanya)
- Pengukuran masih di lingkungan lokal, bukan server produksi.
- Belum ada pengujian beban konkuren dengan k6; angka p95 berasal dari 20 request berurutan.

## Tindakan lanjutan
- Jalankan Task Scheduler di atas minimal 24 jam sebelum klaim availability produksi.
- Ulangi pengukuran dengan beban konkuren (k6) saat alat tersedia.

Catatan: angka di atas berasal dari eksekusi nyata skrip, bukan perkiraan.
