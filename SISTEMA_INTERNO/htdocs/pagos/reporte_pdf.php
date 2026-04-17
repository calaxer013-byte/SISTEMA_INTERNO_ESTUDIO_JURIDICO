<?php
require '../config/conexion.php';

date_default_timezone_set('America/Lima');

$nombreEstudio = "ESTUDIO JURÍDICO VERÁSTEGUI & ASOCIADOS";
$logo = "../assets/logo.png";

$pagos = $conexion->query("
SELECT c.nombre, p.monto_total, p.monto_restante
FROM pagos p
JOIN clientes c ON p.cliente_id = c.id
")->fetchAll(PDO::FETCH_ASSOC);

$totalGeneral = 0;
$restanteGeneral = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reporte Financiero</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<style>

body{
    font-family: 'Times New Roman', serif;
    background:#e5e7eb;
    margin:0;
    padding:20px;
}

/* A4 REAL */
.wrapper{
    width:210mm;
    min-height:297mm;
    margin:auto;
    background:white;
    padding:35px 40px 20px 40px;

    display:flex;
    flex-direction:column;
    box-sizing:border-box;
}

/* HEADER */
.header{
    text-align:center;
    border-bottom:2px solid #000;
    padding-bottom:10px;
    margin-bottom:15px;
}

.logo{ width:110px; }

.titulo{ font-size:20px; font-weight:bold; }
.subtitulo{ font-size:13px; }

.info{
    display:flex;
    justify-content:space-between;
    font-size:12px;
    margin-bottom:15px;
}

/* TABLA */
table{
    width:100%;
    border-collapse:collapse;
    font-size:12.5px;
}

thead{
    background:#111827;
    color:white;
}

th, td{
    padding:9px;
}

td{
    border-bottom:1px solid #d1d5db;
}

.num{ text-align:right; }

.total{
    background:#f3f4f6;
    font-weight:bold;
}

/* CONTENT */
.content{
    flex:1;
}

/* FOOTER */
.footer{
    margin-top:auto;
    text-align:center;
    font-size:12.5px;
    font-weight:900;
    padding-top:15px;
    border-top:3px solid #111827;
    color:#111827;
}

/* BOTONES */
.actions{
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:12px;
    margin-bottom:15px;
    flex-wrap:nowrap;
}

.btn{
    font-size:13px;
    padding:9px 14px;
    border:1px solid #d1d5db;
    background:#fff;
    cursor:pointer;
    border-radius:10px;

    display:flex;
    align-items:center;
    gap:8px;
    font-weight:600;
    white-space:nowrap;
}

.btn:hover{
    transform:translateY(-1px);
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.btn-back{
    background:#2563eb;
    color:white;
    border:none;
}

/* RESPONSIVE */
@media (max-width:768px){

    body{ padding:10px; }

    .wrapper{
        width:100%;
        padding:15px;
    }

    .info{
        flex-direction:column;
        gap:5px;
    }

    .actions{
        flex-wrap:wrap;
        justify-content:center;
    }

    .btn{
        flex:1;
        justify-content:center;
    }
}

@media print{
    .actions{ display:none; }
}

</style>
</head>

<body>

<div class="wrapper" id="reporte">

    <div class="actions" id="acciones">

        <button class="btn" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Imprimir
        </button>

        <button class="btn" onclick="descargarPDF()">
            <i class="fa-solid fa-file-pdf"></i> PDF
        </button>

        <a href="listar.php" class="btn btn-back">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>

    </div>

    <div class="header">
        <img src="<?= $logo ?>" class="logo" onerror="this.style.display='none'">
        <div class="titulo"><?= $nombreEstudio ?></div>
        <div class="subtitulo">REPORTE FINANCIERO DE CLIENTES</div>
    </div>

    <div class="info">
        <div><strong>Fecha:</strong> <?= date('d/m/Y H:i') ?></div>
        <div><strong>Área:</strong> Administración Financiera</div>
    </div>

    <div class="content">

        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th class="num">Monto Total (S/)</th>
                    <th class="num">Saldo Pendiente (S/)</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($pagos as $p):
                $totalGeneral += $p['monto_total'];
                $restanteGeneral += $p['monto_restante'];
            ?>
                <tr>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td class="num"><?= number_format($p['monto_total'],2) ?></td>
                    <td class="num"><?= number_format($p['monto_restante'],2) ?></td>
                </tr>
            <?php endforeach; ?>

                <tr class="total">
                    <td>TOTAL GENERAL</td>
                    <td class="num"><?= number_format($totalGeneral,2) ?></td>
                    <td class="num"><?= number_format($restanteGeneral,2) ?></td>
                </tr>

            </tbody>
        </table>

    </div>

    <div class="footer">
        DOCUMENTO GENERADO AUTOMÁTICAMENTE POR EL SISTEMA DEL ESTUDIO JURÍDICO
    </div>

</div>

<script>
function descargarPDF(){

    const { jsPDF } = window.jspdf;

    let acciones = document.getElementById("acciones");
    let contenido = document.getElementById("reporte");

    acciones.style.display = "none";

    setTimeout(() => {

        html2canvas(contenido, {
            scale: 2,              // 🔥 estable en móvil (clave)
            useCORS: true,
            backgroundColor: "#ffffff",
            scrollX: 0,
            scrollY: 0,
            windowWidth: 1200     // 🔥 evita desorden en celulares
        }).then(canvas => {

            const pdf = new jsPDF("p", "mm", "a4");

            const pageWidth = 210;
            const pageHeight = 297;

            const margin = 10;

            const imgWidth = pageWidth - (margin * 2);
            const imgHeight = (canvas.height * imgWidth) / canvas.width;

            let heightLeft = imgHeight;
            let position = 0;

            const imgData = canvas.toDataURL("image/png", 1.0);

            pdf.addImage(imgData, "PNG", margin, position + margin, imgWidth, imgHeight);
            heightLeft -= pageHeight;

            while (heightLeft > 0) {
                position = heightLeft - imgHeight;
                pdf.addPage();
                pdf.addImage(imgData, "PNG", margin, position + margin, imgWidth, imgHeight);
                heightLeft -= pageHeight;
            }

            pdf.save("Reporte_Financiero.pdf");

            acciones.style.display = "flex";

        });

    }, 300);
}
</script>

</body>
</html>