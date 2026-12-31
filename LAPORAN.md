# Laporan Praktikum — Testing Program (Pertemuan 14)

Nama: Khalilurrahman

NPM: 2514370150

Mata Kuliah: Pemrograman Berbasis Objek

Dosen Pengampu: Hardiansyah Putra, S.T., M.Kom.


## I. Pendahuluan

Testing program adalah kegiatan terencana untuk mengevaluasi apakah perangkat lunak memenuhi kebutuhan dan untuk menemukan cacat di dalamnya. Testing berbeda dari debugging: testing memeriksa kesesuaian perilaku program dengan kebutuhan, sedangkan debugging menelusuri penyebab masalah yang ditemukan lalu memperbaikinya. Keduanya saling melengkapi dalam siklus perbaikan, yaitu tes, analisis kegagalan, perbaikan kode, lalu pengujian ulang, karena setiap perubahan kode harus diikuti pengujian ulang agar kesalahan lama tidak muncul kembali.

Pada praktikum Pertemuan 14 mata kuliah Pemrograman Berbasis Objek ini, pengujian diterapkan pada class Produk berbahasa PHP. Class tersebut memiliki aturan validasi yang jelas: kode produk berformat PRD diikuti 3 digit angka, nama dan kategori produk tidak boleh kosong, serta stok berada pada rentang 0 sampai 1000. Data yang tidak valid ditolak dengan melempar InvalidArgumentException. Praktikum dilakukan dengan menyusun test case TC-01 sampai TC-10 dari materi, menambah dua skenario berisiko, menjalankan pengujian manual dengan assertion, dan mencatat hasil aktual beserta statusnya secara jujur.

Pemetaan konsep pengujian pada praktik ini adalah sebagai berikut: format kode produk dipakai untuk kelas ekuivalensi, rentang stok 0 sampai 1000 dipakai untuk analisis nilai batas, nama dan kategori kosong dipakai untuk skenario negatif, dan nama dengan spasi tepi dipakai untuk memeriksa perilaku trim(). Dengan pemetaan ini, seluruh teknik menentukan data uji pada materi dapat dipraktikkan pada satu class Produk.


## II. Tujuan

- Memahami pengertian dan tujuan testing serta perbedaannya dengan debugging.
- Memahami prinsip dasar pengujian dan jenis-jenis pengujian yang relevan pada program berbasis objek.
- Menentukan data uji dengan kelas ekuivalensi, analisis nilai batas, serta skenario positif dan negatif.
- Menerapkan validasi data pada class Produk menggunakan enkapsulasi, setter, getter, dan InvalidArgumentException.
- Menyusun dan menjalankan test case secara sistematis, lalu mencatat hasil aktual dan status lulus atau gagal.
- Menjawab soal evaluasi mengenai testing, regression testing, dan pengaruh enkapsulasi terhadap cara menguji property.

## III. Dasar Teori


### A. Pengertian dan Tujuan Testing

Testing adalah kegiatan terencana untuk mengevaluasi apakah perangkat lunak memenuhi kebutuhan dan menemukan cacat. Tujuannya adalah memeriksa kesesuaian fungsi dengan kebutuhan, menemukan kesalahan logika, validasi, hitungan, dan interaksi object, mencegah regresi yaitu kesalahan lama muncul lagi setelah kode berubah, serta menyediakan bukti terstruktur bahwa skenario telah diperiksa. Debugging adalah kegiatan berikutnya, yaitu menelusuri penyebab masalah yang ditemukan oleh testing lalu memperbaikinya.


### B. Prinsip Dasar Pengujian

Prinsip pertama, testing menunjukkan adanya cacat, bukan membuktikan ketiadaan seluruh cacat, sehingga lulus semua tes tidak berarti program pasti bebas cacat. Pengujian harus mencakup skenario normal, nilai batas, dan skenario negatif. Karena menguji semua kombinasi input tidak realistis, skenario dipilih berdasarkan risiko, dimulai dari kebutuhan dan kriteria penerimaan yang jelas. Hasil pengujian juga harus dapat diulang dengan data dan langkah yang sama, dan pengujian selalu diperbarui ketika kebutuhan atau kode berubah.


