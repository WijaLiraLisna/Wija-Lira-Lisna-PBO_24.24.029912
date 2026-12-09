class Rekening
{
    // TODO
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0;
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik, float $saldoAwal = 0)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        $this->saldo = $saldoAwal;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }
        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor: $jumlah";
        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }
        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik: $jumlah";
        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($this->tarik($jumlah)) {
            $tujuan->setor($jumlah);
            return true;
        }
        return false;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}
