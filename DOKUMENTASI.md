# Dokumentasi Fitur Aplikasi: Hashing & Verifikasi Integritas Data

Dokumen ini berisi penjelasan lengkap mengenai fitur, arsitektur teknis, serta implementasi kode dari aplikasi **Hashing & Verifikasi Integritas Data berbasis SHA-3 (Keccak)**. Dokumentasi ini disusun untuk memenuhi kebutuhan laporan tugas kuliah.

---

## 1. Deskripsi Aplikasi
Aplikasi ini adalah sebuah platform berbasis web yang berfungsi untuk menghitung nilai hash dari suatu data (baik berupa teks maupun file) serta memverifikasi integritas data tersebut. 

Dengan menggunakan fungsi hash satu arah, aplikasi ini dapat mendeteksi apakah suatu file atau teks telah mengalami modifikasi atau perubahan (meskipun hanya 1 karakter/bit) sejak nilai hash pertamanya dibuat.

---

## 2. Arsitektur & Teknologi
Aplikasi ini dikembangkan dengan spesifikasi teknologi sebagai berikut:
*   **Backend Framework**: Laravel 12 (PHP framework)
*   **Bahasa Pemrograman**: PHP 8.x (memanfaatkan fungsi bawaan `hash()` yang mendukung SHA-3 sejak PHP 7.1)
*   **Frontend & Styling**: Tailwind CSS / CSS Kustom
*   **Build Tool**: Vite (untuk kompilasi aset frontend)
*   **Algoritma Kriptografi**: SHA-3 / Keccak (mendukung varian `sha3-256` dan `sha3-512`)

---

## 3. Fitur Utama

Aplikasi memiliki dua fitur utama yang dikelompokkan ke dalam tab interaktif:

### A. Fitur 1: Generate Hash (Pembuatan Nilai Hash)
Fitur ini digunakan untuk menghasilkan nilai sidik jari digital (hash value) dari data masukan pengguna.
*   **Input Data**: Mendukung input berupa **Teks** langsung melalui textarea, atau **File** (dokumen, gambar, aplikasi, dll.) melalui file uploader dengan batas ukuran maksimal **10 Megabytes (MB)**.
*   **Pilihan Algoritma**:
    1.  **SHA3-256**: Menghasilkan nilai hash sepanjang 64 karakter heksadesimal (256 bit).
    2.  **SHA3-512**: Menghasilkan nilai hash sepanjang 128 karakter heksadesimal (512 bit).
*   **Output**: Nilai hash ditampilkan dalam format teks heksadesimal yang mudah disalin oleh pengguna.

### B. Fitur 2: Verify Integrity (Verifikasi Integritas Data)
Fitur ini digunakan untuk menguji keaslian data dengan membandingkan nilai hash dari data yang diuji terhadap nilai hash yang diharapkan (expected hash).
*   **Input Data**: Sama dengan fitur generate, mendukung **Teks** atau **File**.
*   **Input Pembanding**: Pengguna memasukkan string hash pembanding (harus dalam format heksadesimal valid).
*   **Output**: Sistem akan menghitung ulang nilai hash dari data input menggunakan algoritma terpilih, kemudian membandingkannya dengan hash pembanding:
    *   **Valid (Data Tidak Berubah)**: Ditampilkan dengan indikator hijau jika nilai hash cocok 100%. Menandakan integritas data terjaga.
    *   **Tidak Valid (Data Telah Dimodifikasi)**: Ditampilkan dengan indikator merah jika nilai hash berbeda. Menandakan data telah mengalami perubahan, kerusakan, atau manipulasi.
    *   **Tabel Perbandingan**: Menampilkan visualisasi nilai *Hash Dihitung* dan *Hash Pembanding* bersandingan untuk memudahkan analisis perbedaan.

---

## 4. Analisis Keamanan & Pola Implementasi

Aplikasi ini dirancang dengan memperhatikan praktik keamanan dan kenyamanan pengguna (UX) melalui pola berikut:

### 1. Pola Post-Redirect-Get (PRG)
Aplikasi memisahkan aksi pengiriman form (`POST`) dan penampilan hasil (`GET`) dengan melakukan redirect ke route `home` menggunakan session flash data setelah proses hashing selesai. Hal ini mencegah:
*   Error **405 Method Not Allowed** saat pengguna menyegarkan (refresh) halaman hasil.
*   Pengiriman data form ganda secara tidak sengaja (double submission).

### 2. Pencegahan Timing Attack (Serangan Waktu)
Pada fitur verifikasi, perbandingan nilai hash menggunakan fungsi PHP bawaan `hash_equals()`:
```php
$isValid = hash_equals($hashDihitung, $hashPembanding);
```
Fungsi `hash_equals()` membandingkan kedua string dalam waktu yang konstan (*constant time*), sehingga penyerang tidak dapat menebak kecocokan karakter hash berdasarkan perbedaan waktu respon server.

### 3. Batasan Unggahan File (File Upload Limit)
Untuk menghindari serangan Denial of Service (DoS) melalui unggahan file berukuran raksasa, Laravel memvalidasi ukuran file input maksimal sebesar `10240 KB` (10 MB).

---

## 5. Implementasi Struktur Kode

### A. Routing (`routes/web.php`)
Routing didefinisikan secara bersih untuk memetakan permintaan pengguna ke Controller yang bersesuaian:
```php
// Halaman utama (Menampilkan Form Generate & Verify)
Route::get('/', [HashController::class, 'index'])->name('home');

// Proses pembuatan hash
Route::post('/generate', [HashController::class, 'generate'])->name('hash.generate');

// Proses verifikasi integritas data
Route::post('/verify', [HashController::class, 'verify'])->name('hash.verify');
```

### B. Controller (`app/Http/Controllers/HashController.php`)
Controller menangani logika utama aplikasi. Poin penting dari implementasinya adalah penggunaan fungsi `hash($algorithm, $data)` untuk kalkulasi hash dan `file_get_contents($file->getRealPath())` untuk membaca data file biner secara utuh.

---

## 6. Cara Menjalankan Aplikasi
1.  Pastikan dependensi PHP dan Node.js sudah terinstal.
2.  Jalankan server backend PHP Laravel:
    ```bash
    php artisan serve
    ```
3.  Jalankan compiler aset frontend Vite di terminal terpisah:
    ```bash
    npm run dev
    ```
4.  Buka web browser dan akses alamat `http://127.0.0.1:8000`.