### C. Jenis Pengujian yang Relevan

Unit testing menguji satu unit terkecil, biasanya method atau class secara terisolasi, misalnya setKode() menerima kode produk valid dan menolak format yang salah. Integration testing menguji interaksi antar-class atau komponen, misalnya object Produk yang terhubung dengan object Kategori sehingga nama kategori tampil benar. System testing menguji alur sistem secara keseluruhan, misalnya tambah, tampilkan, ubah, dan hapus data produk. Acceptance testing memeriksa kesesuaian fitur dengan kebutuhan pengguna, misalnya petugas gudang dapat mencari produk dengan kode produk sesuai kriteria. Regression testing memastikan fungsi lama tetap benar setelah perubahan, misalnya perubahan validasi stok tidak merusak pengujian kode produk. Praktikum ini berfokus pada unit testing class Produk, dilengkapi satu skenario regression sederhana.


### D. Teknik Menentukan Data Uji

Kelas ekuivalensi mengelompokkan input yang berperilaku serupa, contohnya kode produk PRD001 yang valid, kode produk PRD01 yang kurang digit, dan kode produk PRD00A yang mengandung huruf di posisi digit. Analisis nilai batas menguji nilai tepat di sekitar batas; untuk stok 0 sampai 1000, nilai yang diuji adalah -1, 0, 1000, dan 1001. Skenario positif menguji input yang seharusnya diterima, sedangkan skenario negatif menguji input yang seharusnya ditolak. Pemilihan berbasis risiko memprioritaskan fungsi yang berpengaruh besar, seperti validasi kode produk, perhitungan stok, dan perubahan data.


### E. Struktur Test Case

Satu test case memuat ID dan tujuan pengujian, prasyarat atau kondisi awal, data input, langkah pengujian, hasil yang diharapkan, hasil aktual, status lulus atau gagal, serta catatan atau bukti. Status lulus berarti hasil aktual sesuai dengan hasil yang diharapkan. Bila gagal, penyebabnya dicatat dan diinvestigasi; ekspektasi tidak boleh diubah tanpa dasar kebutuhan hanya agar laporan tampak lulus.


### F. Enkapsulasi dan Exception pada Class Produk

Property kode, nama, kategori, dan stok bersifat private sehingga tidak dapat diubah langsung dari luar class. Constructor memanggil setter, sehingga aturan validasi tetap dipakai saat object dibuat. Fungsi trim() menghapus spasi awal dan akhir sebelum nama dan kategori produk divalidasi, preg_match() memeriksa kode produk berformat PRD diikuti tepat tiga digit angka, dan InvalidArgumentException menjadi sinyal bahwa nilai tidak memenuhi aturan. Getter adalah cara terkontrol untuk membaca property. Karena property terenkapsulasi, pengujian dilakukan melalui perilaku publik class, yaitu constructor, setter, getter, dan method tampilkanData().


## IV. Alat dan Bahan

Komputer, PHP CLI (dijalankan dari terminal), dan editor teks. Materi Pertemuan 14 mata kuliah Pemrograman Berbasis Objek digunakan sebagai acuan materi, kode praktikum terbimbing, tabel test case, dan soal evaluasi. Berkas yang dibuat adalah Produk.php, tes_manual.php, dan tes_test_case.php.


## V. Langkah Kerja

- Menyiapkan folder kerja, memastikan PHP berjalan, dan menyimpan berkas Produk.php sesuai praktikum terbimbing.
- Mengidentifikasi kebutuhan pengujian: aturan validasi kode produk, nama, kategori produk, dan stok.
- Menyusun test case TC-01 sampai TC-10 dari materi dan menambah dua skenario berisiko, yaitu kode huruf kecil dan regression perubahan stok.
- Membuat tes_manual.php dengan fungsi bantu pastikan() untuk memeriksa getter dan skenario negatif kode produk tidak valid.
- Membuat tes_test_case.php agar seluruh test case dieksekusi otomatis dan hasil aktual serta statusnya dicetak.
- Menjalankan pemeriksaan sintaks dan kedua program tes, lalu mencatat hasil aktual dengan jujur.
- Menganalisis hasil, menyusun tabel test case, menjawab soal evaluasi, dan menyimpulkan cakupan pengujian.

