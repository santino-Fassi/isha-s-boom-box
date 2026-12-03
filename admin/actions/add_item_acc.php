
<?php

require_once "../../functions/autoload.php";

$id = $_POST["id"] ?? false;
$cantidad = $_POST["cantidad"] ?? 1;

if ($id) {
    Carrito::add_artefact((int) $id, (int) $cantidad);
    header("Location: ../../index.php?sec=carrito");
    exit;
} else {
    header("Location: ../../index.php?sec=catalogo_completo");
    exit;
}
