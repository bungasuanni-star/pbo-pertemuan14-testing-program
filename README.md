# Testing Program — Pemrograman Berbasis Objek (Pertemuan 14)

Praktik pengujian program (testing) berbahasa PHP pada class `Produk`:
validasi kode produk, nama, kategori, dan stok diuji dengan assertion
manual serta test case TC-01 sampai TC-12.

- **Nama:** Khalilurrahman
- **NPM:** 2514370150
- **Mata Kuliah:** Pemrograman Berbasis Objek

## Aturan Validasi Class Produk

- Kode produk berformat `PRD` diikuti tepat 3 digit angka (contoh `PRD001`).
- Nama produk tidak boleh kosong (spasi tepi dihapus dengan `trim()`).
- Kategori produk tidak boleh kosong (spasi tepi dihapus dengan `trim()`).
- Stok berada pada rentang 0 sampai 1000.

Data yang tidak valid ditolak dengan `InvalidArgumentException`.
Pemetaan konsepnya: format kode produk untuk kelas ekuivalensi, rentang
stok 0-1000 untuk analisis nilai batas, nama/kategori kosong untuk
skenario negatif, dan nama dengan spasi tepi untuk memeriksa `trim()`.

## Cara Menjalankan

Pastikan PHP CLI terpasang, lalu dari folder ini jalankan:

```bash
php tes_manual.php
php tes_test_case.php
```

`tes_manual.php` memeriksa getter object produk valid dan skenario
negatif kode tidak valid dengan fungsi assertion `pastikan()`.
`tes_test_case.php` mengeksekusi TC-01 sampai TC-12 dan mencetak hasil
aktual beserta statusnya. Output asli kedua program tersimpan di
`output-tes-manual.txt` dan `output-test-case.txt`.

## Tabel Test Case (Hasil Aktual)

| ID | Skenario | Input | Hasil Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| TC-01 | Kode produk valid | PRD001 | Object berhasil dibuat | Object berhasil dibuat: PRD001 \| Kopi Arabika \| Minuman \| Stok 25 | LULUS |
| TC-02 | Kode kurang digit | PRD01 | Exception ditampilkan | Exception: Kode produk harus berformat PRD diikuti 3 digit angka. | LULUS |
| TC-03 | Kode mengandung huruf di posisi digit | PRD00A | Exception ditampilkan | Exception: Kode produk harus berformat PRD diikuti 3 digit angka. | LULUS |
| TC-04 | Nama produk kosong/spasi | (spasi) | Exception ditampilkan | Exception: Nama produk tidak boleh kosong. | LULUS |
| TC-05 | Kategori produk kosong | (kosong) | Exception ditampilkan | Exception: Kategori produk tidak boleh kosong. | LULUS |
| TC-06 | Stok batas bawah | 0 | Diterima | Diterima, stok = 0 | LULUS |
| TC-07 | Stok batas atas | 1000 | Diterima | Diterima, stok = 1000 | LULUS |
| TC-08 | Stok di bawah batas | -1 | Exception ditampilkan | Exception: Stok harus berada pada rentang 0 sampai 1000. | LULUS |
| TC-09 | Stok di atas batas | 1001 | Exception ditampilkan | Exception: Stok harus berada pada rentang 0 sampai 1000. | LULUS |
| TC-10 | Nama dengan spasi tepi | " Teh Melati " | Nama disimpan tanpa spasi tepi | Nama tersimpan: "Teh Melati" | LULUS |
| TC-11 | Kode huruf kecil (tambahan) | prd001 | Exception ditampilkan | Exception: Kode produk harus berformat PRD diikuti 3 digit angka. | LULUS |
| TC-12 | Regression: ubah stok, kode tetap valid (tambahan) | stok 25 -> 30 | Stok berubah, kode tetap PRD001 | Stok = 30, kode = PRD001 | LULUS |

Ringkasan: **12 dari 12 test case LULUS, 0 GAGAL.** TC-11 dan TC-12
adalah skenario berisiko tambahan di luar TC-01 sampai TC-10.

## Live Web

GitHub Pages hanya menyajikan file statis dan tidak menjalankan PHP
di server, jadi `index.html` memuat interpreter PHP asli versi
WebAssembly (@php-wasm/web) di browser pengunjung, lalu menjalankan
`index.php` yang sama persis dengan yang ada di repo ini. Form dan
tombol test case diproses oleh kode PHP tersebut, bukan port
JavaScript. `index.php` juga bisa dijalankan apa adanya di
XAMPP/hosting PHP.

## Isi Repo

- `Produk.php` — class Produk dengan validasi pada setter.
- `tes_manual.php` — pengujian manual dengan assertion.
- `tes_test_case.php` — pengujian otomatis TC-01 sampai TC-12.
- `index.php` — versi full PHP (form + test case dijalankan server PHP, misalnya XAMPP/hosting PHP).
- `index.html` — pemuat live web GitHub Pages yang menjalankan `index.php` dengan PHP WebAssembly di browser.
- `output-tes-manual.txt`, `output-test-case.txt` — output asli program PHP.