## VI. Kode Program


### A. Class Produk (Produk.php)

Class Produk menyimpan data produk dengan property private dan memvalidasi setiap nilai melalui setter. Kode produk harus berformat PRD diikuti tepat 3 digit angka, nama dan kategori produk tidak boleh kosong setelah spasi tepinya dihapus, dan stok harus berada pada rentang 0 sampai 1000. Nilai yang tidak memenuhi aturan memicu InvalidArgumentException.


```php
<?php
declare(strict_types=1);

class Produk
{
    private string $kode;
    private string $nama;
    private string $kategori;
    private int $stok;

    public function __construct(string $kode, string $nama, string $kategori, int $stok)
    {
        $this->setKode($kode);
        $this->setNama($nama);
        $this->setKategori($kategori);
        $this->setStok($stok);
    }

    public function setKode(string $kode): void
    {
        if (!preg_match('/^PRD[0-9]{3}$/', $kode)) {
            throw new InvalidArgumentException(
                'Kode produk harus berformat PRD diikuti 3 digit angka.'
            );
        }
        $this->kode = $kode;
    }

    public function setNama(string $nama): void
    {
        $nama = trim($nama);
        if ($nama === '') {
            throw new InvalidArgumentException('Nama produk tidak boleh kosong.');
        }
        $this->nama = $nama;
    }

    public function setKategori(string $kategori): void
    {
        $kategori = trim($kategori);
        if ($kategori === '') {
            throw new InvalidArgumentException('Kategori produk tidak boleh kosong.');
        }
        $this->kategori = $kategori;
    }

    public function setStok(int $stok): void
    {
        if ($stok < 0 || $stok > 1000) {
            throw new InvalidArgumentException(
                'Stok harus berada pada rentang 0 sampai 1000.'
            );
        }
        $this->stok = $stok;
    }

    public function getKode(): string
    {
        return $this->kode;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getKategori(): string
    {
        return $this->kategori;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function tampilkanData(): string
    {
        return "{$this->kode} | {$this->nama} | " .
            "{$this->kategori} | " .
            "Stok {$this->stok}";
    }
}
```


### B. Pengujian Manual dengan Assertion (tes_manual.php)

Program tes_manual.php membuat object produk dengan data valid, memeriksa setiap getter dengan fungsi pastikan(), lalu menguji skenario negatif berupa kode produk mengandung huruf di posisi digit yang harus ditolak. Fungsi pastikan() melempar RuntimeException bila kondisi yang diperiksa tidak terpenuhi, sehingga kegagalan tidak dapat terlewat diam-diam.


```php
<?php
declare(strict_types=1);

require_once 'Produk.php';

function pastikan(bool $kondisi, string $pesan): void
{
    if (!$kondisi) {
        throw new RuntimeException("GAGAL: " . $pesan);
    }
}

// Skenario valid: buat object dengan data benar, lalu periksa tiap getter.
$produk = new Produk("PRD001", "Kopi Arabika", "Minuman", 25);

echo "Data produk: " . $produk->tampilkanData() . "\n";

pastikan($produk->getKode() === "PRD001", "Kode produk harus sesuai.");
echo "LULUS: getKode() mengembalikan \"PRD001\".\n";

pastikan($produk->getNama() === "Kopi Arabika", "Nama produk harus sesuai.");
echo "LULUS: getNama() mengembalikan \"Kopi Arabika\".\n";

pastikan($produk->getKategori() === "Minuman", "Kategori produk harus sesuai.");
echo "LULUS: getKategori() mengembalikan \"Minuman\".\n";

pastikan($produk->getStok() === 25, "Stok harus sesuai.");
echo "LULUS: getStok() mengembalikan 25.\n";

// Skenario negatif: input salah harus memicu exception; bila tidak, tes gagal.
try {
    $produk->setKode("PRD00A");
    throw new RuntimeException(
        "GAGAL: Kode produk tidak valid seharusnya ditolak."
    );
} catch (InvalidArgumentException $e) {
    echo "LULUS: Kode produk tidak valid ditolak. (" . $e->getMessage() . ")\n";
}

echo "LULUS: seluruh pemeriksaan dasar selesai.\n";
```


