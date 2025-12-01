# UTS - Aplikasi Barang (Laravel)

> Ringkasan singkat: aplikasi Laravel sederhana untuk CRUD data `Barang` dengan UI menggunakan Tailwind, modals untuk create/edit, dan notifikasi menggunakan SweetAlert2.

## Prasyarat
- PHP (>= 8.0 disarankan)
- Composer
- MySQL (atau MariaDB) dan XAMPP (atau stack serupa)
- Node.js + npm (jika ingin build aset, tapi view saat ini menggunakan CDN)

## Instalasi cepat (lokal, Windows PowerShell)
1. Pasang dependency PHP

```powershell
composer install
```

2. Salin file environment dan atur kredensial database di `.env`

```powershell
copy .env.example .env
# lalu edit .env untuk mengatur DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

3. Generate app key

```powershell
php artisan key:generate
```

4. Jalankan migrasi dan seed (mengosongkan DB terlebih dahulu)

```powershell
php artisan migrate:fresh --seed
```

Catatan: Seeder membuat satu `User` dan beberapa `Barang`. Pastikan koneksi DB di `.env` benar.

## Menjalankan server pengembangan

```powershell
php artisan serve --host=127.0.0.1 --port=8000
# buka http://127.0.0.1:8000
```

## Menggunakan Tinker untuk mengisi / memeriksa data
Masuk ke Tinker:

```powershell
php artisan tinker
```

Contoh perintah di dalam Tinker:

- Membuat 5 user: `User::factory()->count(5)->create();`
- Membuat 3 barang acak: `Barang::factory()->count(3)->create();`
- Membuat barang spesifik dengan factory:
  `Barang::factory()->create(['nama_barang'=>'Laptop','kode_barang'=>'LB001','harga_barang'=>15000000]);`
- Membuat langsung lewat model `create` (pastikan atribut ada di `$fillable`):
  `\App\Models\Barang::create(['nama_barang'=>'Monitor','kode_barang'=>'MN001','harga_barang'=>2500000]);`
- Melihat semua barang: `\App\Models\Barang::all();`

Keluar Tinker: `exit`

## UI CRUD (dashboard)
- Halaman utama: `GET /` — menampilkan tabel `Barang`.
- Tombol **Tambah Barang** membuka modal create.
- Tombol **Edit** membuka modal berisi data yang bisa diubah.
- Tombol **Hapus** menampilkan konfirmasi SweetAlert sebelum menghapus.

Teknologi yang digunakan pada view:
- Tailwind CSS (via CDN)
- Axios untuk AJAX
- SweetAlert2 untuk notifikasi & konfirmasi

API routes (dipakai oleh UI via AJAX):

- `POST /barang` — simpan barang baru
- `GET /barang/{id}` — ambil data barang (untuk edit)
- `PUT /barang/{id}` — update barang
- `DELETE /barang/{id}` — hapus barang

Semua response API mengembalikan JSON. CSRF token disertakan lewat meta tag di `welcome.blade.php` dan digunakan oleh Axios.

## Catatan pengembangan
- Jika muncul error `Class ...Factory not found`, pastikan ada file factory di `database/factories` dengan `namespace Database\Factories` dan nama kelas sesuai konvensi. (Sudah disediakan `BarangFactory`.)
- Validasi form dilakukan di controller; error validasi dikembalikan dalam bentuk JSON dan ditampilkan oleh SweetAlert.

## Menjalankan test / seeding ulang

```powershell
php artisan migrate:fresh --seed
```

## Commit perubahan (opsional)

```powershell
git add .
git commit -m "Add CRUD UI for Barang, controller routes, and README"
```

---
Jika Anda ingin, saya bisa:
- Menjalankan server (`php artisan serve`) dan mengetes operasi CRUD secara singkat, atau
- Men-commit perubahan ke git.

Jika ada bagian README yang ingin Anda tambahkan (contoh screenshot, instruksi deploy, dsb), beri tahu saya.
<!-- buat readme -->
Nama Pembuat : Arief Maulana Rizki
NIS          : 12326098
Kelas        : XII-RPL

<!-- instal aplikasi -->
