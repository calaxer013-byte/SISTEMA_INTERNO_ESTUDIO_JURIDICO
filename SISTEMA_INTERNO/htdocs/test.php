<?php
require 'config/conexion.php';

echo "Conectado<br>";

echo "Clientes: ";
echo $conexion->query("SELECT COUNT(*) FROM clientes")->fetchColumn();