<h3>Hitung luas persegi</h3>
<form method="GET">
    <input type="text" name="keliling" placeholder="keliling"><br>
    <input type="text" name="luas" placeholder="luas"><br>
    <input type="text" name="diagonal" placeholder="diagonal"><br>
    <button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $angka1 = $_GET['keliling'];
    $angka2 = $_GET['luas'];
    $angka3 = $_GET['diagonal'];
    //perkalian
    $hasil = $angka1 * $angka2 * $angka3;
    echo " luas persegi adalah $hasil";

}