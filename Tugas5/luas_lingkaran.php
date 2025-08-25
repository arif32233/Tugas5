<?php

// luas_lingkaran

if(isset($_POST['hitung'])){
    $r = $_POST['r'];
    $luas = 3.14 * $r * $r;
    echo "Luas Lingkaran = $luas";
}
?>
