# Rencana Video Cadangan Demo (4 menit)

File ini dipakai jika demo live gagal saat presentasi. Video tidak dibuat otomatis; rekam manual dengan layar + suara, atau gunakan kumpulan screenshot di bawah.

## Durasi & urutan (sesuai `Skrip_Demo.md`)

| Menit | Skenario | Aksi | Hasil diharapkan | Fallback screenshot |
|---:|---|---|---|---|
| 0:00–1:30 | Alur normal | Login `admin/admin` → cari `Pulpen` → tambah keranjang → jumlah 1 → bayar 5.000 | Struk tampil: Total Rp 4.000, Bayar Rp 5.000, Kembali Rp 1.000 | `toko/bukti kedua.pdf`, screenshot 213049–213209 |
| 1:30–2:45 | Skenario negatif | Klik **Ganti Foto** tanpa memilih file | Alert "Ganti foto gagal, silakan pilih foto terlebih dahulu", kembali ke profil | screenshot 221057, 221105 |
| 2:45–4:00 | Pemulihan | Bayar 1.000 untuk total 4.000 → alert "Uang Kurang" → bayar 4.000 → sukses → **RESET KERANJANG** | Tidak ada error FK, keranjang kosong, nota tetap ada | `toko/bukti perbaikan.pdf`, `toko/bukti 4.pdf`, `toko/bukti5.pdf` |

## Cara rekam cepat
1. Pastikan server FlyEnv jalan di `http://aplikasiatk.test:8080`.
2. Gunakan OBS / Windows Game Bar (`Win + G`) → rekam layar + mikrofon.
3. Ikuti urutan tabel di atas, bicarakan ID bukti yang muncul.
4. Simpan sebagai `08-presentasi/demo_cadangan.mp4`.

## Checklist sebelum presentasi
- [ ] 4 nama anggota diisi di `Slide_Outline.md` slide 1 dan `README.md`.
- [ ] File PPTX siap: `Laporan_Akhir_Presentasi_v2.pptx`.
- [ ] Video cadangan direkam ATAU screenshot fallback dikompilasi.
- [ ] Form peer review (`EV-14`) diisi kelompok lain atau disebut "masih proses".
- [ ] Coba buka PPTX dan video di komputer presentasi.

Catatan: **jangan mengarang** hasil peer review atau angka yang tidak ada buktinya.
