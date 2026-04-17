<?php
session_start();

// Vaciar variables de sesión
$_SESSION = [];

// Destruir cookie de sesión (MUY IMPORTANTE)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destruir sesión
session_destroy();

// Redireccionar
header("Location: ../index.php");
exit();