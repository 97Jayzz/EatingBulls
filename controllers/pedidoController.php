<?php
require_once("models/PedidoDAO.php");

class pedidoController {

    // Mis pedidos (el último sale arriba)
    public function index() {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location:?controller=usuario&action=login'); exit;
        }

        $pedidos = PedidoDAO::getByUsuario($_SESSION['usuario_id']);

        $view = "views/pedidos/index.php";
        include("views/main.php");
    }
}
?>