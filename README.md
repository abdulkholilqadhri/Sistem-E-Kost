# E-Kost

Aplikasi web pencarian dan pengelolaan kos berbasis lokasi di sekitar kampus.
Proyek Kelompok 4, mata kuliah Proyek Perangkat Lunak, Program Studi
Informatika, Universitas Sulawesi Barat.

**Aplikasi daring:** https://ekost.primerresindence.com

## Fitur

- Pencarian kos dengan peta dan penyaring fasilitas
- Rute dari kampus ke lokasi kos
- Pemesanan kamar dan unggah bukti pembayaran
- Verifikasi pembayaran oleh pemilik kos
- Ulasan dan rating dari penyewa
- Pengajuan menjadi pemilik kos, diverifikasi admin
- Pengelolaan akun pengguna oleh admin

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Autentikasi | Laravel Sanctum (cookie sesi) |
| Frontend | Vue 3, Vue Router, Pinia, PrimeVue 4 |
| Gaya | Tailwind CSS 4 |
| Peta | Leaflet, OpenStreetMap |
| Basis data | MySQL (produksi), SQLite (pengembangan) |

## Menjalankan di komputer sendiri

Butuh PHP 8.3+, Composer, Node.js 22, dan Git.

```bash
git clone https://github.com/abdulkholilqadhri/Sistem-E-Kost.git
cd Sistem-E-Kost
composer setup
php artisan serve
```

Buka http://localhost:8000.

Kalau dijalankan pada alamat selain `localhost`, tambahkan baris ini ke `.env`:

```
SANCTUM_STATEFUL_DOMAINS=alamat-yang-dipakai:8000
```

Tanpa baris itu setiap permintaan dijawab `Unauthenticated.` meskipun sudah
berhasil masuk.

## Menjalankan lewat GitHub Codespaces

Tanpa memasang apa pun: tombol hijau **Code** → tab **Codespaces** →
**Create codespace on main**. Tunggu selesai, lalu jalankan `php artisan serve`.

## Pengujian

```bash
php artisan test
```

## Akun demo

`penyewa@ekost.test`, `pemilik@ekost.test`, `admin@ekost.test`.
Kata sandinya tanyakan ke ketua kelompok.

## Status proyek

Aplikasi sudah diterapkan dan dapat diakses publik pada alamat di atas.
Pengembangan modul inti selesai; dokumentasi pendukung sedang disusun.

## Dokumentasi

| Dokumen | Berkas | Penyusun |
|---|---|---|
| Alur autentikasi dan peran pengguna | `docs/alur-autentikasi.md` | Gedry |
| Halaman publik aplikasi | `docs/antarmuka.md` | Juwita |
| Matriks keterunutan dan pengukuran NFR | `docs/keterunutan.md` | Yusri |
| Panduan pengguna | `docs/panduan-pengguna.md` | Mila |

## Tim pengembang

| Nama | NIM |
|---|---|
| Abdul Kholil Qadhri | D0223538 |
| Gedry | D0223504 |
| Aprilia Sandaratu | D0223344 |
| Juwita | D0223339 |
| Yusri | D0223034 |
| Mila | D0223342 |
| Himki | D0223346 |

## Atribusi peta

Data peta dari OpenStreetMap, dilisensikan di bawah
[Open Database License](https://www.openstreetmap.org/copyright).
Keterangan atribusi pada halaman peta tidak boleh dihapus.
