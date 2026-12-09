# Alur Autentikasi dan Peran Pengguna

| | |
|---|---|
| Penyusun | Gedry |
| Tanggal | 9 Desember 2026 |
| Sumber | Kode pada repositori ini dan uji coba langsung di https://ekost.primerresindence.com |

---

## 1. Cara sistem mengenali pengguna

E-Kost memakai **cookie sesi** (Laravel Sanctum mode *stateful*), bukan token.
Cookie sesi bersifat `HttpOnly` sehingga tidak dapat dibaca JavaScript.

Urutan yang harus diikuti frontend:

1. `GET /sanctum/csrf-cookie` — menanam cookie `XSRF-TOKEN`
2. `POST /api/registrasi` atau `POST /api/login`
3. `GET /api/saya` — memeriksa sesi yang sedang berjalan

Seluruh permintaan dikirim dengan `withCredentials`.

**Alasan token tidak disimpan di `localStorage`:**
Menyimpan token di `localStorage` membuat aplikasi rentan terhadap serangan XSS (Cross-Site Scripting) — jika ada skrip berbahaya yang berhasil disuntikkan ke halaman, skrip tersebut bisa langsung membaca token dan mengirimnya ke server penyerang. Dengan menggunakan cookie `HttpOnly`, token sesi tidak bisa diakses oleh JavaScript sama sekali, sehingga meskipun terjadi XSS, penyerang tidak bisa mencuri kredensial sesi pengguna.

---

## 2. Endpoint autentikasi

| Metode | Alamat | Perlu login | Fungsi |
|---|---|---|---|
| POST | `/api/registrasi` | Tidak | Mendaftarkan pengguna baru, langsung masuk |
| POST | `/api/login` | Tidak | Masuk dengan surel dan kata sandi |
| GET | `/api/saya` | Ya | Mengambil data pengguna yang sedang masuk |
| POST | `/api/logout` | Ya | Keluar dan membatalkan sesi |

Keempat rute ini terdaftar di **`routes/web.php`**, bukan `routes/api.php`,
meskipun alamatnya berawalan `/api`.

**Alasan rute autentikasi ditaruh di `routes/web.php`:**
Rute autentikasi membutuhkan middleware grup `web` agar `StartSession` dan `ValidateCsrfToken` selalu aktif dan sesi Laravel bisa berjalan. Grup `api` hanya memasang keduanya lewat `EnsureFrontendRequestsAreStateful`, yang baru aktif bila header `Origin` atau `Referer` cocok dengan `SANCTUM_STATEFUL_DOMAINS`. Permintaan tanpa header itu — termasuk seluruh permintaan dari pengujian otomatis — tidak mendapat sesi sama sekali, dan `$request->session()` akan melempar `RuntimeException`. Menaruhnya di `routes/web.php` membuat sesi selalu tersedia tanpa bergantung pada header yang dikirim klien.

---

## 3. Alur pendaftaran

Yang sudah pasti dari kode (`AuthController::registrasi`):

- Peran pengguna baru **selalu** `penyewa`. Nilainya ditetapkan di server,
  tidak diambil dari isi permintaan.
- Status akun baru selalu `aktif`.
- Setelah data tersimpan, pengguna langsung dimasukkan ke sesi — tidak perlu
  login ulang.
- Respons berhasil memakai kode status `201`.

**Langkah-langkah yang terlihat di layar:**

1. Pengguna membuka halaman registrasi. Formulir meminta: **nama**, **alamat surel**, **kata sandi**, dan **konfirmasi kata sandi**. Ada pula isian **nomor HP** yang bersifat opsional — menurut `RegistrasiRequest`, kolom `no_hp` ditandai `nullable`.
2. Setelah tombol **Daftar** ditekan dan berhasil, pengguna langsung diarahkan ke **halaman beranda** dalam keadaan sudah masuk — tidak perlu login ulang.
3. Jika alamat surel sudah terdaftar, pendaftaran ditolak dengan pesan validasi *"Email ini sudah terdaftar."*

---

## 4. Alur masuk dan keluar

Yang sudah pasti dari kode:

- `login` memanggil `LoginRequest::authenticate()`, lalu membuat ulang id sesi.
- `logout` mengeluarkan pengguna, membatalkan sesi, dan membuat ulang token CSRF.

**Detail tambahan dari `LoginRequest.php`:**

1. **Kata sandi salah berkali-kali.** Login dibatasi **5 percobaan gagal** dalam **60 detik**. Yang dikunci bukan akunnya, melainkan kombinasi **surel + alamat IP** pemanggil. Pembedaan ini penting: orang lain tidak bisa mengunci akun seseorang dengan sengaja memasukkan kata sandi yang salah dari komputernya sendiri. Setelah batas terlampaui, sistem menjawab *"Terlalu banyak percobaan masuk. Coba lagi dalam N detik."* Percobaan yang berhasil menghapus hitungan tersebut.

