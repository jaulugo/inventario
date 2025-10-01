<?php
session_start();
include 'conexion.php';
$modelo = $_POST['modelo'];
$marca = $_POST['marca'];
$estado = $_POST['estado'];
$serial = $_POST['serial'];
$usuario = $_SESSION['usuario'];
$conexion->query("INSERT INTO equipos (modelo, marca, estado, serial, usuario_registra, fecha_registro)
                  VALUES ('$modelo', '$marca', '$estado', '$serial', '$usuario', NOW())");
header("Location: dashboard.php");
?>