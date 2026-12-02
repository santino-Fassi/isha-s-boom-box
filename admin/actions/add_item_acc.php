<?php
require_once "../../functions/autoload.php";

$id = $_GET["id"] ?? false;
$cantidad = $_GET["cantidad"] ?? 1;

if ($id) {
    Carrito::add_artefact($id, $cantidad);
    header("location: ../../index.php?sec=carrito");
}
else {
    header("location: ../../index.php");
}