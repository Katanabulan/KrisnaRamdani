<?php
class orang{
    private $nama;
    function __construct($nama){
        $this->nama=$nama;
        echo "Contructor: $this->nama dilahirkan<br>";
    }
    function ucapsalam(){
        echo "Hallo,Nama Saya Adalah".$this->nama."<br>";
    }
    function __destruct(){
        echo "Destructor: $this->nama meninggal dunia<br>";
    }
}
?>