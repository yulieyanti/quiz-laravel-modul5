# 📚 Quiz Evaluasi: Controller & Routing (Modul 5)

**Mata Kuliah:** Pemrograman Web Lanjut (Laravel 12)  
**Nama:** Yulie Yanti  
**NIM:** 43240448  
**Kampus:** STMIK IKMI Cirebon  

---

## 🛠️ Tugas yang Dikerjakan

1. Membuat Resource Controller `BukuController`
2. Mendaftarkan route resource `/koleksi`
3. Mengirim data dummy buku ke view menggunakan Blade
4. Menampilkan detail buku berdasarkan parameter ID
5. Menggunakan Type Hinting `: View`

---

## 🚀 Cara Menjalankan Proyek

1. Jalankan server:
php artisan serve
2. Akses halaman koleksi:
http://localhost:8000/koleksi
3. Akses detail buku:
http://localhost:8000/koleksi/101
4. Cek daftar route:
php artisan route:list --path=koleksi


---

## 📌 Analisis

- `Route::resource` lebih efisien dibanding menulis 7 route manual.
- Data dari Controller dikirim ke View menggunakan array associative.
- Blade `@foreach` digunakan untuk menampilkan data dinamis.
