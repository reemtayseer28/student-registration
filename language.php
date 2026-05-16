<?php

/* تغيير اللغة */

if(isset($_GET['lang'])){

    $_SESSION['lang'] = $_GET['lang'];
}

/* اللغة الافتراضية */

if(isset($_SESSION['lang'])){

    $lang = $_SESSION['lang'];

} else {

    $lang = "en";
}
?>