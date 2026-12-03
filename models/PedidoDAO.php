<?php
require_once("config/dataBase.php");

class PedidoDAO {

    // Guarda pedido + líneas + ingredientes en UNA transacción.
    // Devuelve el id del pedido o false si algo falla.
    public static function crear($usuarioId, $lineas, $total) {
        $conexion = dataBase::connect();

        try {
            $conexion->begin_transaction();

            // 1. Cabecera (subtotal = total porque aún no hay descuento)
            $stmt = $conexion->prepare("INSERT INTO pedidos (usuario_id, subtotal, total) VALUES (?, ?, ?)");
            $stmt->bind_param("idd", $usuarioId, $total, $total);
            $stmt->execute();
            $pedidoId = $conexion->insert_id;   // leer ANTES de seguir
            $stmt->close();

            // 2. Líneas. Guardamos nombre y precio (snapshot) por si el producto cambia luego
            $stmtDet = $conexion->prepare(
                "INSERT INTO pedido_detalle (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal)
                 VALUES (?, ?, ?, ?, ?, ?)");
            $stmtIng = $conexion->prepare(
                "INSERT INTO pedido_detalle_ingrediente (pedido_detalle_id, ingrediente_id, nombre_ingrediente, precio_extra, accion)
                 VALUES (?, ?, ?, ?, ?)");

            foreach ($lineas as $l) {
                $productoId = $l['producto']->getId();
                $nombre     = $l['producto']->getNombre();
                $precioUni  = $l['precio_unitario'];
                $cantidad   = $l['cantidad'];
                $subtotal   = $l['subtotal'];

                $stmtDet->bind_param("iisdid", $pedidoId, $productoId, $nombre, $precioUni, $cantidad, $subtotal);
                $stmtDet->execute();
                $detalleId = $conexion->insert_id;

                // 3. Ingredientes quitados (precio 0)
                foreach ($l['quitados'] as $q) {
                    $ingId     = $q->getId();
                    $ingNombre = $q->getNombre();
                    $precio    = 0.00;
                    $accion    = 'quitado';
                    $stmtIng->bind_param("iisds", $detalleId, $ingId, $ingNombre, $precio, $accion);
                    $stmtIng->execute();
                }

                // 4. Extras añadidos (con su precio)
                foreach ($l['extras'] as $e) {
                    $ingId     = $e->getId();
                    $ingNombre = $e->getNombre();
                    $precio    = $e->getPrecioExtra();
                    $accion    = 'añadido';
                    $stmtIng->bind_param("iisds", $detalleId, $ingId, $ingNombre, $precio, $accion);
                    $stmtIng->execute();
                }
            }

            $stmtDet->close();
            $stmtIng->close();

            $conexion->commit();
            $conexion->close();
            return $pedidoId;

        } catch (Exception $e) {
            $conexion->rollback();   // deshace TODO lo insertado
            $conexion->close();
            return false;
        }
    }

    // Pedidos de un usuario (el más reciente primero), con sus líneas e ingredientes.
    public static function getByUsuario($usuarioId) {
        $conexion = dataBase::connect();

        $pedidos = self::consulta($conexion,
            "SELECT id, fecha_pedido, estado, total FROM pedidos
             WHERE usuario_id = ? ORDER BY fecha_pedido DESC, id DESC", $usuarioId);

        foreach ($pedidos as $i => $p) {
            $lineas = self::consulta($conexion,
                "SELECT id, nombre_producto, precio_unitario, cantidad, subtotal
                 FROM pedido_detalle WHERE pedido_id = ?", $p['id']);

            foreach ($lineas as $j => $l) {
                $lineas[$j]['ingredientes'] = self::consulta($conexion,
                    "SELECT nombre_ingrediente, precio_extra, accion
                     FROM pedido_detalle_ingrediente WHERE pedido_detalle_id = ?", $l['id']);
            }
            $pedidos[$i]['lineas'] = $lineas;
        }

        $conexion->close();
        return $pedidos;
    }

    // Ayuda: SELECT con un único parámetro entero -> array de arrays asociativos
    private static function consulta($conexion, $sql, $id) {
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $filas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $filas;
    }
}
?>