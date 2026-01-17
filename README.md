Nama : Nazal Hafidh Syahputra
Nim : C2C023118
Kelas : D

1. Deskripsi Kerentanan
Berikut adalah ringkasan celah keamanan yang ditemukan pada modul /vulnerable:
Broken Authentication (Brute Force): Modul login tidak memiliki pembatasan percobaan masuk. Penyerang dapat mencoba ribuan kata sandi secara berulang tanpa adanya blokir atau jeda waktu dari sistem.
Reflected Cross-Site Scripting (XSS): Modul komentar langsung menampilkan input pengguna ke browser tanpa filter. Hal ini memungkinkan eksekusi kode JavaScript berbahaya di sisi client.
Local File Inclusion (LFI): Modul viewer memungkinkan manipulasi parameter URL untuk mengakses file di luar direktori yang ditentukan menggunakan teknik path traversal (../).
2. Teknik Mitigasi
Mitigasi yang diterapkan pada modul /secure mengikuti prinsip keamanan standar:
Rate Limiting & Hashing: Menambahkan fungsi sleep(2) untuk memperlambat serangan otomatis dan menggunakan password_hash() (Bcrypt) untuk melindungi kredensial agar tidak tersimpan dalam bentuk teks biasa.
Output Encoding: Menggunakan fungsi htmlspecialchars() pada modul komentar. Fungsi ini mengubah karakter khusus (seperti < dan >) menjadi entitas HTML agar browser tidak mengeksekusinya sebagai kode program.
Whitelisting & Path Sanitization: Membatasi akses file hanya pada daftar yang diizinkan (whitelist) dan menggunakan fungsi basename() untuk membuang karakter navigasi direktori berbahaya.
3. Analisa Risiko Singkat
Risiko pada Modul Komentar (Cross-Site Scripting - XSS)
Dampak: Memiliki dampak yang Tinggi karena penyerang dapat menyisipkan skrip jahat untuk mencuri cookie atau session pengguna lain yang sedang melihat halaman tersebut.
Kemungkinan: Sangat Tinggi, karena input langsung ditampilkan ke browser tanpa adanya proses pembersihan (sanitasi) data sama sekali.
Prioritas Perbaikan: Kritis. Ini adalah prioritas utama yang harus diperbaiki segera untuk menjaga keamanan data privasi pengguna di sisi client.

Risiko pada Modul File Viewer (Local File Inclusion - LFI)
Dampak: Dampaknya Sangat Tinggi. Penyerang bisa melampaui batas folder yang ditentukan untuk membaca file sistem atau file konfigurasi server yang bersifat rahasia.
Kemungkinan: Sedang, karena memerlukan pemahaman mengenai struktur direktori server untuk melakukan path traversal yang efektif.
Prioritas Perbaikan: Tinggi. Perbaikan sangat diperlukan untuk mencegah kebocoran informasi kode sumber aplikasi maupun data sensitif di server.

Risiko pada Modul Login (Brute Force)
Dampak: Dampaknya Sedang hingga Tinggi. Risiko utamanya adalah pengambilalihan akun administratif apabila password yang digunakan lemah atau mudah ditebak.
Kemungkinan: Tinggi, mengingat tidak adanya pembatasan jumlah percobaan, sehingga serangan otomatis dapat dijalankan dengan mudah hingga berhasil.
Prioritas Perbaikan: Menengah. Meskipun penting, fokus utama biasanya diletakkan pada celah yang memungkinkan eksekusi kode atau kebocoran data secara langsung seperti XSS dan LFI.