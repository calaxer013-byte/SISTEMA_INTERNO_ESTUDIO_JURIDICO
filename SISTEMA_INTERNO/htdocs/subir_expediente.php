<?php
require 'config/conexion.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $cliente_id = intval($_POST['cliente_id'] ?? 0);

    if($cliente_id <= 0){
        die("Cliente inválido");
    }

    if(isset($_FILES['archivo']) && $_FILES['archivo']['error'] === 0){

        $archivo = $_FILES['archivo'];

        // Extensiones permitidas
        $permitidos = ['pdf','doc','docx','jpg','png','jpeg'];

        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

        if(!in_array($ext, $permitidos)){
            die("Formato de archivo no permitido");
        }

        // Nombre seguro
        $nombre = "EXP_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . "." . $ext;

        $carpeta = __DIR__ . "/uploads/";

        if(!is_dir($carpeta)){
            mkdir($carpeta, 0777, true);
        }

        $rutaFinal = $carpeta . $nombre;
        $rutaBD = "uploads/" . $nombre;

        // Subida segura
        if(move_uploaded_file($archivo['tmp_name'], $rutaFinal)){

            $stmt = $conexion->prepare("
                INSERT INTO expedientes (cliente_id, nombre_archivo, ruta)
                VALUES (?, ?, ?)
            ");

            $stmt->execute([$cliente_id, $nombre, $rutaBD]);

            // mensaje simple para móvil
            header("Location: dashboard.php?ok=1");
            exit();

        } else {
            die("Error al subir archivo. Intente nuevamente.");
        }

    } else {
        die("No se seleccionó archivo válido");
    }
}