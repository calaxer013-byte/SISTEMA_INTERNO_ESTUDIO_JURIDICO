<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../config/conexion.php';

/* CONFIG IA */
$OPENAI_API_KEY = "TU_API_KEY_AQUI";

function limpiar($dato){
    return htmlspecialchars(trim((string)$dato), ENT_QUOTES, 'UTF-8');
}

function generarWhatsApp($telefono, $mensaje){
    $telefono = preg_replace('/[^0-9]/','',$telefono);
    if(strlen($telefono) == 9){
        $telefono = "51".$telefono;
    }
    return "https://wa.me/$telefono?text=".urlencode($mensaje);
}

function clasificarIA($nombreArchivo, $apiKey){
    if(empty($apiKey) || $apiKey == "TU_API_KEY_AQUI"){
        return "Documento";
    }

    $prompt = "Clasifica este documento legal: Demanda, Contrato, Prueba, Resolucion u Otro. Archivo: ".$nombreArchivo;

    $data = [
        "model" => "gpt-4o-mini",
        "messages" => [
            ["role"=>"user","content"=>$prompt]
        ]
    ];

    $ch = curl_init("https://api.openai.com/v1/chat/completions");

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer ".$apiKey
        ]
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    return $result['choices'][0]['message']['content'] ?? "Documento";
}

$clientes = $conexion->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

$expedientes = $conexion->query("
    SELECT e.*, c.nombre, c.telefono
    FROM expedientes e
    JOIN clientes c ON e.id = c.id
    ORDER BY e.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$error = "";
$linkWhatsApp = "";

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['archivo'])){

    try{

        $cliente_id = intval($_POST['cliente_id']);

        if($cliente_id <= 0){
            throw new Exception("Cliente inválido");
        }

        $archivo = $_FILES['archivo'];
        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $permitidos = ['pdf','doc','docx','jpg','png'];

        if(!in_array($ext,$permitidos)){
            throw new Exception("Formato no permitido");
        }

        $carpeta = __DIR__."/../uploads/cliente_$cliente_id/";
        if(!is_dir($carpeta)){
            mkdir($carpeta,0777,true);
        }

        $nombre = time()."_".uniqid().".".$ext;
        $ruta = $carpeta.$nombre;

        if(!move_uploaded_file($archivo['tmp_name'],$ruta)){
            throw new Exception("Error al subir archivo");
        }

        $tipo = clasificarIA($archivo['name'], $OPENAI_API_KEY);
        $rutaDB = "uploads/cliente_$cliente_id/$nombre";

        $stmt = $conexion->prepare("
            INSERT INTO expedientes (id,nombre_archivo,ruta,tipo_documento)
            VALUES (?,?,?,?)
        ");
        $stmt->execute([$cliente_id,$nombre,$rutaDB,$tipo]);

        $cliente = $conexion->query("SELECT nombre, telefono FROM clientes WHERE id=$cliente_id")->fetch(PDO::FETCH_ASSOC);

        if($cliente){
            $mensaje = "Nuevo documento registrado: ".$nombre;
            $linkWhatsApp = generarWhatsApp($cliente['telefono'],$mensaje);
        }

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
<title>Sistema Jurídico PRO</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background:#f1f5f9;
    font-family:'Segoe UI';
}

/* CONTENEDOR */
.container{
    max-width:1100px;
}

/* CARD */
.card{
    border:none;
    border-radius:18px;
    background:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* DRIVE GRID */
.drive{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:12px;
}

/* CARD FILE */
.file-card{
    padding:12px;
    border-radius:14px;
    background:#fff;
    box-shadow:0 5px 15px rgba(0,0,0,0.06);
    transition:0.3s;
}

.file-card:hover{
    transform:translateY(-4px);
}

/* BOTONES */
.btn{
    border-radius:10px;
}

/* MOBILE */
@media(max-width:768px){

    .drive{
        grid-template-columns:1fr;
    }

    .file-card iframe{
        height:160px;
    }

    form .col-md-5,
    form .col-md-2{
        width:100% !important;
    }

    form .btn{
        width:100%;
    }
}

</style>
</head>

<body>

<div class="container mt-3">

<h5 class="mb-3">
<i class="fa-solid fa-folder-open text-primary"></i>
Gestión de Expedientes
</h5>

<?php if(!empty($error)){ ?>
<div class="alert alert-danger"><?= limpiar($error) ?></div>
<?php } ?>

<?php if(!empty($linkWhatsApp)){ ?>
<div class="alert alert-success">
Documento subido correctamente
<br>
<a class="btn btn-success mt-2" href="<?= $linkWhatsApp ?>" target="_blank">
<i class="fa-brands fa-whatsapp"></i> Notificar Cliente
</a>
</div>
<?php } ?>

<!-- FORM -->
<div class="card p-3 mb-3">

<form method="POST" enctype="multipart/form-data" class="row g-2">

<div class="col-md-5">
<select name="cliente_id" class="form-control" required>
<option value="">Cliente</option>
<?php foreach($clientes as $c){ ?>
<option value="<?= $c['id'] ?>"><?= limpiar($c['nombre']) ?></option>
<?php } ?>
</select>
</div>

<div class="col-md-5">
<input type="file" name="archivo" class="form-control" required>
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">
<i class="fa fa-upload"></i>
</button>
</div>

</form>

</div>

<!-- DOCUMENTOS -->
<div class="card p-3">

<h6>Documentos</h6>

<div class="drive">

<?php foreach($expedientes as $e){ ?>

<div class="file-card">

<strong><?= limpiar($e['nombre_archivo']) ?></strong>
<br>
<small class="text-muted"><?= limpiar($e['tipo_documento']) ?></small>

<?php if(strpos($e['ruta'],'.pdf') !== false){ ?>
<iframe src="../<?= $e['ruta'] ?>" width="100%" height="140"></iframe>
<?php } ?>

<a href="../<?= $e['ruta'] ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100 mt-2">
Ver
</a>

</div>

<?php } ?>

</div>

</div>

<!-- BOTON VOLVER -->
<div class="text-end mt-3">
<a href="../dashboard.php" class="btn btn-dark w-100 w-md-auto">
Volver
</a>
</div>

</div>

</body>
</html>