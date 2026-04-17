<?php
require 'config/conexion.php';

$mensajes = [];

try {

    $usuarios = [
        [
            "usuario" => "admin",
            "password" => "123456"
        ],
        [
            "usuario" => "evl_abogado",
            "password" => "EVL#Legal2026!Pro"
        ]
    ];

    foreach($usuarios as $u){

        $verificar = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $verificar->execute([$u['usuario']]);

        if($verificar->rowCount() > 0){
            $mensajes[] = [
                "tipo" => "warning",
                "texto" => "El usuario {$u['usuario']} ya existe"
            ];
            continue;
        }

        $password_hash = password_hash($u['password'], PASSWORD_DEFAULT);

        $sql = $conexion->prepare("INSERT INTO usuarios(usuario,password) VALUES(?,?)");
        $sql->execute([$u['usuario'],$password_hash]);

        $mensajes[] = [
            "tipo" => "success",
            "texto" => "Usuario {$u['usuario']} creado correctamente"
        ];
    }

} catch (PDOException $e) {
    $mensajes[] = [
        "tipo" => "danger",
        "texto" => "Error: ".$e->getMessage()
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Creación de Usuarios</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0f172a;
    font-family:'Segoe UI', sans-serif;
    padding:15px;
}

/* CONTENEDOR */
.container-box{
    max-width:600px;
    margin:auto;
}

/* CARD */
.card{
    border:none;
    border-radius:16px;
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
}

/* HEADER */
.header{
    text-align:center;
    color:white;
    margin-bottom:15px;
}

/* MOBILE FIX */
@media(max-width:768px){
    .header h2{
        font-size:18px;
    }
}
</style>
</head>

<body>

<div class="container-box">

<div class="header">
    <h2>Creación de Usuarios</h2>
    <small>Sistema Jurídico EVL</small>
</div>

<div class="card p-3">

<?php foreach($mensajes as $m){ ?>

    <div class="alert alert-<?= $m['tipo'] ?> mb-2">
        <?= $m['texto'] ?>
    </div>

<?php } ?>

<hr>

<h5>🔑 ACCESOS GENERADOS</h5>

<ul class="list-group">
    <li class="list-group-item">
        <b>Admin:</b> admin / 123456
    </li>
    <li class="list-group-item">
        <b>Abogado:</b> evl_abogado / EVL#Legal2026!Pro
    </li>
</ul>

</div>

</div>

</body>
</html>