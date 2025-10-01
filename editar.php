<?php
include 'conexion.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $modelo = $_POST['modelo'];
    $marca = $_POST['marca'];
    $estado = $_POST['estado'];
    $serial = $_POST['serial'];
    $conexion->query("UPDATE equipos SET modelo='$modelo', marca='$marca', estado='$estado', serial='$serial' WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$res = $conexion->query("SELECT * FROM equipos WHERE id=$id")->fetch_assoc();
?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $res['id'] ?>">
    <input type="text" name="modelo" value="<?= $res['modelo'] ?>" required>
    <input type="text" name="marca" value="<?= $res['marca'] ?>" required>
    <input type="text" name="estado" value="<?= $res['estado'] ?>" required>
    <input type="text" name="serial" value="<?= $res['serial'] ?>" required>
    <button type="submit">Actualizar</button>
</form>