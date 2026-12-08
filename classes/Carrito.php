<?php

class Carrito
{
    /**
     * Agrega un artefacto al carrito en sesión o actualiza su cantidad o estado de regateo si ya existe.
     *
     * @param int $artefactoID Identificador único del artefacto a agregar.
     * @param int $cantidad Cantidad de unidades a incorporar.
     * @param array $estado Datos del precio y resultado del regateo (vacío si no se negoció).
     * @return void
     */
    public static function add_artefact(int $artefactoID, int $cantidad, array $estado): void
    {
        $artefactData = Artefacto::get_x_id($artefactoID);

        if ($artefactData) {
            if (isset($_SESSION["carrito"][$artefactoID])) {
                if (count($estado) == 0) {
                    $_SESSION["carrito"][$artefactoID]["cantidad"] += $cantidad;
                } else {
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

    /**
     * Devuelve el listado de artefactos actualmente almacenados en el carrito de sesión.
     *
     * @return array Array asociativo con los ítems del carrito o vacío si no hay productos.
     */
    public static function get_carrito(): array
    {
        return $_SESSION["carrito"] ?? [];
    }

    /**
     * Calcula y devuelve el importe total del carrito sumando los subtotales de cada ítem.
     *
     * @return float Importe total acumulado de la compra.
     */
    public static function precio_total(): float
    {
        $total = 0;
        foreach (self::get_carrito() as $item) {
            $total += $item["estado"]["precio_final"] * $item["cantidad"];
        }

        return $total;
    }

    /**
     * Elimina un artefacto específico del carrito en sesión según su identificador.
     *
     * @param int $artefactoID Identificador único del artefacto a quitar.
     * @return void
     */
    public static function remove_artefact(int $artefactoID): void
    {
        if (isset($_SESSION["carrito"][$artefactoID])) {
            unset($_SESSION["carrito"][$artefactoID]);
        }
    }

    /**
     * Vacía por completo el carrito de compras almacenado en sesión.
     *
     * @return void
     */
    public static function clear_carrito(): void
    {
        $_SESSION["carrito"] = [];
    }

    /**
     * Actualiza las cantidades de los artefactos presentes en el carrito de sesión.
     *
     * @param array $cantidades Array asociativo con formato [id_artefacto => nueva_cantidad].
     * @return void
     */
    public static function actualizar_cantidades(array $cantidades): void
    {
        foreach ($cantidades as $id => $cantidad) {
            if (isset($_SESSION["carrito"][$id])) {
                $_SESSION["carrito"][$id]["cantidad"] = $cantidad;
            }
        }
    }
}
