<!DOCTYPE html>
<html lang="en">
<head>
    <script type="text/javascript">
        function myfunction()
        {
            alert("SELAMAT")
        }
        function myfunction()
        {
            alert("onclick")
        }
        </script>
</head>
<body>
 <h1>DATA PENERIMA BEASISWA</h1>
<form method="post">
            NAMA        :<input type="text" name="nama" placeholder="masukan nama"><br>
            NIM.        :<input type="text" name="nim" placeholder="masukan nama"><br>
            KELAS       :<input type="text" name="kelas" placeholder="masukan kelas"><br>
            JURUSAN:
<select name="jurusan">
                <option>IT</option>
                <option>IPS</option>
                <option>IPA</option>
</select><br>
            JENIS KELAMIN<br>
            <input type="radio"name="jk"value="laki-laki"/>laki-laki<br>
            <input type="radio"name="jk"value="perempuan"/>perempuan <br>
            IPK : <input type="text" name="ipk" placeholder="masukan ipk"><br><br>
            <input type="submit" onclick="myfunction()" name="proses" value="kirim">
            <input type="Reset"value="BATAL" onclick="TIDAK SELAMAT">     
        </form>
        <?php
if (isset($_POST['proses'])) {
    $nama = $_POST["nama"];
    $nim = $_POST["nim"];
    $kelas = $_POST["kelas"];
    $jurusan = $_POST["jurusan"];
    $jk= $_POST["jk"];
    
 

    echo "<h1>Hasil input:</h1>";
    echo "nama: $nama <br>";
    echo "nim: $nim <br>";
    echo "kelas: $kelas <br>";
    echo "jurusan: $jurusan <br>";
    echo "jk: $jk <br>";
}
?>

</body>
</html>