<?php
declare(strict_types=1);

require_once __DIR__ . '/Produk.php';

$hasil = null;
$error = null;
$kode = $_POST['kode'] ?? 'PRD001';
$nama = $_POST['nama'] ?? 'Kopi Arabika';
$kategori = $_POST['kategori'] ?? 'Minuman';
$stok = $_POST['stok'] ?? '25';

if (($_POST['aksi'] ?? '') === 'buat') {
    try {
        if (!preg_match('/^-?\d+$/', trim((string) $stok))) {
            throw new InvalidArgumentException('Stok harus berupa bilangan bulat.');
        }
        $produk = new Produk((string) $kode, (string) $nama, (string) $kategori, (int) $stok);
        $hasil = 'Object berhasil dibuat: ' . $produk->tampilkanData();
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

function jalankanTestCase(): array
{
    $kasus = [];

    $cek = function (string $id, string $judul, string $input, string $diharapkan, callable $fn) use (&$kasus): void {
        try {
            $aktual = $fn();
            $lulus = true;
        } catch (InvalidArgumentException $e) {
            $aktual = 'Exception: ' . $e->getMessage();
            $lulus = str_contains($diharapkan, 'Exception');
        }
        if (str_contains($diharapkan, 'Exception') && !str_starts_with($aktual, 'Exception:')) {
            $lulus = false;
        }
        $kasus[] = [$id, $judul, $input, $diharapkan, $aktual, $lulus];
    };

    $cek('TC-01', 'Kode produk valid', 'PRD001', 'Object berhasil dibuat',
        fn () => 'Object berhasil dibuat: ' . (new Produk('PRD001', 'Kopi Arabika', 'Minuman', 25))->tampilkanData());
    $cek('TC-02', 'Kode kurang digit', 'PRD01', 'Exception ditampilkan',
        fn () => (new Produk('PRD01', 'Kopi Arabika', 'Minuman', 25))->tampilkanData());
    $cek('TC-03', 'Kode mengandung huruf di posisi digit', 'PRD00A', 'Exception ditampilkan',
        fn () => (new Produk('PRD00A', 'Kopi Arabika', 'Minuman', 25))->tampilkanData());
    $cek('TC-04', 'Nama produk kosong/spasi', '(spasi)', 'Exception ditampilkan',
        fn () => (new Produk('PRD001', '   ', 'Minuman', 25))->tampilkanData());
    $cek('TC-05', 'Kategori produk kosong', '(kosong)', 'Exception ditampilkan',
        fn () => (new Produk('PRD001', 'Kopi Arabika', '', 25))->tampilkanData());
    $cek('TC-06', 'Stok batas bawah', '0', 'Diterima',
        fn () => 'Diterima, stok = ' . (new Produk('PRD001', 'Kopi Arabika', 'Minuman', 0))->getStok());
    $cek('TC-07', 'Stok batas atas', '1000', 'Diterima',
        fn () => 'Diterima, stok = ' . (new Produk('PRD001', 'Kopi Arabika', 'Minuman', 1000))->getStok());
    $cek('TC-08', 'Stok di bawah batas', '-1', 'Exception ditampilkan',
        fn () => (new Produk('PRD001', 'Kopi Arabika', 'Minuman', -1))->tampilkanData());
    $cek('TC-09', 'Stok di atas batas', '1001', 'Exception ditampilkan',
        fn () => (new Produk('PRD001', 'Kopi Arabika', 'Minuman', 1001))->tampilkanData());
    $cek('TC-10', 'Nama dengan spasi tepi', '" Teh Melati "', 'Nama disimpan tanpa spasi tepi',
        fn () => 'Nama tersimpan: "' . (new Produk('PRD001', ' Teh Melati ', 'Minuman', 25))->getNama() . '"');
    $cek('TC-11', 'Kode huruf kecil (tambahan)', 'prd001', 'Exception ditampilkan',
        fn () => (new Produk('prd001', 'Kopi Arabika', 'Minuman', 25))->tampilkanData());
    $cek('TC-12', 'Regression: ubah stok, kode tetap valid (tambahan)', 'stok 25 -> 30', 'Stok berubah, kode tetap PRD001',
        function (): string {
            $p = new Produk('PRD001', 'Kopi Arabika', 'Minuman', 25);
            $p->setStok(30);
            return 'Stok = ' . $p->getStok() . ', kode = ' . $p->getKode();
        });

    return $kasus;
}

$testCases = (($_POST['aksi'] ?? '') === 'tes') ? jalankanTestCase() : null;
$lulus = $testCases ? count(array_filter($testCases, fn ($k) => $k[5])) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Testing Program — PBO Pertemuan 14</title>
<style>
  body { font-family: system-ui, sans-serif; margin: 0; background: #f6f7f9; color: #1c2333; }
  header { background: #1c2333; color: #fff; padding: 28px 20px; text-align: center; }
  main { max-width: 860px; margin: 0 auto; padding: 20px; }
  section { background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 18px; }
  label { display: block; margin: 12px 0 4px; font-weight: 600; }
  input { width: 100%; padding: 10px; border: 1px solid #c9d1e0; border-radius: 8px; box-sizing: border-box; }
  button { margin-top: 16px; background: #2563eb; color: #fff; border: 0; padding: 11px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; }
  .sukses { background: #e7f7ec; border: 1px solid #34a853; padding: 12px; border-radius: 8px; margin-top: 16px; }
  .gagal { background: #fdecec; border: 1px solid #d93025; padding: 12px; border-radius: 8px; margin-top: 16px; }
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  th, td { border: 1px solid #dde3ee; padding: 8px; text-align: left; vertical-align: top; }
  th { background: #eef2fb; }
  .lulus { color: #137333; font-weight: 700; }
  .tidak { color: #b3261e; font-weight: 700; }
  pre { background: #101828; color: #e6edf3; padding: 14px; border-radius: 8px; overflow-x: auto; font-size: 13px; }
</style>
</head>
<body>
<header>
  <h1>Testing Program — PBO Pertemuan 14</h1>
  <p>Praktik pengujian program berbahasa PHP pada class Produk</p>
  <p>Khalilurrahman (2514370150) · Pemrograman Berbasis Objek</p>
</header>
<main>
  <section>
    <h2>Testing vs Debugging</h2>
    <p><strong>Testing</strong> adalah kegiatan terencana untuk mengevaluasi apakah perangkat lunak
    memenuhi kebutuhan dan menemukan cacat, misalnya menjalankan test case kode produk
    <code>PRD00A</code> dan mencatat bahwa input tersebut harus ditolak.</p>
    <p><strong>Debugging</strong> adalah menelusuri penyebab masalah yang ditemukan oleh testing,
    lalu memperbaikinya, misalnya memeriksa pola <code>preg_match()</code> pada <code>setKode()</code>
    bila kode tidak valid ternyata diterima.</p>
    <p>Pemetaan konsep pada praktik ini: format kode produk untuk kelas ekuivalensi, rentang stok
    0–1000 untuk analisis nilai batas, nama/kategori kosong untuk skenario negatif, dan nama
    dengan spasi tepi untuk memeriksa <code>trim()</code>.</p>
  </section>

  <section>
    <h2>Demo Interaktif: Buat Object Produk</h2>
    <form method="post">
      <label for="kode">Kode Produk (PRD + 3 digit)</label>
      <input id="kode" name="kode" value="<?= htmlspecialchars((string) $kode) ?>">
      <label for="nama">Nama Produk</label>
      <input id="nama" name="nama" value="<?= htmlspecialchars((string) $nama) ?>">
      <label for="kategori">Kategori</label>
      <input id="kategori" name="kategori" value="<?= htmlspecialchars((string) $kategori) ?>">
      <label for="stok">Stok (0–1000)</label>
      <input id="stok" name="stok" value="<?= htmlspecialchars((string) $stok) ?>">
      <button type="submit" name="aksi" value="buat">Buat Object</button>
    </form>
    <?php if ($hasil !== null): ?>
      <div class="sukses"><?= htmlspecialchars($hasil) ?></div>
    <?php endif; ?>
    <?php if ($error !== null): ?>
      <div class="gagal"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
  </section>

  <section>
    <h2>Jalankan Semua Test Case</h2>
    <form method="post">
      <button type="submit" name="aksi" value="tes">Jalankan Semua Test Case</button>
    </form>
    <?php if ($testCases !== null): ?>
      <p><strong>Ringkasan: <?= $lulus ?> dari <?= count($testCases) ?> test case LULUS,
      <?= count($testCases) - $lulus ?> GAGAL.</strong></p>
      <table>
        <tr><th>ID</th><th>Test Case</th><th>Input</th><th>Diharapkan</th><th>Aktual</th><th>Status</th></tr>
        <?php foreach ($testCases as [$id, $judul, $input, $diharapkan, $aktual, $ok]): ?>
          <tr>
            <td><?= htmlspecialchars($id) ?></td>
            <td><?= htmlspecialchars($judul) ?></td>
            <td><?= htmlspecialchars($input) ?></td>
            <td><?= htmlspecialchars($diharapkan) ?></td>
            <td><?= htmlspecialchars($aktual) ?></td>
            <td class="<?= $ok ? 'lulus' : 'tidak' ?>"><?= $ok ? 'LULUS' : 'GAGAL' ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </section>

  <section>
    <h2>Kode Produk.php</h2>
    <pre><?= htmlspecialchars((string) file_get_contents(__DIR__ . '/Produk.php')) ?></pre>
  </section>
</main>
</body>
</html>
