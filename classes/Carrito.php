<?php 

class Carrito
{


    public static function add_artefact(int $artefactoID, int $cantidad)
    {
        $artefactData = Artefacto::get_x_id($artefactoID);

        if ($artefactData) {

            if (isset($_SESSION["carrito"][$artefactoID])) {
                $_SESSION["carrito"][$artefactoID]["cantidad"] += $cantidad;
            } else {
                $_SESSION["carrito"][$artefactoID] = [
                    "nombre" => $artefactData->getNombre(),
                    "imagen" => $artefactData->getImagen(),
                    "creador" => $artefactData->getCreador(),
                    "origen" => $artefactData->getOrigen(),
                    "peligro" => $artefactData->getNivel_peligro(),
                    "precio_base" => $artefactData->getPrecio(),
                    "cantidad" => $cantidad
                ];
            }
        }
    }
   
    public static function get_carrito(): array
    {
        return $_SESSION["carrito"] ?? [];
    }

    public static function precio_total(): float
    {
        $total = 0;
        foreach (self::get_carrito() as $item) {
            $total += $item["precio_base"] * $item["cantidad"];
        }

        return $total;
    }

    public static function remove_artefact(int $arterfactoID)
    {
        if (isset($_SESSION["carrito"][$arterfactoID])) {
            unset($_SESSION["carrito"][$arterfactoID]);
        }
    }

    public static function clear_carrito()
    {
        $_SESSION["carrito"] = [];
    }

    public static function actualizar_cantidades(array $cantidades)
    {
        foreach ($cantidades as $id => $cantidad) {
            if (isset($_SESSION["carrito"][$id])) {
                $_SESSION["carrito"][$id]["cantidad"] = $cantidad;
            }
        }
    }

}