<?php
require_once "../../functions/autoload.php";


$id = $_GET["id"] ?? false;

if ($id) {
    Carrito::remove_artefact($id);
    header("location: ../../index.php?sec=carrito");
}
else {
    header("location: ../../index.php");
}