### C. Pengujian Test Case Otomatis (tes_test_case.php)

Program tes_test_case.php mengeksekusi TC-01 sampai TC-10 dari materi ditambah TC-11 dan TC-12 sebagai skenario berisiko tambahan. Setiap test case mencatat input, hasil yang diharapkan, hasil aktual, dan status lulus atau gagal, kemudian mencetak ringkasan jumlah lulus dan gagal. Pengujian manual seperti ini cocok untuk pengenalan; pada proyek besar, framework seperti PHPUnit digunakan agar tes mudah dikelola, diulang, dan dilaporkan.


```php
<?php
declare(strict_types=1);

require_once 'Produk.php';

/**
 * Menjalankan satu test case dan mencatat hasilnya.
 *
 * Closure $aksi mengembalikan array [bool $lulus, string $aktual].
 * Bila closure melempar InvalidArgumentException, pesan exception
 * dicatat sebagai hasil aktual.
 *
 * @return array{0: bool, 1: string}
 */
function jalankan(callable $aksi): array
{
    try {
        return $aksi();
    } catch (InvalidArgumentException $e) {
        return [false, 'Exception: ' . $e->getMessage()];
    }
}

/** Membuat closure yang mengharapkan InvalidArgumentException. */
function harapkanException(callable $aksi): callable
{
    return function () use ($aksi): array {
        try {
            $aksi();
            return [false, 'Tidak ada exception (input diterima)'];
        } catch (InvalidArgumentException $e) {
            return [true, 'Exception: ' . $e->getMessage()];
        }
    };
}

$daftarTes = [
    ['TC-01', 'Kode produk valid', 'PRD001', 'Object berhasil dibuat',
        fn(): array => [true, 'Object berhasil dibuat: '
            . (new Produk('PRD001', 'Kopi Arabika', 'Minuman', 25))->tampilkanData()]],
    ['TC-02', 'Kode kurang digit', 'PRD01', 'Exception ditampilkan',
        harapkanException(fn() => new Produk('PRD01', 'Kopi Arabika', 'Minuman', 25))],
    ['TC-03', 'Kode mengandung huruf di posisi digit', 'PRD00A', 'Exception ditampilkan',
        harapkanException(fn() => new Produk('PRD00A', 'Kopi Arabika', 'Minuman', 25))],
    ['TC-04', 'Nama produk kosong/spasi', '(spasi)', 'Exception ditampilkan',
        harapkanException(fn() => new Produk('PRD001', '   ', 'Minuman', 25))],
    ['TC-05', 'Kategori produk kosong', '(kosong)', 'Exception ditampilkan',
        harapkanException(fn() => new Produk('PRD001', 'Kopi Arabika', '', 25))],
    ['TC-06', 'Stok batas bawah', '0', 'Diterima',
        function (): array {
            $p = new Produk('PRD001', 'Kopi Arabika', 'Minuman', 0);
            return [$p->getStok() === 0, 'Diterima, stok = ' . $p->getStok()];
        }],
    ['TC-07', 'Stok batas atas', '1000', 'Diterima',
        function (): array {
            $p = new Produk('PRD001', 'Kopi Arabika', 'Minuman', 1000);
            return [$p->getStok() === 1000, 'Diterima, stok = ' . $p->getStok()];
        }],
    ['TC-08', 'Stok di bawah batas', '-1', 'Exception ditampilkan',
        harapkanException(fn() => new Produk('PRD001', 'Kopi Arabika', 'Minuman', -1))],
    ['TC-09', 'Stok di atas batas', '1001', 'Exception ditampilkan',
        harapkanException(fn() => new Produk('PRD001', 'Kopi Arabika', 'Minuman', 1001))],
    ['TC-10', 'Nama dengan spasi tepi', '" Teh Melati "',
        'Nama disimpan tanpa spasi tepi',
        function (): array {
            $p = new Produk('PRD002', ' Teh Melati ', 'Minuman', 40);
            return [$p->getNama() === 'Teh Melati',
                'Nama tersimpan: "' . $p->getNama() . '"'];
        }],
    // Skenario berisiko tambahan di luar TC-01 s.d. TC-10.
    ['TC-11', 'Kode huruf kecil (tambahan)', 'prd001', 'Exception ditampilkan',
        harapkanException(fn() => new Produk('prd001', 'Kopi Arabika', 'Minuman', 25))],
    ['TC-12', 'Regression: ubah stok, kode tetap valid (tambahan)',
        'stok 25 -> 30', 'Stok berubah, kode tetap PRD001',
        function (): array {
            $p = new Produk('PRD001', 'Kopi Arabika', 'Minuman', 25);
            $p->setStok(30);
            $lulus = $p->getStok() === 30 && $p->getKode() === 'PRD001';
            return [$lulus, 'Stok = ' . $p->getStok() . ', kode = ' . $p->getKode()];
        }],
];

echo "Hasil Pengujian Class Produk (Pertemuan 14 - Testing Program)\n";
echo str_repeat('=', 72) . "\n";

$lulus = 0;
foreach ($daftarTes as [$id, $skenario, $input, $diharapkan, $aksi]) {
    [$berhasil, $aktual] = jalankan($aksi);
    $status = $berhasil ? 'LULUS' : 'GAGAL';
    if ($berhasil) {
        $lulus++;
    }
    echo "{$id} | {$skenario}\n";
    echo "      Input     : {$input}\n";
    echo "      Diharapkan: {$diharapkan}\n";
    echo "      Aktual    : {$aktual}\n";
    echo "      Status    : {$status}\n";
}

$total = count($daftarTes);
$gagal = $total - $lulus;
echo str_repeat('=', 72) . "\n";
echo "Ringkasan: {$lulus} dari {$total} test case LULUS, {$gagal} GAGAL.\n";

exit($gagal === 0 ? 0 : 1);
```


