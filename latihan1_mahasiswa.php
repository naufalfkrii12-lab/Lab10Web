<?php
// Latihan 1 — Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$m1 = new Mahasiswa("2024001", "Andi Pratama", "Teknik Informatika");
$m2 = new Mahasiswa("2024002", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("2024003", "Citra Lestari", "Teknik Komputer");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Mahasiswa</title></head>
<body>
<h2>Data awal</h2>
<?php $m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData(); ?>

<h2>Setelah $m2 pindah program studi (object lain tidak berubah)</h2>
<?php
$m2->ubahProgramStudi("Manajemen Informatika");
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();
?>
</body>
</html>
