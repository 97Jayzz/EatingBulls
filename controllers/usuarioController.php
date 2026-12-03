<?php

require_once("models/UsuarioDAO.php");

class usuarioController{
    public function login(){
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $usuario = UsuarioDAO::getByEmail($email);

            if ($usuario !== null && password_verify($password, $usuario->getPassword())){
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $usuario->getId();
                $_SESSION['nombre_user'] = $usuario->getNombre();
                $_SESSION['rol_user'] = $usuario->getRol();
                header('Location:?controller=carta');
                exit;
            }

            $error = "Hay un error en los valores introducidos";
        }

        $view = "views/usuarios/login.php";
        include("views/main.php");
    }

    public function registro(){
        $errores = [];
        $datos = ['nombre' => '', 'email' => '', 'telefono' => '', 'direccion' => '', 'fecha_nacimiento' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $fecha = trim($_POST['fecha_nacimiento'] ?? '');

            //VALIDACIONES
            if ($nombre === ''){
                $errores[] = "El nombre es obligatorio";
            }

            if ($email === ''){
                $errores[] = "El email es obligatorio";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
                $errores[] = "El email no tiene un formato válido";
            } elseif (UsuarioDAO::getByEmail($email) !== null){
                $errores[] = "Ya existe una cuenta con este email";
            }

            if ($password === ''){
                $errores[] = "La contraseña es obligatoria";
            } elseif (strlen($password) < 6){
                $errores[] = "La contraseña debe tener al menos 6 caracteres";
            } elseif ($password !== $password2){
                $errores[] = "Las contraseñas no coinciden";
            }

            // SI TODO ESTA BIEN
            if (empty($errores)){
                $telefono = ($telefono === '') ? null : $telefono;
                $direccion = ($direccion === '') ? null : $direccion;
                $fecha = ($fecha === '') ? null : $fecha;

                $ok = UsuarioDAO::insert($nombre, $email, $password, $telefono, $direccion, $fecha);

                if ($ok){
                    header('Location:?controller=usuario&action=login');
                    exit;
                }

                $errores[] = "No se ha podido crear la cuenta";
            }

            // si hay errores devolver lo escrito
            $datos =[
                'nombre' => $nombre,
                'email' => $email,
                'telefono' => $telefono,
                'direccion' => $direccion,
                'fecha_nacimiento' => $fecha
            ];

        }

        $view = "views/usuarios/registro.php";
    include("views/main.php");
    }

    public function logout(){
        session_unset();
        session_destroy();
        header('Location:?controller=carta');
        exit();

    }
}

?>