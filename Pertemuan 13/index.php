<?php
declare(strict_types=1);

// LAB 13 — Refactor ke prinsip SOLID (OCP & DIP)
// Kode di bawah MELANGGAR OCP: setiap diskon baru harus mengubah method bayar().
// Tugas: buat interface Diskon { hitung(float $total): float },
//        DiskonPelajar (10%), DiskonMember (potong 5.000), TanpaDiskon,
//        lalu ubah Kasir::bayar(float $total, Diskon $d): float

interface Diskon
{
    public function hitung(float $total): float;
}

class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.9;
    }
}

class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        return $total - 5000;
    }
}

class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}

class Kasir
{
    public function bayar(float $total, Diskon $d): float
    {
        return $d->hitung($total);
    }
}

$kasir = new Kasir();
echo $kasir->bayar(100000, new DiskonPelajar()) . PHP_EOL;
echo $kasir->bayar(100000, new DiskonMember()) . PHP_EOL;
echo $kasir->bayar(100000, new TanpaDiskon()) . PHP_EOL;
