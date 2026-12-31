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