## VII. Hasil dan Pembahasan


### A. Output Pengujian Manual

Pengujian manual menunjukkan object produk berhasil dibuat dan ditampilkan, keempat getter mengembalikan nilai yang sesuai, dan kode produk tidak valid PRD00A ditolak dengan pesan exception yang jelas. Seluruh pemeriksaan dasar selesai tanpa kegagalan.

Gambar 1. Output asli program tes_manual.php.


### B. Tabel Test Case dan Hasil Aktual

Tabel berikut adalah tabel test case dari materi yang telah diisi hasil aktual dan statusnya berdasarkan pelaksanaan tes_test_case.php, ditambah TC-11 dan TC-12 sebagai skenario berisiko tambahan.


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

Berdasarkan pelaksanaan program, 12 dari 12 test case berstatus LULUS dan 0 GAGAL. Skenario normal dan batas bawah serta batas atas stok diterima, sedangkan seluruh skenario negatif ditolak dengan InvalidArgumentException sesuai harapan. Nama dengan spasi tepi tersimpan tanpa spasi tepi karena trim() dijalankan sebelum validasi dan penyimpanan.

Gambar 2. Output asli tes_test_case.php, TC-01 sampai TC-06.

Gambar 3. Output asli tes_test_case.php, TC-07 sampai TC-12 dan ringkasan.


### C. Pembahasan

Hasil pengujian menunjukkan validasi bekerja pada dua jalur masuk data, yaitu saat object dibuat melalui constructor dan saat nilai diubah melalui setter, karena constructor memanggil setter yang sama. Hal ini penting: object tidak dapat lahir dalam keadaan tidak valid, dan keadaan tidak valid juga tidak dapat dimasukkan sesudahnya. Pesan exception yang spesifik membantu debugging karena penyebab penolakan langsung diketahui, misalnya format kode produk, nama kosong, atau stok di luar rentang.

