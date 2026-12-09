# Dokumentasi Halaman Publik

| | |
|---|---|
| Penyusun | Juwita |
| Tanggal | 09 Desember 2026 |
| Sumber | https://ekost.primerresindence.com dan daftar rute pada `resources/js/router/index.js` |

Dokumen ini berisi hasil pengamatan terhadap halaman publik aplikasi E-Kost yang dapat diakses tanpa harus masuk ke akun. Hasil pengamatan ini digunakan untuk melihat tampilan aplikasi saat ini dan membandingkannya dengan rancangan UI/UX yang terdapat dalam dokumen SDD.

## 1. Daftar Halaman

Berikut merupakan halaman publik yang diamati pada aplikasi E-Kost beserta tampilan dan informasi yang tersedia di dalamnya.

| Halaman | Alamat | Isi Halaman |
|---|---|---|
| Beranda | `https://ekost.primerresindence.com/` | Halaman Beranda menampilkan bilah navigasi atas yang berisi menu `Cari Kos`, logo `E-Kost`, serta tombol `Masuk` dan `Daftar`. Bagian utama menampilkan banner berjudul *"Kos di sekitar kampus"* dengan pilihan tipe kos (`Semua`, `Putra`, `Putri`, `Campur`) dan radius pencarian (`500 m`, `1 km`, `2 km`, `5 km`). Di bawahnya terdapat kolom pencarian nama kos atau nama jalan, pengisian harga minimum dan maksimum, tombol `Cari kos`, serta pengaturan radius pencarian. Tersedia juga beberapa pilihan filter fasilitas, seperti Kasur, Lemari, Meja Belajar, Dapur Bersama, Parkir Motor, Air Panas, Laundry, WiFi, Kamar Mandi Dalam, dan AC. Hasil pencarian ditampilkan dalam bentuk daftar kartu kos yang berisi foto atau gambar pengganti, tipe kos, jarak ke kampus, nama kos, lokasi, harga sewa per bulan, dan jumlah kamar kosong. Di sisi kanan terdapat peta interaktif yang menampilkan lokasi kos, lingkaran radius pencarian, dan penanda harga. |
| Detail kos | `/kos/{id}` | Halaman Detail Kos menampilkan tautan `Kembali ke pencarian`, nama dan lokasi kos, label tipe kos, ketersediaan kamar, serta foto utama kos. Pada bagian informasi terdapat deskripsi kos, daftar fasilitas, jarak dari kampus berdasarkan garis lurus dan jalur jalan, serta peta lokasi yang interaktif. Di sisi kanan terdapat kartu pemesanan yang berisi harga sewa per bulan, pilihan tanggal `Mulai sewa`, pilihan `Durasi` sewa, rincian total biaya, dan tombol `Ajukan pesanan`. Terdapat juga keterangan bahwa pembayaran dilakukan dengan transfer langsung kepada pemilik kos. Pada bagian bawah halaman tersedia bagian `Ulasan penyewa` yang menampilkan rating dan ulasan dari penyewa. |
| Masuk | `/masuk` | Halaman Masuk menampilkan bilah navigasi atas, tautan `Kembali ke beranda`, dan logo `E-Kost`. Bagian utama menggunakan tampilan dua kolom. Sisi kiri berisi formulir masuk dengan keterangan *"Lanjutkan pencarian kos Anda"*, kolom `Email`, `Kata sandi`, dan tombol `MASUK`. Sisi kanan menampilkan tulisan *"Baru di E-Kost?"* serta tombol `DAFTAR` untuk menuju halaman pendaftaran akun. |
| Daftar | `/daftar` | Halaman Daftar menampilkan bilah navigasi atas, tautan `Kembali ke beranda`, dan logo `E-Kost`. Bagian utama juga menggunakan tampilan dua kolom. Sisi kiri berisi keterangan *"Sudah punya akun?"* dan tombol `MASUK`. Sisi kanan menampilkan formulir *"Buat akun"* dengan keterangan bahwa semua akun baru otomatis terdaftar sebagai calon penyewa. Formulir menyediakan lima kolom, yaitu `Nama lengkap`, `Email`, `Nomor HP (opsional)`, `Kata sandi`, dan `Ulangi kata sandi`. Kolom Nomor HP dapat dikosongkan, sedangkan kolom lainnya wajib diisi. Di bagian bawah formulir terdapat tombol `DAFTAR`. |
| Halaman tidak ditemukan | Alamat yang tidak dikenali (`/halaman-salah`) | Halaman ini menampilkan bilah navigasi atas dan footer seperti halaman lainnya. Pada bagian tengah terdapat kode error `404`, judul *"Halaman tidak ditemukan"*, serta keterangan *"Alamat yang Anda buka tidak ada atau sudah dipindahkan."* Tersedia juga tombol `Kembali ke beranda` untuk mengarahkan pengguna ke halaman utama. |

