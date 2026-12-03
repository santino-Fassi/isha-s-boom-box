<?php

class Checkout
{
    public static function insert_checkout_data(array $datosCompra, array $detallesData)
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