Cakupan data uji mengikuti teknik pada materi. Kelas ekuivalensi kode produk diwakili kode produk valid, kode produk kurang digit, kode produk mengandung huruf di posisi digit, dan tambahan kode huruf kecil. Analisis nilai batas stok diwakili nilai -1, 0, 1000, dan 1001. Skenario negatif nama dan kategori produk kosong memastikan aturan tidak boleh kosong benar-benar ditegakkan, termasuk nama yang hanya berisi spasi. TC-12 berperan sebagai regression test sederhana: setelah stok diubah dari 25 menjadi 30, kode produk tetap valid dan tidak berubah, sehingga perubahan satu property tidak merusak property lain.

Walaupun seluruh test case lulus, hasil ini tidak membuktikan program bebas dari seluruh cacat. Pengujian ini belum mencakup, misalnya, interaksi antar-class (integration testing), alur sistem secara keseluruhan, atau kebutuhan pengguna akhir (acceptance testing). Bila kode berubah, test case yang sama harus dijalankan ulang sebagai regression test, dan test case baru ditambah untuk kebutuhan yang baru.


### D. Jawaban Soal Evaluasi

1. Jelaskan perbedaan testing dan debugging beserta contoh pada class Produk.

Testing adalah kegiatan terencana untuk memeriksa apakah perilaku program sesuai kebutuhan dan menemukan cacat, contohnya menjalankan TC-03 dengan kode produk PRD00A dan mencatat bahwa input tersebut harus ditolak. Debugging adalah menelusuri penyebab masalah yang ditemukan lalu memperbaikinya, contohnya bila kode produk PRD00A ternyata diterima, programmer memeriksa pola preg_match() pada setKode() untuk menemukan dan memperbaiki penyebabnya.

2. Mengapa pengujian dengan satu data produk belum cukup?

Satu data valid hanya membuktikan satu skenario normal. Kesalahan validasi justru sering muncul pada nilai batas dan input tidak valid, misalnya stok -1 atau 1001, kode produk kurang digit, atau nama kosong. Tanpa skenario batas dan negatif, cacat seperti itu tidak akan terdeteksi.

3. Apa beda unit testing dan integration testing? Beri contoh.

Unit testing menguji satu unit terkecil secara terisolasi, contohnya setKode() menerima kode produk valid dan menolak format yang salah. Integration testing menguji interaksi antar-class atau komponen, contohnya object Produk yang terhubung dengan object Kategori sehingga nama kategori produk tampil benar pada keluaran.

4. Buat empat test case untuk validasi stok 0-1000.

Empat test case nilai batasnya adalah: stok -1 diharapkan ditolak dengan exception (TC-08), stok 0 sebagai batas bawah diharapkan diterima (TC-06), stok 1000 sebagai batas atas diharapkan diterima (TC-07), dan stok 1001 diharapkan ditolak dengan exception (TC-09).

5. Apa yang dimaksud hasil diharapkan dan hasil aktual?

Hasil diharapkan adalah perilaku yang seharusnya terjadi menurut kebutuhan, ditentukan sebelum pengujian dijalankan. Hasil aktual adalah perilaku yang benar-benar terjadi saat pengujian dilaksanakan. Status lulus diberikan bila hasil aktual sesuai dengan hasil yang diharapkan; bila tidak sesuai, statusnya gagal dan penyebabnya diinvestigasi.

6. Mengapa test yang gagal tidak boleh dihapus agar laporan tampak lulus?

Karena test yang gagal adalah bukti adanya ketidaksesuaian antara program dan kebutuhan. Menghapusnya menyembunyikan cacat, membuat laporan tidak jujur, dan menghilangkan pengingat untuk memperbaiki kode. Yang benar adalah mencatat kegagalan, menganalisis penyebabnya, memperbaiki kode, lalu menjalankan pengujian ulang.

