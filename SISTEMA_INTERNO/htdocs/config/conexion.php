<?php
// 🔒 CONFIGURACIÓN
$host = "sql201.infinityfree.com";
$db   = "if0_41423350_sistema_legal";
$user = "if0_41423350";
$pass = "abogados2026";

try {

    $conexion = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    // ⚙️ CONFIGURACIÓN PRO
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conexion->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // 🔥 IMPORTANTE → evita problemas de zona horaria
    $conexion->exec("SET time_zone = '-05:00'");

    // 🔥 IMPORTANTE → evita problemas con acentos
    $conexion->exec("SET NAMES 'utf8mb4'");

} catch (PDOException $e) {

    // LOG REAL (para depuración)
    error_log("Error BD: " . $e->getMessage());

    // MENSAJE SEGURO
    die("Error de conexión a la base de datos.");
}
?>