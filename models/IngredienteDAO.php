<?php

require_once("config/dataBase.php");
require_once("models/Ingrediente.php");

class IngredienteDAO{

    // Ingredientes que ya lleva el producto (se pueden quitar)
    public static function getIncluidos($productoId){
        $sql = "SELECT i.id, i.nombre, i.precio_extra
                FROM ingredientes i
                INNER JOIN producto_ingrediente pri ON pri.ingrediente_id = i.id
                WHERE pri.producto_id = ? AND i.activo = 1
                ORDER BY i.nombre";

        return self::listarPorProducto($sql, $productoId);
    }

    // Ingredientes de pago que el producto NO lleva (se pueden añadir)
    public static function getAdicionales($productoId){
    $sql = "SELECT i.id, i.nombre, i.precio_extra
            FROM ingredientes i
            INNER JOIN producto_extra pe ON pe.ingrediente_id = i.id
            WHERE pe.producto_id = ? AND i.activo = 1
            ORDER BY i.nombre";

    return self::listarPorProducto($sql, $productoId);
    }

    // Un ingrediente por id (lo usaremos para calcular el precio en el carrito)
    public static function getById($id){
        $conexion = dataBase::connect();

        $stmt = $conexion->prepare("SELECT id, nombre, precio_extra FROM ingredientes WHERE id = ? AND activo = 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $ingrediente = $stmt->get_result()->fetch_object('Ingrediente');

        $stmt->close();
        $conexion->close();

        return $ingrediente;
    }

    // Método de ayuda: ejecuta una consulta que recibe un id de producto
    private static function listarPorProducto($sql, $productoId){
        $conexion = dataBase::connect();

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $ingredientes = [];
        while($ingrediente = $resultado->fetch_object('Ingrediente')){
            $ingredientes[] = $ingrediente;
        }

        $stmt->close();
        $conexion->close();

        return $ingredientes;
    }
}
?>