7. Jelaskan manfaat pengujian regresi setelah kode berubah.

Pengujian regresi memastikan fungsi lama tetap benar setelah kode berubah. Contohnya, setelah validasi stok diubah, pengujian kode produk dijalankan ulang untuk memastikan perubahan tersebut tidak merusak validasi kode produk. Dengan begitu, perbaikan satu bagian tidak diam-diam menimbulkan kesalahan di bagian lain.

8. Bagaimana enkapsulasi memengaruhi cara menguji property pada class?

Property yang private tidak dapat dibaca atau diubah langsung dari luar class, sehingga pengujian dilakukan melalui perilaku publiknya: membuat object lewat constructor, mengubah nilai lewat setter, dan memeriksa hasilnya lewat getter atau tampilkanData(). Cara ini sekaligus memastikan aturan validasi pada setter ikut teruji.

9. Buat satu contoh assertion untuk memeriksa nilai getKode().

Contohnya: pastikan($produk->getKode() === "PRD001", "kode produk harus sesuai."); Assertion ini melempar RuntimeException dengan pesan kegagalan bila getKode() tidak mengembalikan "PRD001", dan tidak melakukan apa-apa bila nilainya sesuai.

10. Jika semua test lulus, apakah program pasti bebas cacat? Jelaskan.

Tidak. Testing menunjukkan adanya cacat, bukan membuktikan ketiadaan seluruh cacat. Semua test lulus hanya berarti skenario yang diuji berperilaku sesuai harapan; kombinasi input lain, interaksi antar-class, atau kebutuhan yang belum diuji masih mungkin menyimpan cacat. Karena itu cakupan skenario perlu dipilih berdasarkan risiko dan diperbarui saat kebutuhan atau kode berubah.


## VIII. Kesimpulan

- Testing memeriksa kesesuaian perilaku program dengan kebutuhan dan membantu menemukan cacat, sedangkan debugging menelusuri dan memperbaiki penyebabnya.
- Pengujian program berbasis objek dapat dilakukan pada tingkat method atau class (unit), antar-class (integrasi), dan alur sistem secara keseluruhan.
- Test case yang baik memuat input, langkah, hasil yang diharapkan, hasil aktual, dan status, serta mencakup kondisi normal, nilai batas, dan input tidak valid.
- Pada praktikum ini, class Produk dengan validasi kode produk, nama, kategori produk, dan stok lulus 12 dari 12 test case, termasuk dua skenario tambahan.
- Assertion sederhana cocok untuk pengenalan pengujian, sedangkan framework seperti PHPUnit mengotomatisasi pengujian pada proyek yang lebih besar.
- Setelah kode berubah, pengujian ulang dan regression test wajib dijalankan, dan lulus semua tes tidak berarti program pasti bebas cacat.

## Daftar Pustaka

Putra, H., & Sumartono, I. (2025). Modeling and Developing a Reservation Customer Management Web System Based on a Sequential Software Development Methodology. Proceedings of International Conference on Islamic Community Studies, 2256-2264.

Syahputra, Z. (2025). Development of a Web-Based Digital Rental Platform for Party and Event Equipment Using a User-Centered Design Approach. Proceedings of The International Conference on Computer Science, Engineering, Social Science, and Multi-Disciplinary Studies, 1, 294-299.

Syahputra, Z., Wijaya, R. F., & Husniyyah, A. (2025). Pengembangan Website Organisasi APTIKOM SUMUT Menggunakan Framework CodeIgniter dengan Pendekatan MVC untuk Optimalisasi Penyebaran Informasi. Jurnal Komputer Teknologi Informasi Sistem Komputer (JUKTISI), 4(2), 1454-1460.

Hardinata, R. S., Ramadhani, A., Erika, W., & Wijaya, R. F. (2025). Sistem Informasi Rekam Medis Pada Puskesmas Menggunakan Metode Design Thinking. Jurnal Komputer Teknologi Informasi Sistem Komputer (JUKTISI), 4(2), 1440-1448.
