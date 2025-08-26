<h3>Hitung Volume luas Persegi</h3>
<form method="POST">
    <input type="text" name="sisi" placeholder="sisi"><br>
    <input type="text" name="sisi" placeholder="sisi"><br>
    <input type="text" name="tinggi" placeholder="tinggi"><br>
    <button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $angka1 = $_POST['sisi'];
    $angka2 = $_POST['sisi'];
    //perkalian
    $hasil = $angka1 * $angka2;
    echo "volume luas persegi adalah $hasil";

}