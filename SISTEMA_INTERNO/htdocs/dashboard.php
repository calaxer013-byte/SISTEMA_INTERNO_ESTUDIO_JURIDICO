<?php
declare(strict_types=1);

session_start();

if(!isset($_SESSION['usuario'])){
    header("Location:index.php");
    exit();
}

if(isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)){
    session_unset();
    session_destroy();
    header("Location:index.php?timeout=1");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

session_regenerate_id(true);

require 'config/conexion.php';

if(file_exists('config/configuracion.php')){
    require 'config/configuracion.php';
}

if(!isset($config)){
    $config = [
        'nombre' => 'EVL Legal System',
        'logo' => 'assets/logo.png'
    ];
}

function getStats(PDO $db): array {
    try {
        $clientes = (int)$db->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
        $casos = (int)$db->query("SELECT COUNT(*) FROM casos")->fetchColumn();
        $expedientes = (int)$db->query("SELECT COUNT(*) FROM expedientes")->fetchColumn();

        $abiertos = (int)$db->query("SELECT COUNT(*) FROM casos c INNER JOIN estados_caso e ON c.estado_id = e.id WHERE LOWER(e.nombre)='abierto'")->fetchColumn();
        $proceso = (int)$db->query("SELECT COUNT(*) FROM casos c INNER JOIN estados_caso e ON c.estado_id = e.id WHERE LOWER(e.nombre)='en proceso'")->fetchColumn();
        $cerrados = (int)$db->query("SELECT COUNT(*) FROM casos c INNER JOIN estados_caso e ON c.estado_id = e.id WHERE LOWER(e.nombre)='cerrado'")->fetchColumn();

        return compact('clientes','casos','expedientes','abiertos','proceso','cerrados');

    } catch (Exception $e) {
        return ['clientes'=>0,'casos'=>0,'expedientes'=>0,'abiertos'=>0,'proceso'=>0,'cerrados'=>0];
    }
}

function getRecent(PDO $db): array {
    return $db->query("
        SELECT cl.nombre AS cliente, e.nombre AS estado, c.fecha
        FROM casos c
        LEFT JOIN clientes cl ON c.cliente_id = cl.id
        LEFT JOIN estados_caso e ON c.estado_id = e.id
        ORDER BY c.id DESC LIMIT 10
    ")->fetchAll();
}

$stats = getStats($conexion);
$recent = getRecent($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard | <?= htmlspecialchars($config['nombre']) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#eef2f7;
    font-family:'Segoe UI';
}

/* DARK */
body.dark{background:#0f172a;color:#e2e8f0;}
body.dark .card{background:#1e293b;color:#e2e8f0;}
body.dark .topbar{background:#1e293b;}
body.dark .sidebar{background:#020617;}

/* SIDEBAR */
.sidebar{
    width:260px;
    position:fixed;
    height:100%;
    background:#0f172a;
    color:#cbd5e1;
    padding:20px;
    transition:0.3s;
    left:0;
    z-index:1000;
}

.sidebar a{
    display:flex;
    gap:10px;
    padding:12px;
    border-radius:10px;
    color:#cbd5e1;
    text-decoration:none;
}
.sidebar a:hover{background:#2563eb;}

.main{margin-left:260px;}

/* TOPBAR */
.topbar{
    background:white;
    padding:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* CARDS */
.card{
    border:none;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.stat{font-size:30px;font-weight:bold;}

/* ☰ BOTÓN MENU */
.menu-btn{
    display:none;
    font-size:24px;
    cursor:pointer;
}

/* OVERLAY */
.overlay{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    z-index:999;
}

/* MOBILE */
@media(max-width:992px){

    .sidebar{
        left:-260px;
    }

    .sidebar.active{
        left:0;
    }

    .main{
        margin-left:0;
    }

    .menu-btn{
        display:block;
    }

    .overlay.active{
        display:block;
    }
}

</style>
</head>

<body>

<!-- OVERLAY -->
<div class="overlay" id="overlay" onclick="closeMenu()"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<div class="text-center mb-3">
<img src="<?= htmlspecialchars($config['logo']) ?>" width="70">
<h6 class="text-white mt-2"><?= htmlspecialchars($config['nombre']) ?></h6>
</div>

<hr>

<p class="text-center"><?= htmlspecialchars($_SESSION['usuario']) ?></p>

<a href="#"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
<a href="clientes/listar.php"><i class="fa-solid fa-users"></i> Clientes</a>
<a href="casos/listar.php"><i class="fa-solid fa-scale-balanced"></i> Casos</a>
<a href="pagos/listar.php"><i class="fa-solid fa-money-bill-wave"></i> Pagos</a>
<a href="configuracion.php"><i class="fa-solid fa-gear"></i> Configuración</a>

<a href="#" onclick="toggleDark()">
<i class="fa-solid fa-moon"></i> Modo Oscuro
</a>

<a href="auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>

</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
<div class="d-flex align-items-center gap-2">
<i class="fa fa-bars menu-btn" onclick="toggleMenu()"></i>
<strong>Panel Jurídico</strong>
</div>
<span id="fecha"></span>
</div>

<div class="container mt-4">

<h5>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></h5>

<div class="row g-3">

<div class="col-md-3 col-6"><div class="card p-3 text-center"><h6>Clientes</h6><div class="stat"><?= $stats['clientes'] ?></div></div></div>
<div class="col-md-3 col-6"><div class="card p-3 text-center"><h6>Casos</h6><div class="stat"><?= $stats['casos'] ?></div></div></div>
<div class="col-md-3 col-6"><div class="card p-3 text-center"><h6>Expedientes</h6><div class="stat"><?= $stats['expedientes'] ?></div></div></div>
<div class="col-md-3 col-6"><div class="card p-3 text-center"><h6>Abiertos</h6><div class="stat"><?= $stats['abiertos'] ?></div></div></div>

</div>

<div class="card mt-4 p-3">
<h6>Estado de Casos</h6>
<canvas id="chart"></canvas>
</div>

</div>
</div>

<script>

function toggleMenu(){
    document.getElementById("sidebar").classList.add("active");
    document.getElementById("overlay").classList.add("active");
}

function closeMenu(){
    document.getElementById("sidebar").classList.remove("active");
    document.getElementById("overlay").classList.remove("active");
}

/* cerrar al hacer click fuera */
document.addEventListener("click", function(e){
    let sidebar = document.getElementById("sidebar");
    let btn = document.querySelector(".menu-btn");

    if(!sidebar.contains(e.target) && !btn.contains(e.target)){
        closeMenu();
    }
});

setInterval(()=>{
document.getElementById("fecha").innerText=new Date().toLocaleString();
},1000);

function toggleDark(){
document.body.classList.toggle("dark");
localStorage.setItem("modo", document.body.classList.contains("dark") ? "dark" : "light");
}

if(localStorage.getItem("modo")==="dark"){
document.body.classList.add("dark");
}

new Chart(document.getElementById("chart"),{
type:'doughnut',
data:{
labels:['Abiertos','Proceso','Cerrados'],
datasets:[{
data:[
<?= $stats['abiertos'] ?>,
<?= $stats['proceso'] ?>,
<?= $stats['cerrados'] ?>
]
}]
}
});

</script>

</body>
</html>