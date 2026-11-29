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

## Batasan (dilaporkan apa adanya)
- Availability di atas hanya mencakup **20 request dalam satu sesi singkat**, bukan availability 24 jam.
- Target availability ≥99% per hari operasional belum terpenuhi oleh bukti ini; diperlukan monitoring
  berkala (R-03 lanjutan) sebelum klaim go-live penuh.
- Pengukuran dilakukan di lingkungan lokal, bukan server produksi.

## Tindakan lanjutan
- Pasang probe availability berkala (mis. tiap menit) dan simpan hasilnya minimal 24 jam.
- Ulangi pengukuran dengan beban konkuren (k6) saat alat tersedia.

Catatan: angka di atas berasal dari eksekusi nyata skrip, bukan perkiraan.