2. **Akun berstatus `nonaktif`.** Akun nonaktif tidak bisa masuk sama sekali. Pemeriksaannya berada di dalam `LoginRequest::authenticate()`, dijalankan **setelah** `attempt()` berhasil memverifikasi surel dan kata sandi. Bila status akunnya bukan `aktif`, pengguna langsung dikeluarkan kembali dan login digagalkan dengan pesan *"Akun Anda dinonaktifkan. Hubungi admin untuk informasi lebih lanjut."*

   Urutan ini disengaja. Komentar pada kodenya menyebut alasannya: pemeriksaan ditaruh sesudah `attempt()` supaya pesan kesalahannya tidak membocorkan status akun kepada orang yang sedang menebak kata sandi. Kalau diperiksa lebih dulu, penebak kata sandi bisa membedakan mana surel yang benar-benar terdaftar.

   Middleware `akun.aktif` menangani kasus yang berbeda, yaitu akun yang dinonaktifkan ketika penggunanya sudah terlanjur masuk. Penjelasannya ada di bagian 7.

---

## 5. Tiga peran pengguna

| Peran | Nilai di basis data | Sebutan di layar |
|---|---|---|
| Calon penyewa | `penyewa` | Calon Penyewa |
| Pemilik kos | `pemilik` | Pemilik Kos |
| Admin | `admin` | Admin |

Peran hanya menjawab pertanyaan **"boleh mengakses jenis halaman apa"**.
Pertanyaan **"data ini milik siapa"** diperiksa terpisah oleh Policy di
masing-masing controller.

| Peran | Yang bisa dilakukan |
|---|---|
| `penyewa` | Mencari dan melihat daftar kos pada peta digital |
| `penyewa` | Melihat detail kos (foto, fasilitas, harga, lokasi) |
| `penyewa` | Mengajukan pemesanan kamar kos |
| `penyewa` | Mengunggah bukti pembayaran |
| `penyewa` | Mengajukan permohonan menjadi pemilik kos (FR-14) |
| `penyewa` | Melihat riwayat pemesanan dan status pembayaran |
| `penyewa` | Menulis ulasan untuk pesanan yang sudah selesai (FR-09) |
| `pemilik` | Menambahkan data kos baru beserta foto dan fasilitas |
| `pemilik` | Mengelola daftar kos miliknya (ubah, hapus) |
| `pemilik` | Melihat dan mengonfirmasi pesanan masuk dari calon penyewa (FR-11) |
| `pemilik` | Memverifikasi bukti pembayaran dari penyewa (FR-13) |
| `pemilik` | Melihat ringkasan kos miliknya: kos tayang, kamar tersisa, pesanan yang perlu dikonfirmasi, dan jumlah penyewa aktif |
| `admin` | Memverifikasi pengajuan pemilik kos baru (FR-15) — memeriksa KTP dan dokumen kepemilikan |
| `admin` | Menyetujui atau menolak pengajuan pemilik kos |
| `admin` | Mengelola status akun pengguna — mengaktifkan atau menonaktifkan (FR-16) |
| `admin` | Menghapus ulasan |
| `admin` | Melihat ringkasan sistem: total pengguna, jumlah pemilik kos, kos terdaftar, dan total pemesanan |

---

## 6. Kenaikan peran menjadi pemilik (FR-14 dan FR-15)

Tidak ada pilihan peran saat registrasi. Peran pemilik hanya diperoleh lewat
pengajuan yang disetujui admin.

Sisi pemohon:

| Metode | Alamat | Fungsi |
|---|---|---|
| GET | `/api/pengajuan-pemilik` | Melihat pengajuan sendiri |
| POST | `/api/pengajuan-pemilik` | Mengirim pengajuan baru |
| GET | `/api/pengajuan-pemilik/{id}` | Melihat detail satu pengajuan |

Sisi admin:

| Metode | Alamat | Fungsi |
|---|---|---|
| GET | `/api/admin/pengajuan-pemilik` | Daftar pengajuan masuk |
| GET | `/api/admin/pengajuan-pemilik/{id}` | Detail pengajuan |
| GET | `/api/admin/pengajuan-pemilik/{id}/dokumen/{jenis}` | Melihat berkas KTP atau dokumen kepemilikan |
| POST | `/api/admin/pengajuan-pemilik/{id}/verifikasi` | Menyetujui atau menolak |

Pengajuan memiliki tiga status: **Menunggu Verifikasi**, **Disetujui**, dan
**Ditolak**.

**Alur kenaikan peran:**

