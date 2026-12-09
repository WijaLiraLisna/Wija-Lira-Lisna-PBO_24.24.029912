class Siswa
{
    // TODO
    private string $nama;
    private int $nilai;

    public function setNama(string $nama): void
    {
        if (trim($nama) !== "") {
            $this->nama = $nama;
        }
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNilai(int $nilai): bool
    {
        if ($nilai < 0 || $nilai > 100) {
            return false;
        }
        $this->nilai = $nilai;
        return true;
    }

    public function getNilai(): int
    {
        return $this->nilai ?? 0;
    }
}
