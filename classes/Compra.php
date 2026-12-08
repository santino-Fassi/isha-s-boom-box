<?php

class Compra
{
    /**
     * Devuelve el historial de compras de un usuario con el detalle agrupado de artefactos adquiridos.
     *
     * @param int $idUsuario Identificador único del usuario comprador.
     * @return array Lista asociativa con id, fecha y detalle resumido de cada compra.
     */
    public static function compras_x_idUsuario(int $idUsuario): array
    {
        $conexion = Conexion::getConexion();
        $query = "SELECT compras.id, compras.fecha, GROUP_CONCAT(CONCAT(artefacto_x_compra.cantidad, 'X ', artefactos.nombre) SEPARATOR ', ') AS detalle
        FROM compras JOIN artefacto_x_compra ON compras.id = artefacto_x_compra.compra_id JOIN artefactos ON artefacto_x_compra.artefacto_id = artefactos.id
        WHERE compras.id_usuario = ? GROUP BY (compras.id);";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute([$idUsuario]);

        $result = $PDOStatement->fetchAll();

        return $result ?? [];
    }
}
