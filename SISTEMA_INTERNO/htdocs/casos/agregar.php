<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nuevo Caso PRO+</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --bg:#f1f5f9;
    --card:#ffffff;
    --primary:#2563eb;
}

/* 🌙 DARK MODE */
@media (prefers-color-scheme: dark){
    :root{
        --bg:#0f172a;
        --card:#1e293b;
    }
}

body{
    background:var(--bg);
    font-family:'Segoe UI', sans-serif;
}

/* CONTENEDOR */
.container{
    max-width:820px;
    margin-top:50px;
}

/* CARD */
.card{
    border-radius:20px;
    border:none;
    background:var(--card);
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
    padding:30px;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-3px);
}

/* INPUT */
.form-control, .form-select{
    border-radius:12px;
    font-size:14px;
    transition:0.2s;
}

.form-control:focus, .form-select:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

/* LABEL */
label{
    font-weight:500;
}

/* CONTADOR */
.counter{
    font-size:12px;
    text-align:right;
    margin-top:5px;
}

/* BOTONES */
.btn{
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    font-size:14px;
    transition:0.25s;
}

/* GUARDAR */
.btn-primary{
    background:linear-gradient(135deg,#2563eb,#1e40af);
    border:none;
}
.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(37,99,235,0.3);
}

/* VOLVER PRO */
.btn-back{
    background:linear-gradient(135deg,#64748b,#334155);
    color:white;
    border:none;
}
.btn-back:hover{
    background:#1e293b;
    color:white;
}

/* RESPONSIVE */
@media(max-width:768px){
    .btn{
        width:100%;
    }

    .d-flex{
        flex-direction:column;
        gap:10px;
    }
}
</style>

</head>

<body>

<div class="container">

<div class="card">

<h4 class="mb-3">
<i class="fa-solid fa-scale-balanced text-primary"></i>
Registro de Nuevo Caso
</h4>

<p class="text-muted">Complete la información del caso jurídico</p>

<?= $mensaje ?? '' ?>

<form method="POST" id="form">

<!-- CLIENTE -->
<div class="mb-3">
<label>Cliente</label>
<select name="cliente" class="form-select" required>
<option value="">Seleccione</option>
<?php if(!empty($clientes)) foreach($clientes as $c){ ?>
<option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre'] ?? '') ?></option>
<?php } ?>
</select>
</div>

<!-- TIPO -->
<div class="mb-3">
<label>Tipo de Caso</label>
<select name="tipo" class="form-select" required>
<option value="">Seleccione</option>
<?php if(!empty($tipos)) foreach($tipos as $t){ ?>
<option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nombre'] ?? '') ?></option>
<?php } ?>
</select>
</div>

<!-- ESTADO -->
<div class="mb-3">
<label>Estado</label>
<select name="estado" class="form-select" required>
<option value="">Seleccione</option>
<?php if(!empty($estados)) foreach($estados as $e){ ?>
<option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nombre'] ?? '') ?></option>
<?php } ?>
</select>
</div>

<!-- DESCRIPCIÓN -->
<div class="mb-3">
<label>Descripción del Caso</label>
<textarea name="descripcion" id="desc" class="form-control" rows="4" maxlength="300" required></textarea>
<div class="counter" id="contador">0 / 300</div>
</div>

<!-- FECHA -->
<div class="mb-4">
<label>Fecha</label>
<input type="date" name="fecha" id="fecha" class="form-control" required>
</div>

<!-- BOTONES -->
<div class="d-flex justify-content-between mt-4">

<a href="listar.php" class="btn btn-back">
<i class="fa-solid fa-arrow-left"></i> Volver
</a>

<button class="btn btn-primary" id="btnGuardar">
<i class="fa-solid fa-floppy-disk"></i> Guardar Caso
</button>

</div>

</form>

</div>

</div>

<!-- TOAST -->
<div class="position-fixed bottom-0 end-0 p-3">
<div id="toast" class="toast align-items-center text-bg-success border-0">
<div class="d-flex">
<div class="toast-body">✔ Caso registrado correctamente</div>
<button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

// 📅 FECHA AUTOMÁTICA
const fechaInput = document.getElementById("fecha");
if(fechaInput){
    fechaInput.value = new Date().toISOString().split('T')[0];
}

// 🔢 CONTADOR
let desc = document.getElementById("desc");
let contador = document.getElementById("contador");

if(desc && contador){
    desc.addEventListener("input", function(){
        let len = desc.value.length;
        contador.textContent = len + " / 300";
        contador.style.color = len > 250 ? "#dc2626" : "#6b7280";
    });
}

// 🧠 VALIDACIÓN
let form = document.getElementById("form");
if(form){
    form.addEventListener("submit", function(e){

        let btn = document.getElementById("btnGuardar");

        if(desc.value.trim().length < 10){
            e.preventDefault();
            alert("⚠️ La descripción debe tener al menos 10 caracteres");
            return;
        }

        btn.innerHTML = "<i class='fa fa-spinner fa-spin'></i> Guardando...";
        btn.disabled = true;
    });
}

// 🔔 TOAST
<?php if(!empty($mensaje) && strpos($mensaje,'success') !== false){ ?>
let toast = new bootstrap.Toast(document.getElementById('toast'));
toast.show();
<?php } ?>

</script>

</body>
</html>