## 2. Pembatasan Akses

Berdasarkan pengaturan rute pada `router.beforeEach`, terdapat tiga aturan pembatasan akses pada aplikasi, yaitu:

1. Halaman dengan tanda `perluMasuk` hanya dapat dibuka oleh pengguna yang sudah masuk ke akun. Jika pengguna belum masuk, sistem akan mengarahkannya ke halaman Masuk.
2. Halaman dengan tanda `tamuSaja` hanya dapat dibuka oleh pengunjung yang belum masuk ke akun. Aturan ini diterapkan pada halaman Masuk dan Daftar. Jika pengguna sudah masuk, sistem akan mengarahkannya kembali ke Beranda.
3. Halaman dengan tanda `peran` hanya dapat diakses oleh pengguna yang memiliki peran sesuai dengan ketentuan pada halaman tersebut.

## 3. Perbedaan dengan Mockup SDD

Bagian ini membandingkan rancangan antarmuka pada bab UI/UX dokumen SDD dengan tampilan aplikasi E-Kost yang sudah diterapkan saat ini. Dari hasil pengamatan, terdapat beberapa perbedaan antara rancangan awal dan tampilan aplikasi.

| No. | Bagian | Rancangan di SDD | Tampilan Sekarang |
|---|---|---|---|
| 1 | Beranda dan pencarian kos | Pada mockup SDD, bagian navigasi atas menampilkan menu `Beranda`, `Cari Kos`, `Tentang Kami`, `Bantuan`, `Masuk`, dan `Daftar`. Halaman tidak menggunakan banner utama. Filter pencarian terdiri dari pengaturan rentang harga bulanan, enam pilihan fasilitas dalam bentuk kotak centang, dan pilihan tipe kos. Peta ditampilkan di sisi kanan dengan tombol pilihan tampilan `Peta Jalan` dan `Satelit`, serta tombol `Lokasi Saya`. | Pada aplikasi saat ini, navigasi atas lebih sederhana, yaitu menu `Cari Kos`, logo `E-Kost`, `Masuk`, dan `Daftar`. Halaman diawali dengan banner *"Kos di sekitar kampus"* yang berisi pilihan tipe kos dan radius pencarian. Terdapat kolom pencarian nama kos atau jalan, input harga minimum dan maksimum, pengaturan radius, serta sepuluh pilihan filter fasilitas. Peta interaktif menggunakan Leaflet dan OpenStreetMap, tetapi tidak menyediakan tombol untuk mengganti tampilan ke mode satelit. |
| 2 | Detail kos | Mockup SDD menampilkan tombol `Bagikan` dan `Favorit`, beberapa foto kos dalam bentuk kolase, serta tombol `Lihat Semua Foto`. Selain itu, terdapat bagian `Sekilas Info Kamar` yang berisi ukuran kamar, tipe listrik, sumber air, dan kapasitas maksimal. Rancangan juga menyediakan pilihan harga sewa tahunan dan pemilihan nomor kamar tertentu, seperti No. 03 dan No. 07. | Pada aplikasi saat ini, halaman menampilkan tautan `Kembali ke pencarian`, satu foto utama kos, deskripsi, daftar fasilitas, jarak dari kampus berdasarkan garis lurus dan jalur jalan, serta peta lokasi. Informasi ulasan penyewa juga tersedia. Untuk pemesanan, pengguna dapat memilih tanggal `Mulai sewa` dan `Durasi`, melihat total biaya, lalu menekan tombol `Ajukan pesanan`. Namun, belum terdapat tombol `Bagikan` dan `Favorit`, kolase beberapa foto, maupun pilihan nomor kamar secara khusus. |
| 3 | Halaman masuk | Pada mockup SDD, halaman masuk menggunakan tata letak satu kolom di bagian tengah. Kolom email dapat diisi menggunakan email atau nomor telepon. Terdapat ikon untuk menampilkan kata sandi, kotak centang `Ingat saya`, tautan `Lupa password?`, tombol `Masuk Sekarang`, dan pilihan masuk menggunakan `Akun Google`. | Pada aplikasi saat ini, halaman masuk menggunakan tampilan dua kolom. Formulir berada di sisi kiri, sedangkan ajakan untuk membuat akun baru berada di sisi kanan. Formulir hanya menyediakan kolom `Email`, `Kata sandi`, dan tombol `MASUK`. Belum terdapat pilihan masuk menggunakan nomor telepon, fitur `Ingat saya`, tautan `Lupa password?`, maupun pilihan masuk menggunakan Akun Google. |
| 4 | Halaman daftar | Mockup SDD menampilkan formulir pendaftaran dengan tata letak satu kolom di bagian tengah. Formulir berisi Nama Lengkap, Alamat Email, Nomor Telepon/WhatsApp, Password, dan Konfirmasi Password. Selain itu, terdapat kotak centang persetujuan syarat dan ketentuan serta tombol `Daftar Akun Penyewa`. Pada rancangan juga dijelaskan bahwa pengguna dapat memilih peran sebagai Calon Penyewa atau Pemilik Kos sejak awal pendaftaran. | Pada aplikasi saat ini, halaman daftar menggunakan tampilan dua kolom. Sisi kiri berisi tautan untuk pengguna yang sudah memiliki akun, sedangkan sisi kanan berisi formulir `Buat akun`. Formulir menyediakan kolom Nama Lengkap, Email, Nomor HP (opsional), Kata sandi, dan Ulangi kata sandi. Tidak terdapat kotak centang persetujuan syarat dan ketentuan maupun pilihan peran saat pendaftaran. Semua akun baru otomatis terdaftar sebagai calon penyewa. |

## 4. Catatan

Berdasarkan hasil pengamatan dan perbandingan antara mockup SDD dengan tampilan aplikasi saat ini, terdapat beberapa hal yang perlu diperhatikan dalam revisi bab UI/UX, yaitu:

1. Tangkapan layar dan penjelasan pada Bab IV (UI/UX Design) dokumen SDD perlu diperbarui agar sesuai dengan tampilan aplikasi saat ini, terutama pada halaman Beranda, Detail Kos, Masuk, dan Daftar.
2. Beberapa fitur yang terdapat pada mockup SDD belum ditemukan pada aplikasi saat ini, seperti login menggunakan Akun Google, fitur `Ingat saya`, tautan `Lupa password?`, tombol `Favorit` dan `Bagikan`, kolase beberapa foto kos, mode peta satelit, serta pemilihan nomor kamar secara khusus. Hal ini perlu diperhatikan agar isi dokumen SDD sesuai dengan fitur yang sudah diterapkan.
3. Penjelasan mengenai proses pendaftaran pada dokumen SDD perlu disesuaikan karena pengguna tidak memilih peran saat membuat akun. Selain itu, halaman tidak ditemukan (`404`) juga dapat ditambahkan sebagai bagian dari dokumentasi antarmuka.
