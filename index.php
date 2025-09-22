<?php
require_once "mhs.php";
require_once "beasiswa.php";
require_once "kelas.php";

$mhs1 = new MhsBeasiswa(1, "jewifhuwie", "2086012510001", "IMT", "1@gmail.com", "1.png", 3.5, "Gold");

$mhs2 = new MhsBeasiswa();
$mhs2->setId(2);
$mhs2->setNama("yghuugyfyvgjbhuj");
$mhs2->setNim("2086012510002");
$mhs2->setjurusan("IMT");
$mhs2->setEmail("2@gmail.com");
$mhs2->setFoto("2.png");
$mhs2->setIpk(3.7);
$mhs2->setJenisBeasiswa("Ruby");

$kelas1 = new kelas("605", $mhs1);
$kelas2 = new kelas("606", $mhs2);

$kelas1->tampilkanKelas();
$kelas2->tampilkanKelas();
?>