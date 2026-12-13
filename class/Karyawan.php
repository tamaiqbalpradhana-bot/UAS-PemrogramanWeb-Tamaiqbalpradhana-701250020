
<?php

class Karyawan {

    // PROPERTY (Encapsulation)
    private $nik;
    private $nama;
    private $jabatan;
    private $gajiPokok;
    private $potongan;

    // CONSTRUCTOR
    public function __construct($nik, $nama, $jabatan, $gajiPokok, $potongan) {
        $this->nik = $nik;
        $this->nama = $nama;
        $this->jabatan = $jabatan;
        $this->gajiPokok = $gajiPokok;
        $this->potongan = $potongan;
    }

    // METHOD 1: Menentukan tunjangan
    public function hitungTunjangan() {

        switch ($this->jabatan) {
            case "Manager":
                return 1000000;

            case "Supervisor":
                return 500000;

            case "Staff":
                return 250000;

            default:
                return 0;
        }
    }

    // METHOD 2: Menghitung gaji kotor
    public function hitungGajiKotor() {
        return $this->gajiPokok + $this->hitungTunjangan();
    }

    // METHOD 3: Menghitung gaji bersih
    public function hitungGajiBersih() {
        return $this->hitungGajiKotor() - $this->potongan;
    }

    // Mengambil data karyawan
    public function getData() {
        return [
            "nik" => $this->nik,
            "nama" => $this->nama,
            "jabatan" => $this->jabatan,
            "gajiPokok" => $this->gajiPokok,
            "tunjangan" => $this->hitungTunjangan(),
            "potongan" => $this->potongan,
            "gajiKotor" => $this->hitungGajiKotor(),
            "gajiBersih" => $this->hitungGajiBersih()
        ];
    }
}
