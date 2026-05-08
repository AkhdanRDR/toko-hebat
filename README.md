# 🔐 Report Studi Kasus — TokoHebat

---

## ❓ Kenapa itu Berbahaya?

Karena Yoga **tidak menggunakan lapisan keamanan dasar** yang seharusnya sudah ada di Laravel:

1. **Auth tanpa verifikasi** — hanya menggunakan email untuk login, password diabaikan
2. **Tidak ada authorization** — semua route dapat diakses siapa saja asal login
3. **Password plain text** — disimpan mentah, tanpa hash atau enkripsi sama sekali

Fokus yoga mungkin pada "fitur jalan" tanpa mempertimbangkan *bagaimana jika disalahgunakan*.

---

## ⚠️ Dampak Kalau Dibiarkan

| Celah | Dampak Nyata |
|---|---|
| Auth lemah | Akun pelanggan dapat dibajak tanpa mengetahui passwordnya |
| Tidak ada role check | Siapapun bisa masuk ke admin dan mengubah semua data |
| Plain text password | Satu kali DB bocor, semua password semua pelanggan akan terkompromasi selamanya |
