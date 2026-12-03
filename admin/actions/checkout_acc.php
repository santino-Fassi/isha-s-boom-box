<?php
require_once "../../functions/autoload.php";

$artefactos = Carrito::get_carrito();
$userID = $_SESSION["loggedIn"]["id"] ?? false;

try {
    if ($userID) {
        $datosCompra = [
            "id_usuario" => $userID,
            "fecha" => date("Y-m-d H:i:s"),
            "importe" => Carrito::precio_total()
        ];

        $detalleCompra = [];

        foreach ($artefactos as $id => $artefacto) {
            $detalleCompra[$id] = $artefacto["cantidad"];
        }

        Checkout::insert_checkout_data($datosCompra, $detalleCompra);
        Carrito::clear_carrito();
        Alerta::add_alerta("success", "¡Compra Finalizada!", "Su compra se realizó correctamente, recibirá un mail en la brevedad.");
    }
    else {
        Alerta::add_alerta("warning", "Sesión expirada", "Su sesión expiró. Por favor, ingrese nuevamente.");
        header("location: ../index.php?sec=login");
    }
}
catch (Exception $e) {
    Alerta::add_alerta("danger", "Error al finalizar la compra", "No se pudo finalizar la compra, no has sido cobrado.");
}

header("location: ../../index.php?sec=panel_usuario");