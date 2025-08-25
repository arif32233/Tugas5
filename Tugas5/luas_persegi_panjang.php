<?php
if(isset($_POST['hitung'])){
    $p = $_POST['p'];
    $l = $_POST['l'];
    $luas = $p * $l;
    echo "Luas Persegi Panjang = $luas";
}
?>