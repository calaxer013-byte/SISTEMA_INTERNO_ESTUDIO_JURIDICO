<?php
session_start();
require '../config/conexion.php';

// Seguridad básica de sesión
session_regenerate_id(true);

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validación
    if(empty($usuario) || empty($password)){
        header("Location: ../index.php?error=1");
        exit();
    }

    try {

        $sql = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = ? LIMIT 1");
        $sql->execute([$usuario]);

        $user = $sql->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){

            // CREAR SESIÓN SEGURA
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['login'] = true;
            $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
            $_SESSION['ua'] = $_SERVER['HTTP_USER_AGENT'];

            header("Location: ../dashboard.php");
            exit();

        } else {
            header("Location: ../index.php?error=2");
            exit();
        }

    } catch (PDOException $e){
        header("Location: ../index.php?error=3");
        exit();
    }

} else {
    header("Location: ../index.php");
    exit();
}