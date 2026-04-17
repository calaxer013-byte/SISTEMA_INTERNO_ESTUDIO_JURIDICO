<?php
session_start();
require 'config/conexion.php';

if(!isset($_SESSION['usuario'])){
    header("Location:index.php");
    exit();
}

if(empty($_SESSION['token'])){
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$mensaje = "";

if(isset($_POST['cambiar_password'])){

    if(!hash_equals($_SESSION['token'], $_POST['token'])){
        die("Acceso no permitido");
    }

    $actual = trim($_POST['actual']);
    $nueva = trim($_POST['nueva']);
    $confirmar = trim($_POST['confirmar']);

    if(empty($actual) || empty($nueva) || empty($confirmar)){
        $mensaje = "<div class='alert alert-danger'>Todos los campos son obligatorios</div>";
    }
    elseif(strlen($nueva) < 8){
        $mensaje = "<div class='alert alert-warning'>Mínimo 8 caracteres</div>";
    }
    elseif($nueva !== $confirmar){
        $mensaje = "<div class='alert alert-danger'>No coinciden</div>";
    }
    else{

        $sql = $conexion->prepare("SELECT * FROM usuarios WHERE usuario=?");
        $sql->execute([$_SESSION['usuario']]);
        $user = $sql->fetch();

        if($user && password_verify($actual, $user['password'])){

            $nueva_hash = password_hash($nueva, PASSWORD_DEFAULT);

            $update = $conexion->prepare("UPDATE usuarios SET password=? WHERE usuario=?");
            $update->execute([$nueva_hash, $_SESSION['usuario']]);

            $mensaje = "<div class='alert alert-success'>Contraseña actualizada correctamente</div>";

        } else {
            $mensaje = "<div class='alert alert-danger'>Contraseña incorrecta</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Configuración PRO</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --primary:#4f46e5;
    --bg:#f1f5f9;
    --card:#ffffff;
}

body{
    background: var(--bg);
    font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
.header{
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    padding: 15px 20px;
    border-bottom: 1px solid rgba(0,0,0,0.1);
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
}

/* CARD */
.card{
    border-radius: 18px;
    border: none;
    background: var(--card);
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    transition: 0.3s;
}

/* BOTÓN */
.btn-primary{
    background: var(--primary);
    border: none;
    border-radius: 10px;
}

/* INPUT */
.form-control{
    border-radius: 10px;
    padding: 12px;
}

/* PASSWORD STRENGTH */
.strength{
    height:6px;
    border-radius:5px;
    margin-top:5px;
    background:#ddd;
}
.strength div{
    height:100%;
    border-radius:5px;
    width:0%;
    transition:0.3s;
}

/* PERFIL ICON */
.profile-icon{
    font-size:3rem;
}

/* RESPONSIVE */
@media(max-width:768px){

    .header{
        flex-direction:column;
        text-align:center;
    }

    .container-fluid{
        padding-left:12px !important;
        padding-right:12px !important;
    }

    .card{
        padding:15px !important;
    }

    .profile-icon{
        font-size:2.5rem;
    }

    .btn{
        width:100%;
    }
}
</style>

</head>

<body>

<div class="header">
    <h5 class="mb-0"><i class="fa-solid fa-gear"></i> Configuración PRO</h5>
    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Volver</a>
</div>

<div class="container-fluid mt-3">

<?= $mensaje ?>

<div class="row g-3">

<!-- PERFIL -->
<div class="col-12 col-md-4">
<div class="card p-3 text-center">

<i class="fa-solid fa-user profile-icon mb-2 text-primary"></i>

<h6><?= htmlspecialchars($_SESSION['usuario']); ?></h6>

<hr>

<p class="mb-1">EVL Abogados</p>
<p class="text-success mb-0">Sistema Activo</p>

</div>
</div>

<!-- CAMBIO PASSWORD -->
<div class="col-12 col-md-8">
<div class="card p-3">

<h6 class="mb-3">Cambiar contraseña</h6>

<form method="POST">

<input type="hidden" name="token" value="<?= $_SESSION['token']; ?>">

<input type="password" name="actual" class="form-control mb-3" placeholder="Contraseña actual" required>

<div class="input-group mb-2">
<input type="password" name="nueva" id="nueva" class="form-control" placeholder="Nueva contraseña" required>
<span class="input-group-text" onclick="toggle('nueva')"><i class="fa fa-eye"></i></span>
</div>

<div class="strength"><div id="bar"></div></div>

<input type="password" name="confirmar" class="form-control mt-3" placeholder="Confirmar contraseña" required>

<button name="cambiar_password" class="btn btn-primary w-100 mt-4">
Actualizar contraseña
</button>

</form>

</div>
</div>

</div>

</div>

<script>

function toggle(id){
    let input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
}

document.getElementById("nueva").addEventListener("input", function(){
    let val = this.value;
    let bar = document.getElementById("bar");

    let strength = 0;

    if(val.length >= 8) strength++;
    if(/[A-Z]/.test(val)) strength++;
    if(/[0-9]/.test(val)) strength++;
    if(/[@$!%*?&]/.test(val)) strength++;

    let width = (strength / 4) * 100;
    bar.style.width = width + "%";

    if(width < 50){
        bar.style.background = "red";
    } else if(width < 75){
        bar.style.background = "orange";
    } else {
        bar.style.background = "green";
    }
});

</script>

</body>
</html>