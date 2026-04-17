<?php
require '../config/conexion.php';

$id = intval($_GET['id']);

$pago = $conexion->query("SELECT * FROM pagos WHERE id=$id")->fetch(PDO::FETCH_ASSOC);

if(!$pago){
    die("Pago no encontrado");
}

if($_POST){

$monto = floatval($_POST['monto']);

if($monto <= 0){
    die("Monto inválido");
}

$nuevo = $pago['monto_restante'] - $monto;

if($nuevo < 0){
    $nuevo = 0;
}

$stmt = $conexion->prepare("
UPDATE pagos SET monto_restante=? WHERE id=?
");
$stmt->execute([$nuevo,$id]);

header("Location:listar.php");
exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registrar Pago | Sistema Jurídico</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
    background: radial-gradient(circle at top,#e2e8f0,#f8fafc);
    font-family:'Segoe UI';
}

/* CONTENEDOR */
.container{
    max-width:500px;
}

/* CARD */
.card{
    border:none;
    border-radius:20px;
    background:rgba(255,255,255,0.95);
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
    padding:25px;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-3px);
}

/* INPUT */
.form-control{
    border-radius:12px;
    padding:12px;
    font-size:14px;
}

.form-control:focus{
    border-color:#16a34a;
    box-shadow:0 0 0 3px rgba(22,163,74,0.15);
}

/* BOTÓN */
.btn-success{
    background:linear-gradient(135deg,#16a34a,#166534);
    border:none;
    border-radius:12px;
    padding:10px;
    transition:0.3s;
}

.btn-success:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(22,163,74,0.3);
}

/* VOLVER */
.btn-back{
    background:#64748b;
    color:white;
    border-radius:12px;
}

.btn-back:hover{
    background:#334155;
    color:white;
}

/* MONTO BOX */
.monto-box{
    background:#f1f5f9;
    border-radius:12px;
    padding:15px;
    text-align:center;
    margin-bottom:15px;
}

.monto-box strong{
    font-size:22px;
    color:#16a34a;
}

/* =========================
   RESPONSIVE MOBILE FIX
========================= */
@media(max-width:768px){

    .container{
        padding:15px;
    }

    .card{
        padding:18px;
        border-radius:15px;
    }

    h4{
        font-size:18px;
        text-align:center;
    }

    .monto-box strong{
        font-size:20px;
    }

    .d-flex{
        flex-direction:column;
        gap:10px;
    }

    .btn{
        width:100%;
    }

    .input-group{
        flex-direction:row;
    }
}

</style>
</head>

<body>

<div class="container mt-5">

<div class="card">

<h4 class="mb-3 text-center">
<i class="fa-solid fa-hand-holding-dollar text-success"></i>
Registrar Pago
</h4>

<p class="text-muted text-center">Ingrese el monto que el cliente está pagando</p>

<!-- RESTANTE -->
<div class="monto-box">
Restante actual<br>
<strong>S/ <?= number_format($pago['monto_restante'],2) ?></strong>
</div>

<form method="POST" id="form">

<!-- MONTO -->
<div class="mb-3">
<label>Monto a pagar</label>
<div class="input-group">
<span class="input-group-text">S/</span>
<input type="number" step="0.01" name="monto" id="monto" class="form-control" placeholder="0.00" required>
</div>
<small class="text-muted">Ingrese solo lo que está pagando ahora</small>
</div>

<!-- BOTONES -->
<div class="d-flex justify-content-between mt-4">

<a href="listar.php" class="btn btn-back">
<i class="fa-solid fa-arrow-left"></i> Volver
</a>

<button class="btn btn-success" id="btnGuardar">
<i class="fa-solid fa-check"></i> Registrar Pago
</button>

</div>

</form>

</div>

</div>

<script>

// VALIDACIÓN
document.getElementById("form").addEventListener("submit", function(e){

let monto = parseFloat(document.getElementById("monto").value);
let restante = <?= $pago['monto_restante'] ?>;
let btn = document.getElementById("btnGuardar");

if(monto <= 0){
    e.preventDefault();
    alert("El monto debe ser mayor a 0");
    return;
}

if(monto > restante){
    e.preventDefault();
    alert("No puedes pagar más del monto restante");
    return;
}

btn.innerHTML = "<i class='fa fa-spinner fa-spin'></i> Procesando...";
btn.disabled = true;

});

</script>

</body>
</html>