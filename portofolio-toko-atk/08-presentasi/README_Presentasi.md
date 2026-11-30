# Aset Presentasi

| File | Keterangan |
|---|---|
| `Slide_Outline.md` | Sumber 19 slide + timing 15 menit + catatan pembicara + Q&A. **Sudah diperbarui** dengan status R-01…R-12 selesai dan checklist 9/11. |
| `Laporan_Akhir_Presentasi_v2.pptx` | **Deck final** (19 slide, validasi `validate.py` PASSED). Dibuat dari `Slide_Outline.md` memakai `pptxgenjs`. |
| `Laporan_Akhir_Presentasi.pptx` | Versi lama dari outline sebelum pembaruan slide 19 — **jangan dipakai**. |
| `Skrip_Demo.md` | Skrip 3 skenario demo + rencana cadangan. |
| `Video_Cadangan_Checklist.md` | Urutan rekaman video cadangan 4 menit + fallback screenshot. |

## Timing presentasi
- Pembuka 1 menit → Metode 2 → Hasil 3 → Go/no-go 3 → Demo 4 → Penutup 2 = **15 menit**
- Tanya jawab **5 menit**, jawab dengan menyebut ID bukti / halaman laporan.

## Yang belum otomatis
- Isi 4 nama anggota di `Slide_Outline.md` slide 1 dan `README.md` (placeholder `[Nama]`).
- Rekam video cadangan / kompilasi screenshot.
- Isi peer review `EV-14` oleh kelompok lain — jangan dikarang.

## Cara regenerate PPTX
Script generator ada di sesi kerja (Code Mode). Deck dibuat dengan:
```bash
node make_deck.js
```
lalu divalidasi:
```bash
python <skill>/scripts/office/validate.py Laporan_Akhir_Presentasi_v2.pptx
```
Hasil: **All validations PASSED**.
