<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../config/conexion.php';

/* =========================
   FUNCIONES
========================= */
function limpiar($dato){
    return htmlspecialchars(trim((string)$dato), ENT_QUOTES, 'UTF-8');
}

/* =========================
   📥 OBTENER CASOS
========================= */
$casos = [];
try{
    $stmt = $conexion->query("
        SELECT casos.*, clientes.nombre as cliente 
        FROM casos 
        INNER JOIN clientes ON casos.cliente_id = clientes.id
        ORDER BY casos.id DESC
    ");
    $casos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(Exception $e){
    die("Error al cargar casos");
}

/* =========================
   📥 EXPEDIENTES (CORREGIDO)
========================= */
$expedientes = [];
try{
    $stmt = $conexion->query("
        SELECT e.*, 
               c.tipo as titulo, 
               cl.nombre as cliente
        FROM expedientes e
        LEFT JOIN casos c ON e.caso_id = c.id
        LEFT JOIN clientes cl ON c.cliente_id = cl.id
        ORDER BY e.id DESC
    ");
    $expedientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(Exception $e){
    die("Error al cargar expedientes");
}

/* =========================
   📤 SUBIR ARCHIVO
========================= */
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'])){

    try{

        $caso_id = intval($_POST['caso_id']);

        if($caso_id <= 0){
            throw new Exception("Caso inválido");
        }

        if($_FILES['archivo']['error'] !== 0){
            throw new Exception("Error al subir archivo");
        }

        $archivo = $_FILES['archivo'];

        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $permitidos = ['pdf','doc','docx','jpg','png'];

        if(!in_array($ext,$permitidos)){
            throw new Exception("Formato no permitido");
        }

        if($archivo['size'] > 5 * 1024 * 1024){
            throw new Exception("Máx 5MB");
        }

        $carpeta = __DIR__ . "/../uploads/casos/caso_$caso_id/";

        if(!is_dir($carpeta)){
            mkdir($carpeta,0777,true);
        }

        $nombre = time()."_".uniqid().".".$ext;
        $ruta = $carpeta.$nombre;

        if(!move_uploaded_file($archivo['tmp_name'],$ruta)){
            throw new Exception("Error al guardar archivo");
        }

        $rutaDB = "uploads/casos/caso_$caso_id/$nombre";

        $stmt = $conexion->prepare("
            INSERT INTO expedientes (caso_id, nombre_archivo, ruta)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$caso_id,$nombre,$rutaDB]);

        header("Location: listar.php?ok=1");
        exit();

    }catch(Exception $e){
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Casos | Sistema Jurídico</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background: radial-gradient(circle at top,#e2e8f0,#f8fafc);
    font-family:'Segoe UI';
}
.container{ margin-top:40px; }
.card{
    border:none;
    border-radius:20px;
    background:rgba(255,255,255,0.9);
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
}
.btn-primary{
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    border:none;
}
.table thead{
    background:#0f172a;
    color:white;
}
.badge-status{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}
.abierto{background:#dbeafe;color:#1d4ed8;}
.proceso{background:#fef3c7;color:#b45309;}
.cerrado{background:#dcfce7;color:#166534;}
@media(max-width:768px){
    .header{flex-direction:column;align-items:flex-start;}
}
</style>

</head>

<body>

<div class="container">

<?php if(!empty($error)){ ?>
<div class="alert alert-danger"><?= limpiar($error) ?></div>
<?php } ?>

<?php if(isset($_GET['ok'])){ ?>
<div class="alert alert-success">Documento subido correctamente</div>
<?php } ?>

<div class="card p-4">

<div class="header">
<h4>
<i class="fa-solid fa-scale-balanced text-primary"></i>
Gestión de Casos
</h4>

<a href="agregar.php" class="btn btn-primary btn-sm">
<i class="fa-solid fa-file-circle-plus"></i> Nuevo Caso
</a>
</div>

<input type="text" id="buscar" class="form-control mb-3" placeholder="Buscar casos...">

<div class="table-responsive">

<table class="table align-middle">

<thead>
<tr>
<th>Cliente</th>
<th>Tipo</th>
<th>Estado</th>
<th>Descripción</th>
<th>Fecha</th>
<th>Acciones</th>
</tr>
</thead>

<tbody id="tablaCasos">

<?php foreach($casos as $c){

$estado_id = $c['estado_id'];
$estado = $estado_id == 1 ? 'abierto' : ($estado_id == 2 ? 'en proceso' : 'cerrado');
$clase = $estado == "abierto" ? "abierto" : ($estado == "en proceso" ? "proceso" : "cerrado");
?>

<tr>
<td><strong><?= limpiar($c['cliente']) ?></strong></td>
<td><?= limpiar($c['tipo']) ?></td>

<td>
<span class="badge-status <?= $clase ?>">
<?= limpiar($estado) ?>
</span>
</td>

<td><?= limpiar($c['descripcion']) ?></td>
<td><?= limpiar($c['fecha']) ?></td>

<td>
<a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
<a href="eliminar.php?id=<?= $c['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<!-- SUBIR -->
<div class="card p-3 mt-3">

<h6><i class="fa-solid fa-upload text-primary"></i> Subir Documento</h6>

<form method="POST" enctype="multipart/form-data" class="row g-2">

<div class="col-md-6">
<select name="caso_id" class="form-control" required>
<option value="">Seleccionar Caso</option>
<?php foreach($casos as $c){ ?>
<option value="<?= $c['id'] ?>">
<?= limpiar($c['cliente']) ?> - <?= limpiar($c['tipo']) ?>
</option>
<?php } ?>
</select>
</div>

<div class="col-md-4">
<input type="file" name="archivo" class="form-control" required>
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">
<i class="fa-solid fa-upload"></i>
</button>
</div>

</form>

</div>

<!-- EXPEDIENTES -->
<div class="card p-4 mt-3">

<h6><i class="fa-solid fa-folder-open text-primary"></i> Documentos</h6>

<div class="table-responsive">

<table class="table">

<thead>
<tr>
<th>Cliente</th>
<th>Caso</th>
<th>Archivo</th>
<th>Fecha</th>
</tr>
</thead>

<tbody>

<?php foreach($expedientes as $e){ ?>
<tr>

<td><?= limpiar($e['cliente']) ?></td>
<td><?= limpiar($e['titulo']) ?></td>

<td>
<a href="../<?= $e['ruta'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
Ver
</a>
</td>

<td><?= limpiar($e['fecha'] ?? '---') ?></td>

</tr>
<?php } ?>

</tbody>

</table>

</div>

</div>

<div class="text-end mt-3">
<a href="../dashboard.php" class="btn btn-primary">
<i class="fa-solid fa-arrow-left"></i> Volver al Dashboard
</a>
</div>

</div>

<script>
document.getElementById("buscar").addEventListener("keyup", function(){
let texto = this.value.toLowerCase();
document.querySelectorAll("#tablaCasos tr").forEach(fila=>{
fila.style.display = fila.innerText.toLowerCase().includes(texto) ? "" : "none";
});
});
</script>

</body>
</html>