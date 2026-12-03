
<?php

require_once "../../functions/autoload.php";

$id = $_POST["id"] ?? false;
$cantidad = $_POST["cantidad"] ?? 1;
$estado = json_decode($_POST["estado"] ?? "{}", true);

if (!is_array($estado)) {
    $estado = [];
}

if ($id) {
    Carrito::add_artefact((int) $id, (int) $cantidad, $estado);
    header("Location: ../../index.php?sec=carrito");
    exit;
} else {
    header("Location: ../../index.php?sec=catalogo_completo");
    exit;
}
