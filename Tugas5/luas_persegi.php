<?php
if(isset($_POST['hitung'])){
    $sisi = $_POST['sisi'];
    $luas = $sisi * $sisi;
    echo "Luas Persegi = $luas";
}
?>