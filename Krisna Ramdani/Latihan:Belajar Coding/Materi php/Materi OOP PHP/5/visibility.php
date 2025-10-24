<?php
class visibility{
    public $public = 'public';
    protected $protected = 'protected';
    private $private = 'private';
    
    function CetakProperti()
{
    echo "akses dari dalam class<br>";
    echo "public : ".$this->public."<br>";
    echo "protected : ".$this->protected."<br>";
    echo "private : ".$this->private."<br>";
}
}
$obj = new visibility();
$obj->CetakProperti();
echo "<br> Pengaksesan dari luar class<br>";
echo "public : ".$obj->public."<br>";
echo "protected : ".$obj->protected."<br>";
echo "private : ".$obj->private."<br>";
?>