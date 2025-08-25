<?php
if(isset($_POST['hitung'])){
    $sisi = $_POST['sisi'];
    $volume = $sisi * $sisi * $sisi;
    echo "Volume Kubus = $volume";
}
?>