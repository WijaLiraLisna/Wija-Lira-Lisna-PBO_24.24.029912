class Mahasiswa
{
    public function __construct(
        private string $nim,
        private string $nama,
        private string $prodi,
        private float $ipk
    ){
    }
            public function info(): string
            {
        return "$this->nim | $this->nama | $this->prodi | IPK $this->ipk";
    }
    public function predikat(): string 
    {
        return match (true) {
            $this->ipk >= 3.51=> 'Cumlaude',
            $this->ipk >= 3.01=> 'Sangat Memuaskan',
            default => 'Memuaskan',
        };
    }
}
