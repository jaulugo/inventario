<?php
include 'conexion.php';
$id = $_GET['id'];
$conexion->query("DELETE FROM equipos WHERE id=$id");
header("Location: dashboard.php");
?>