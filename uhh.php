<?php
// Copy from the previous session
class mahasiswa{
    protected $id,$nama,$nim,$jurusan,$email,$foto;

public function __construct($id, $nama, $nim, $jurusan, $email, $foto){
    $this->id = $id;
    $this->nama = $nama;
    $this->nim = $nim;
    $this->jurusan = $jurusan;
    $this->email = $email;
    $this->foto = $foto;
}

public function tampilkanData(){
    echo "NO.       : ".$this->id."<br>";
    echo "Nama      : ".$this->nama."<br>";
    echo "NIM       : ".$this->nim."<br>";
    echo "Jurusan   : ".$this->jurusan."<br>";
    echo "Email     : ".$this->email."<br>";
    echo "Foto      : ".$this->foto."<br><hr>";
}
}
class MhsBeasiswa extends mahasiswa{
    public $ipk, $jenisBeasiswa;
    public function __construct($id, $nama, $nim, $jurusan, $email, $foto, $ipk, $jenisBeasiswa){
        parent::__construct($id, $nama, $nim, $jurusan, $email, $foto);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }
    public function tampilkanData(){
        echo "IPK           : ".$this->ipk."<br>";
        echo "Jenis Beasiswa: ".$this->jenisBeasiswa."<br>";
    }
}

class kelas{
    public mahasiswa $mahasiswa;
    public $ruangKelas;

    public function __construct($ruangKelas, mahasiswa $mahasiswa){
        $this->ruangKelas = $ruangKelas;
        $this->mahasiswa = $mahasiswa;
    }

    public function tampilkanKelas(){
        echo "Ruang Kelas : ".$this->ruangKelas."<br>";
        echo "Mahasiswa   :<br>";
        $this->mahasiswa->tampilkanData();
    }
}

$mhs1 = new mahasiswa(1, "ctyguioj", "0806022410001", "IMT", "1@gmail.com", "1.png");
$mhs2 = new MhsBeasiswa(2, "fctyuijok", "0806022410002", "IMT", "2@gmail.com", "2.png", 3.8, "Ruby");
$kelas1 = new kelas("605", $mhs1);
$kelas2 = new kelas("606", $mhs2);
$kelas1->tampilkanKelas();
$kelas2->tampilkanKelas();
?>