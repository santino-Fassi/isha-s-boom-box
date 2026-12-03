<?php 

class Carrito
{


    public static function add_artefact(int $artefactoID, int $cantidad, array $estado)
    {
        $artefactData = Artefacto::get_x_id($artefactoID);

        if ($artefactData) {

            if (isset($_SESSION["carrito"][$artefactoID])) {
                if (count($estado) == 0) {
                    $_SESSION["carrito"][$artefactoID]["cantidad"] += $cantidad;
                }
                else {
                    $_SESSION["carrito"][$artefactoID]["estado"] = $estado;
                }
                
            } else {
                if (count($estado) == 0) {
                    $estado = [
                        "precio_base" => $artefactData->getPrecio(),
                        "precio_final" => $artefactData->getPrecio(),
                        "badge_color" => "info",
                        "estado" => "neutral"
                    ];
                }
                $_SESSION["carrito"][$artefactoID] = [
                    "nombre" => $artefactData->getNombre(),
                    "imagen" => $artefactData->getImagen(),
                    "creador" => $artefactData->getCreador(),
                    "origen" => $artefactData->getOrigen(),
                    "peligro" => $artefactData->getNivel_peligro(),
                    "estado" => $estado,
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
            $total += $item["estado"]["precio_final"] * $item["cantidad"];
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