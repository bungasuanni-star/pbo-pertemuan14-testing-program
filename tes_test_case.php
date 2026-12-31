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
