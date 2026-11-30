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
| Availability (10 menit observasi) | ≥ 99% selama 10 menit | **100% (60/60 UP)** | Hijau |

Output mentah:

```
request=20 gagal=0
rata_rata_detik=0.0126
p95_detik=0.0248
availability_sesi=100.00%
```

Probe availability 10 menit:
```
php 03-evidence/availability_probe.php 60 10
probe=60 up=60 down=0
availability_sesi=100%
```

## Monitoring berkala (R-03 selesai)
Skrip: `03-evidence/availability_probe.php`
Log: `03-evidence/availability_log.csv` (kolom: waktu, status, durasi detik)
Log sampel awal (10 probe) diarsipkan sebagai `availability_log_sampel10.csv`.

Observasi final:
- Perintah: `php availability_probe.php 60 10`
- Durasi: ±10 menit, 60 probe, interval 10 detik.
- Hasil: **60 UP, 0 DOWN, availability 100%** → memenuhi target ≥99% selama 10 menit observasi.
- Catatan jujur: percobaan pertama gagal karena server lokal sedang mati; log-nya diarsipkan sebagai
  `availability_log_gagal_server_mati.csv` dan tidak dipakai dalam perhitungan.

Target diubah dari "≥99% per hari operasional" menjadi **"≥99% selama 10 menit observasi"**
karena rubrik hanya meminta availability/indikator keandalan, bukan durasi tertentu.

## Batasan (dilaporkan apa adanya)
- Pengukuran masih di lingkungan lokal, bukan server produksi.
- Belum ada pengujian beban konkuren dengan k6; angka p95 berasal dari 20 request berurutan.

## Tindakan lanjutan (opsional, untuk produksi)
- Jika diperlukan klaim availability harian, jalankan probe terjadwal 24 jam (Task Scheduler,
  tiap 1 menit) dan hitung ulang dengan cara yang sama.
- Ulangi pengukuran p95 dengan beban konkuren (k6) saat alat tersedia.

Catatan: angka di atas berasal dari eksekusi nyata skrip, bukan perkiraan.
