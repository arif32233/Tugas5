<?php
if(isset($_POST['hitung'])){
    $r = $_POST['r'];
    $t = $_POST['t'];
    $volume = 3.14 * $r * $r * $t;
    echo "Volume Tabung = $volume";
}
?>