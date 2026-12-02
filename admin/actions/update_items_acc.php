<?php
require_once "../../functions/autoload.php";

$postData = $_POST;

if (!empty($postData)) {
    Carrito::actualizar_cantidades($postData["cantidades"]);
    header("location: ../../index.php?sec=carrito");
}
else {
    header("location: ../../index.php");
}