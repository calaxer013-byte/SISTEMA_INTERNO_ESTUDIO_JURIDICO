<?php
require '../config/conexion.php';

$mensaje = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST['nombre'])){
        $mensaje = "<div class='alert alert-danger alert-pro'>
        <i class='fa-solid fa-circle-exclamation'></i> El nombre es obligatorio
        </div>";
    } else {

        $sql = $conexion->prepare("INSERT INTO clientes(nombre,telefono,correo,direccion) VALUES(?,?,?,?)");

        $sql->execute([
            $_POST['nombre'],
            $_POST['telefono'],
            $_POST['correo'],
            $_POST['direccion']
        ]);

        $mensaje = "<div class='alert alert-success alert-pro'>
        <i class='fa-solid fa-badge-check'></i> Cliente registrado correctamente
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<title>Registrar Cliente | Sistema Jurídico</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ========================= */
/* 🌐 BASE */
/* ========================= */

body{
    background: radial-gradient(circle at top,#e2e8f0,#f8fafc);
    font-family: 'Segoe UI', sans-serif;
    min-height:100vh;
    margin:0;
    padding:0;
    overflow-x:hidden;
}

/* ========================= */
/* 📦 CONTENEDOR */
/* ========================= */

.container{
    margin-top:60px;
    max-width:700px;
    width:100%;
    padding-left:15px;
    padding-right:15px;
    box-sizing:border-box;
}

/* ========================= */
/* 🧊 CARD PREMIUM */
/* ========================= */

.card{
    border:none;
    border-radius:20px;
    background:rgba(255,255,255,0.85);
    backdrop-filter: blur(12px);
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    transition:all 0.3s ease;
    width:100%;
}

/* ========================= */
/* 🧠 TITULO */
/* ========================= */

.form-title{
    font-weight:700;
    letter-spacing:0.4px;
}

/* ========================= */
/* ✏️ INPUTS */
/* ========================= */

.form-control{
    border-radius:12px;
    font-size:14px;
    border:1px solid #e2e8f0;
    width:100%;
    box-sizing:border-box;
}

.form-control:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

/* ICONOS INPUT */
.input-group-text{
    border-radius:12px 0 0 12px;
    background:#f8fafc;
    border:1px solid #e2e8f0;
}

/* ========================= */
/* 🔘 BOTONES */
/* ========================= */

.btn{
    border-radius:12px;
    padding:10px 18px;
    font-size:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    transition:all 0.25s ease;
    width:auto;
}

/* BOTÓN PRINCIPAL */
.btn-primary{
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    border:none;
}

/* BOTÓN VOLVER */
.btn-secondary{
    background:#e5e7eb;
    color:#111;
    border:none;
}

/* ========================= */
/* 🔔 ALERTAS */
/* ========================= */

.alert-pro{
    border:none;
    border-radius:12px;
    display:flex;
    align-items:center;
    gap:8px;
    font-weight:500;
}

/* ========================= */
/* 📱 SOLO RESPONSIVE REAL */
/* ========================= */

@media (max-width:768px){

    .container{
        margin-top:20px;
    }

    .card{
        padding:18px !important;
        border-radius:16px;
    }

    .form-title{
        font-size:18px;
        text-align:center;
    }

    .btn{
        width:100%;
    }

    .d-flex{
        flex-direction:column;
        gap:10px;
    }

    .input-group{
        flex-wrap:nowrap;
    }
}

@media (max-width:480px){

    .form-control{
        font-size:13px;
    }

    .input-group-text{
        font-size:13px;
    }
}

</style>

</head>

<body>

<div class="container">

<div class="card shadow p-4">

<h4 class="form-title mb-2">
    <i class="fa-solid fa-user-gear text-primary"></i> Registro de Cliente
</h4>

<p class="text-muted">Sistema de gestión jurídica</p>

<?= $mensaje ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Nombre completo</label>
<div class="input-group">
<span class="input-group-text"><i class="fa-solid fa-user-pen"></i></span>
<input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Pérez" required>
</div>
</div>

<div class="mb-3">
<label class="form-label">Teléfono</label>
<div class="input-group">
<span class="input-group-text"><i class="fa-solid fa-mobile-screen"></i></span>
<input type="tel" name="telefono" class="form-control">
</div>
</div>

<div class="mb-3">
<label class="form-label">Correo electrónico</label>
<div class="input-group">
<span class="input-group-text"><i class="fa-solid fa-envelope-open-text"></i></span>
<input type="email" name="correo" class="form-control">
</div>
</div>

<div class="mb-3">
<label class="form-label">Dirección</label>
<div class="input-group">
<span class="input-group-text"><i class="fa-solid fa-location-crosshairs"></i></span>
<input type="text" name="direccion" class="form-control">
</div>
</div>

<div class="d-flex justify-content-between mt-4">

<a href="listar.php" class="btn btn-secondary">
<i class="fa-solid fa-arrow-left-long"></i> Volver
</a>

<button class="btn btn-primary">
<i class="fa-solid fa-database"></i> Guardar Cliente
</button>

</div>

</form>

</div>

</div>

</body>
</html>