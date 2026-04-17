<?php
require '../config/conexion.php';

function estadoPago($restante){
    if($restante <= 0){
        return "<span class='badge bg-success px-3 py-2'>Pagado</span>";
    } elseif($restante <= 50){
        return "<span class='badge bg-warning text-dark px-3 py-2'>Por vencer</span>";
    } else {
        return "<span class='badge bg-danger px-3 py-2'>Deuda</span>";
    }
}

/* =========================
   WHATSAPP FIX (IMPORTANTE)
========================= */
function generarWhatsApp($telefono, $mensaje){

    $telefono = preg_replace('/[^0-9]/','',$telefono);

    if(strlen($telefono)==9){
        $telefono = "51".$telefono;
    }

    return "https://wa.me/$telefono?text=".rawurlencode($mensaje);
}

$pagos = $conexion->query("
SELECT p.*, c.nombre, c.telefono, ca.id as caso
FROM pagos p
JOIN clientes c ON p.cliente_id = c.id
JOIN casos ca ON p.caso_id = ca.id
ORDER BY p.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
$restante = 0;

foreach($pagos as $p){
    $total += $p['monto_total'];
    $restante += $p['monto_restante'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Panel de Pagos | Estudio Jurídico</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
    background:#f4f6fb;
    font-family:'Segoe UI';
}

/* HEADER */
.header{
    background:linear-gradient(135deg,#1d4ed8,#3b82f6);
    color:white;
    padding:20px;
    border-radius:18px;
}

/* CARDS */
.card-box{
    background:white;
    border-radius:15px;
    padding:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

/* TABLE */
.table-container{
    background:white;
    border-radius:18px;
    padding:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* RESPONSIVE TABLE FIX */
.table-responsive{
    overflow-x:auto;
    -webkit-overflow-scrolling: touch;
}

/* TABLE HEADER */
.table thead{
    background:#111827;
    color:white;
    white-space: nowrap;
}

/* BUTTON */
.btn{
    border-radius:10px;
    font-weight:500;
}

/* SEARCH */
#buscar{
    border-radius:12px;
    padding:10px;
}

/* PROGRESS */
.progress{
    height:8px;
    border-radius:10px;
    min-width:120px;
}

/* ACTION BUTTONS */
.action-btn{
    width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    transition:0.25s ease;
    box-shadow:0 6px 15px rgba(0,0,0,0.12);
    border:none;
}

/* PAGAR */
.btn-pagar{
    background: linear-gradient(135deg,#f59e0b,#fbbf24);
    color:#111827;
}

/* WHATSAPP */
.btn-whatsapp{
    background: linear-gradient(135deg,#16a34a,#22c55e);
    color:white;
}

/* HOVER */
.btn-pagar:hover,
.btn-whatsapp:hover{
    transform: translateY(-3px) scale(1.06);
    box-shadow:0 10px 20px rgba(0,0,0,0.18);
}

/* =========================
   MOBILE ADAPTATION
========================= */
@media (max-width: 768px){

    .header{
        text-align:center;
        padding:15px;
    }

    .card-box h4{
        font-size:18px;
    }

    table{
        font-size:13px;
    }

    .action-btn{
        width:35px;
        height:35px;
    }

    #buscar{
        width:100% !important;
        margin-top:10px;
    }
}

</style>
</head>

<body class="container py-4">

<!-- HEADER -->
<div class="header mb-4">
    <h3 class="mb-1">Panel de Pagos</h3>
    <small>Estudio Juridico Verastegui & Asociados</small>
</div>

<!-- RESUMEN -->
<div class="row g-3 mb-3">

<div class="col-md-6">
<div class="card-box">
<h6>Total Cobrado</h6>
<h4>S/ <?= number_format($total,2) ?></h4>
</div>
</div>

<div class="col-md-6">
<div class="card-box">
<h6>Total Pendiente</h6>
<h4 class="text-danger">S/ <?= number_format($restante,2) ?></h4>
</div>
</div>

</div>

<!-- BOTONES -->
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">

<div>

<a href="../dashboard.php" class="btn btn-primary">
<i class="fa fa-chart-line"></i> Dashboard
</a>

<a href="agregar.php" class="btn btn-success">
<i class="fa fa-plus"></i> Nueva Deuda
</a>

<a href="reporte_pdf.php" target="_blank" class="btn btn-danger">
<i class="fa fa-file-pdf"></i> PDF
</a>

</div>

<input type="text" id="buscar" class="form-control w-auto" placeholder="Buscar cliente...">

</div>

<!-- TABLE -->
<div class="table-container">

<div class="table-responsive">

<table class="table align-middle">

<thead>
<tr>
<th>Cliente</th>
<th>Caso</th>
<th>Total</th>
<th>Restante</th>
<th>Progreso</th>
<th>Estado</th>
<th>Acciones</th>
</tr>
</thead>

<tbody id="tabla">

<?php foreach($pagos as $p){

if($p['monto_restante'] > 0){

$mensaje =
"ESTUDIO JURIDICO VERASTEGUI Y ASOCIADOS\n\n"
."Estimado(a) ".$p['nombre']."\n\n"
."Caso N ".$p['caso']."\n"
."Saldo pendiente: S/ ".number_format($p['monto_restante'],2)."\n\n"
."Solicitamos regularizar su pago a la brevedad.\n\n"
."Administracion";

} else {

$mensaje =
"ESTUDIO JURIDICO VERASTEGUI Y ASOCIADOS\n\n"
."Estimado(a) ".$p['nombre']."\n\n"
."Su caso N ".$p['caso']." ha sido cancelado totalmente.\n\n"
."Gracias por su cumplimiento.\n\n"
."Administracion";
}

$link = generarWhatsApp($p['telefono'],$mensaje);

$progreso = ($p['monto_total'] > 0)
? 100 - (($p['monto_restante'] / $p['monto_total']) * 100)
: 0;
?>

<tr>

<td><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
<td>#<?= $p['caso'] ?></td>

<td>S/ <?= number_format($p['monto_total'],2) ?></td>

<td class="text-danger">
S/ <?= number_format($p['monto_restante'],2) ?>
</td>

<td style="width:160px">
<div class="progress">
<div class="progress-bar bg-success" style="width:<?= $progreso ?>%"></div>
</div>
<small><?= round($progreso) ?>%</small>
</td>

<td><?= estadoPago($p['monto_restante']) ?></td>

<td>

<div class="d-flex gap-2 justify-content-center">

<a href="pagar.php?id=<?= $p['id'] ?>" 
   class="action-btn btn-pagar"
   title="Pagar">
   <i class="fa-solid fa-hand-holding-dollar"></i>
</a>

<a href="<?= $link ?>" 
   target="_blank" 
   class="action-btn btn-whatsapp"
   title="WhatsApp">
   <i class="fa-brands fa-whatsapp"></i>
</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script>

document.getElementById("buscar").addEventListener("keyup", function(){
let texto = this.value.toLowerCase();

document.querySelectorAll("#tabla tr").forEach(fila=>{
fila.style.display = fila.innerText.toLowerCase().includes(texto) ? "" : "none";
});
});

</script>

</body>
</html>