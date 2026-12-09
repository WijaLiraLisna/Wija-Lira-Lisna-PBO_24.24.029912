class Produk
{
    public function __construct(
        private string $nama,
        private int $harga,
        private int $stok
        ) {
    }
        public function totalNilai(): int
        {
            return $this->harga * $this->stok;
        }
}
