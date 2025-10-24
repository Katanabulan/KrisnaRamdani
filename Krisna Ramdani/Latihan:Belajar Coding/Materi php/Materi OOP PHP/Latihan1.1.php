<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class Mobil
    {
        var $warna ="biru";
        var $merek ="BMW";
        var $harga ="1000000";
        function gantiwarna ($warnaBaru){
            $this->warna =$warnaBaru;
        }
        function tampilwarna (){
            echo "warna Mobilnya :".$this->warna;
        }
    } 
?>
</body>
</html>