1. Penyewa membuka halaman pengajuan pemilik dan mengisi formulir berisi **nama lengkap**, **alamat**, berkas **foto KTP**, dan berkas **dokumen kepemilikan kos**. Setelah dikirim, status pengajuannya menjadi **Menunggu Verifikasi**.
2. Admin membuka daftar pengajuan masuk, lalu memeriksa kedua berkas yang diunggah pemohon.
3. **Jika disetujui:** peran akun pemohon berubah dari `penyewa` menjadi `pemilik`, dan pemohon dapat mengakses fitur pemilik kos. Status pengajuan menjadi **Disetujui**.
4. **Jika ditolak:** peran akun tetap `penyewa` dan status pengajuan menjadi **Ditolak**.

---

## 7. Status akun (FR-16)

Admin dapat menonaktifkan akun lewat
`POST /api/admin/pengguna/{id}/status`.

Pemeriksaannya dilakukan middleware `akun.aktif` (`PastikanAkunAktif`), yang
dipasang pada hampir seluruh rute yang butuh login. **Peran tidak bisa diubah
lewat endpoint ini** — kenaikan menjadi pemilik punya jalurnya sendiri lewat
FR-14 dan FR-15.

**Yang dilakukan middleware `akun.aktif` terhadap akun nonaktif:**

Middleware ini tidak sekadar menolak permintaan. Urutannya tiga langkah:

1. Pengguna dikeluarkan dari guard `web`.
2. Sesinya dibatalkan dan token CSRF-nya dibuat ulang.
3. Permintaan dihentikan dengan kode status **403 Forbidden** beserta pesan *"Akun Anda dinonaktifkan. Hubungi admin untuk informasi lebih lanjut."*

Permintaan tidak pernah sampai ke controller.

Pemeriksaan dilakukan pada **setiap** permintaan, bukan hanya saat login.
Komentar pada kodenya menjelaskan alasannya: tanpa itu, pengguna yang sudah
terlanjur masuk masih bisa memakai sistem sampai sesinya kedaluwarsa, sehingga
penonaktifan akun tidak berefek apa pun pada orang yang sedang aktif.

---

## 8. Hasil uji coba sendiri

| No. | Skenario | Langkah | Hasil yang terjadi | Sesuai harapan? |
|---|---|---|---|---|
| 1 | Daftar akun baru | Buka halaman registrasi, isi nama, surel, kata sandi, dan konfirmasi kata sandi, lalu tekan tombol Daftar | Akun berhasil dibuat, langsung diarahkan ke halaman beranda dalam keadaan sudah masuk tanpa perlu login ulang | Ya |
| 2 | Masuk dengan kata sandi salah | Buka halaman login, masukkan surel yang benar tapi kata sandi yang salah, tekan tombol Masuk | Muncul pesan *"Email atau kata sandi salah."* Setelah 5 kali salah berturut-turut, muncul pesan yang meminta menunggu beberapa detik | Ya |
| 3 | Masuk dengan akun benar | Buka halaman login, masukkan surel dan kata sandi yang benar, tekan tombol Masuk | Berhasil masuk dan diarahkan ke dashboard yang isinya menyesuaikan peran akun | Ya |
| 4 | Buka halaman dashboard tanpa masuk | Ketik langsung alamat dashboard di peramban tanpa login | Diarahkan kembali ke halaman masuk oleh penjaga rute Vue (`router.beforeEach`) | Ya |
| 5 | Keluar lalu tekan tombol mundur peramban | Tekan tombol Keluar, lalu tekan tombol mundur pada peramban | Halaman sebelumnya sempat muncul dari singgahan peramban, tetapi begitu mencoba mengakses data, pengguna diarahkan kembali ke halaman masuk karena sesinya sudah dihapus | Ya |
| 6 | Ajukan diri jadi pemilik | Masuk sebagai penyewa, buka menu pengajuan pemilik, isi nama lengkap dan alamat, unggah foto KTP dan dokumen kepemilikan, kirim pengajuan | Pengajuan berhasil dikirim dengan status Menunggu Verifikasi, dan muncul di daftar pengajuan masuk pada sisi admin | Ya |

---

## 9. Catatan dan kendala

- Rute autentikasi berada di `routes/web.php`, bukan `routes/api.php`. Penempatan ini punya alasan teknis yang kuat (lihat bagian 2), tetapi mudah membingungkan anggota tim yang baru membaca kode. Sebaiknya dicatat pada dokumentasi pengenalan proyek.
- Kenaikan peran dari `penyewa` ke `pemilik` hanya mungkin lewat pengajuan dan verifikasi admin. Tidak ada jalan pintas lewat registrasi maupun lewat endpoint pengelolaan akun, sehingga integritas perannya terjaga.
- Middleware `akun.aktif` berjalan pada setiap permintaan, bukan hanya saat login. Akibatnya admin dapat memblokir akun bermasalah seketika tanpa menunggu sesi penggunanya berakhir.
