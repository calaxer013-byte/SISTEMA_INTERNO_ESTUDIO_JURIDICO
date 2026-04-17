<?php
require '../config/conexion.php';

$clientes = $conexion->query("SELECT * FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
$casos = $conexion->query("SELECT * FROM casos")->fetchAll(PDO::FETCH_ASSOC);

if($_POST){

$monto = floatval($_POST['monto_total']);

$stmt = $conexion->prepare("
INSERT INTO pagos (cliente_id, caso_id, monto_total, monto_restante)
VALUES (?,?,?,?)
");

$stmt->execute([
$_POST['cliente_id'],
$_POST['caso_id'],
$monto,
$monto
]);

header("Location:listar.php");
exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registrar Deuda | Sistema Jurídico</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
    background: radial-gradient(circle at top,#e2e8f0,#f8fafc);
    font-family:'Segoe UI';
}

/* CONTENEDOR */
.container{
    max-width:650px;
}

/* CARD */
.card{
    border:none;
    border-radius:20px;
    background:rgba(255,255,255,0.95);
    box-shadow:0 25px 60px rgba(0,0,0,0.08);
    padding:30px;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-4px);
}

/* INPUTS */
.form-control, .form-select{
    border-radius:12px;
    padding:12px;
    font-size:14px;
}

.form-control:focus, .form-select:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

/* BOTÓN GUARDAR */
.btn-primary{
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    border:none;
    border-radius:12px;
    padding:10px 15px;
    transition:0.3s;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(37,99,235,0.3);
}

/* VOLVER */
.btn-back{
    background:#64748b;
    color:white;
    border-radius:12px;
    transition:0.2s;
}

.btn-back:hover{
    background:#334155;
    color:white;
}

/* LABEL */
label{
    font-weight:500;
}

/* PREVIEW MONTO */
.preview{
    background:linear-gradient(135deg,#f1f5f9,#e2e8f0);
    border-radius:12px;
    padding:12px;
    text-align:center;
    margin-top:10px;
    font-weight:500;
}

.preview strong{
    font-size:22px;
    color:#1d4ed8;
}

/* ICON EN TITLE */
h4 i{
    margin-right:8px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .d-flex{
        flex-direction:column;
        gap:10px;
    }

    .card{
        padding:20px;
    }
}

</style>
</head>

<body>

<div class="container mt-5">

<div class="card">

<h4 class="mb-2">
<i class="fa-solid fa-money-bill-wave text-primary"></i>
Registrar Deuda
</h4>

<p class="text-muted">Complete los datos financieros del cliente</p>

<form method="POST" id="form">

<!-- CLIENTE -->
<div class="mb-3">
<label>Cliente</label>
<select name="cliente_id" class="form-select" required>
<option value="">Seleccione cliente</option>
<?php foreach($clientes as $c){ ?>
<option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
<?php } ?>
</select>
</div>

<!-- CASO -->
<div class="mb-3">
<label>Caso</label>
<select name="caso_id" class="form-select" required>
<option value="">Seleccione caso</option>
<?php foreach($casos as $c){ ?>
<option value="<?= $c['id'] ?>">Caso #<?= $c['id'] ?></option>
<?php } ?>
</select>
</div>

<!-- MONTO -->
<div class="mb-3">
<label>Monto Total</label>

<div class="input-group">
<span class="input-group-text">S/</span>
<input type="number" step="0.01" name="monto_total" id="monto" class="form-control" placeholder="0.00" required>
</div>

<div class="preview mt-2" id="preview">
Monto registrado: <strong>S/ 0.00</strong>
</div>

<small class="text-muted">Este será el monto total del servicio</small>
</div>

<!-- BOTONES -->
<div class="d-flex justify-content-between mt-4">

<a href="listar.php" class="btn btn-back">
<i class="fa-solid fa-arrow-left"></i> Volver
</a>

<button class="btn btn-primary" id="btnGuardar">
<i class="fa-solid fa-floppy-disk"></i> Guardar
</button>

</div>

</form>

</div>

</div>

<script>

// PREVIEW DINÁMICO
let montoInput = document.getElementById("monto");
let preview = document.getElementById("preview");

montoInput.addEventListener("input", function(){
    let val = parseFloat(this.value) || 0;
    preview.innerHTML = "Monto registrado: <strong>S/ " + val.toFixed(2) + "</strong>";
});

// VALIDACIÓN
document.getElementById("form").addEventListener("submit", function(e){

let monto = parseFloat(montoInput.value);
let btn = document.getElementById("btnGuardar");

if(monto <= 0){
    e.preventDefault();
    alert("El monto debe ser mayor a 0");
    return;
}

btn.innerHTML = "<i class='fa fa-spinner fa-spin'></i> Guardando...";
btn.disabled = true;

});

</script>

</body>
</html>