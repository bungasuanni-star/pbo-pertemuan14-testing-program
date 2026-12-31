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
