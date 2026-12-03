<?php
require_once("models/ProductoDAO.php");
require_once("models/IngredienteDAO.php");

class carritoController {

    // Ver el carrito
    public function index() {
        $lineas = [];
        $total = 0;

        $carrito = $_SESSION['carrito'] ?? [];

        foreach ($carrito as $clave => $item) {
            $producto = ProductoDAO::getById($item['producto_id']);
            if ($producto === null) { continue; }   // producto borrado/desactivado

            // Objetos Ingrediente a partir de los ids guardados
            $quitados = [];
            foreach ($item['quitar'] as $id) {
                $ing = IngredienteDAO::getById($id);
                if ($ing !== null) { $quitados[] = $ing; }
            }
            $extras = [];
            $precioUnitario = $producto->getPrecio();
            foreach ($item['extras'] as $id) {
                $ing = IngredienteDAO::getById($id);
                if ($ing !== null) {
                    $extras[] = $ing;
                    $precioUnitario += $ing->getPrecioExtra();
                }
            }

            $subtotal = $precioUnitario * $item['cantidad'];
            $total += $subtotal;

            $lineas[] = [
                'clave'           => $clave,
                'producto'        => $producto,
                'cantidad'        => $item['cantidad'],
                'quitados'        => $quitados,
                'extras'          => $extras,
                'precio_unitario' => $precioUnitario,
                'subtotal'        => $subtotal,
            ];
        }

        // Los precios llevan IVA incluido: desglosamos
        $base = $total / (1 + iva);
        $cuotaIva = $total - $base;

        $view = "views/carrito/index.php";
        include("views/main.php");
    }

    // Añadir desde el detalle del producto (solo POST)
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location:?controller=carta'); exit;
        }

        // 1. El producto debe existir
        $productoId = $_POST['producto_id'] ?? '';
        if (!ctype_digit($productoId)) {
            header('Location:?controller=carta'); exit;
        }
        $producto = ProductoDAO::getById((int)$productoId);
        if ($producto === null) {
            header('Location:?controller=carta'); exit;
        }

        // 2. Ids de ingredientes VÁLIDOS para este producto (nunca fiarse del POST)
        $validosQuitar = [];
        foreach (IngredienteDAO::getIncluidos($producto->getId()) as $i) {
            $validosQuitar[] = $i->getId();
        }
        $validosExtra = [];
        foreach (IngredienteDAO::getAdicionales($producto->getId()) as $i) {
            $validosExtra[] = $i->getId();
        }

        // 3. Nos quedamos solo con los ids del POST que estén en la lista válida
        $quitar = array_intersect(array_map('intval', (array)($_POST['quitar'] ?? [])), $validosQuitar);
        $extras = array_intersect(array_map('intval', (array)($_POST['extras'] ?? [])), $validosExtra);

        // Si un ingrediente está como "Sin X" y como extra a la vez, gana el extra
        $quitar = array_values(array_diff($quitar, $extras));
        $extras = array_values($extras);
        sort($quitar);
        sort($extras);

        // 4. Cantidad entre 1 y 20
        $cantidad = max(1, min(20, (int)($_POST['cantidad'] ?? 1)));

        // 5. Clave única por producto + personalización: misma combinación = suma cantidad
        $clave = $producto->getId() . '|' . implode(',', $quitar) . '|' . implode(',', $extras);

        if (isset($_SESSION['carrito'][$clave])) {
            $nueva = $_SESSION['carrito'][$clave]['cantidad'] + $cantidad;
            $_SESSION['carrito'][$clave]['cantidad'] = min(20, $nueva);
        } else {
            $_SESSION['carrito'][$clave] = [
                'producto_id' => $producto->getId(),
                'cantidad'    => $cantidad,
                'quitar'      => $quitar,
                'extras'      => $extras,
            ];
        }

        header('Location:?controller=carrito'); exit;   // PRG
    }

    // Quitar una línea (por POST con la clave)
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $clave = $_POST['clave'] ?? '';
            unset($_SESSION['carrito'][$clave]);
        }
        header('Location:?controller=carrito'); exit;
    }
}
?>