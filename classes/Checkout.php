<?php

class Checkout
{
    /**
     * Registra una compra confirmada y su detalle de artefactos en la base de datos.
     *
     * @param array $datosCompra Datos de cabecera de la compra (id_usuario, fecha e importe).
     * @param array $detallesData Array asociativo con formato [id_artefacto => cantidad].
     * @return void
     */
    public static function insert_checkout_data(array $datosCompra, array $detallesData): void
    {
        $conexion = Conexion::getConexion();
        $query = "INSERT INTO compras VALUES (NULL, :id_usuario, :fecha, :importe);";
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            "id_usuario" => $datosCompra["id_usuario"],
            "fecha" => $datosCompra["fecha"],
            "importe" => $datosCompra["importe"]
        ]);

        $insertedID = $conexion->lastInsertId();

        foreach ($detallesData as $id => $cantidad) {
            $query = "INSERT INTO artefacto_x_compra VALUES (NULL, :id_compra, :id_artefacto, :cantidad);";

            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->execute([
                "id_compra" => $insertedID,
                "id_artefacto" => $id,
                "cantidad" => $cantidad
            ]);
        }
    }
}
