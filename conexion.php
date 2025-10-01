<?php
$conexion = new mysqli("localhost", "root", "123", "inventario");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>