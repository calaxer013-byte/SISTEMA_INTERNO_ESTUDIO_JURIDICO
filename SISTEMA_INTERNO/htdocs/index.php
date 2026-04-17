<?php 
session_start();

// Mensajes de error
$error = "";
if(isset($_GET['error'])){
    if($_GET['error'] == 1){
        $error = "Complete todos los campos";
    } elseif($_GET['error'] == 2){
        $error = "Usuario o contraseña incorrectos";
    } elseif($_GET['error'] == 3){
        $error = "Error del sistema";
    }
}

// Logo
$logo = "https://verasteguiabogadospanel.ct.ws/assets/logo.png";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Acceso al Sistema</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background: radial-gradient(circle at top, #0f2027, #203a43, #2c5364);
    min-height: 100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI', sans-serif;
    padding:15px;
}

/* CARD */
.card{
    border-radius:18px;
    box-shadow:0 20px 60px rgba(0,0,0,0.45);
    width:100%;
    max-width:420px;
    border:none;
    padding:25px;
    backdrop-filter: blur(10px);
}

/* LOGO */
.logo{
    width:75px;
    height:75px;
    object-fit:contain;
}

/* INPUTS */
.input-group-text{
    background:#f1f5f9;
    border:none;
    border-radius:10px 0 0 10px;
}

.form-control{
    border-radius:10px;
    padding:12px;
}

.form-control:focus{
    box-shadow:0 0 0 3px rgba(13,110,253,0.2);
}

/* BOTÓN */
.btn-login{
    background:linear-gradient(135deg,#0d6efd,#1d4ed8);
    color:white;
    border:none;
    border-radius:10px;
    padding:10px;
    font-weight:500;
    transition:0.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(13,110,253,0.3);
}

/* TEXTO */
small{
    font-size:12px;
}

/* RESPONSIVE */
@media(max-width:480px){
    .card{
        padding:20px;
        border-radius:14px;
    }
}
</style>

</head>

<body>

<div class="card">

<div class="text-center mb-3">
    <img src="<?php echo $logo; ?>" class="logo mb-2">
    <h5 class="mb-0">Panel Jurídico</h5>
    <small class="text-muted">Acceso restringido</small>
</div>

<!-- MENSAJE ERROR -->
<?php if($error != ""){ ?>
<div class="alert alert-danger py-2">
    <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error; ?>
</div>
<?php } ?>

<form action="auth/procesar_login.php" method="POST">

<!-- USUARIO -->
<div class="mb-3">
    <label class="form-label">Usuario</label>
    <div class="input-group">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" name="usuario" class="form-control" required>
    </div>
</div>

<!-- PASSWORD -->
<div class="mb-3">
    <label class="form-label">Contraseña</label>
    <div class="input-group">
        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
        <input type="password" name="password" class="form-control" required>
    </div>
</div>

<div class="d-grid mt-3">
    <button class="btn btn-login">
        <i class="fa-solid fa-right-to-bracket"></i> Ingresar
    </button>
</div>

</form>

</div>

</body>
</html>