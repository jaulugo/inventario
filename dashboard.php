<?php
session_start();
if (!isset($_SESSION['usuario'])) header("Location: index.php");

include 'conexion.php';
$resultado = $conexion->query("SELECT * FROM equipos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Inventario de Equipos</h2>
    <a href="logout.php">Cerrar sesión</a>
    <form action="agregar.php" method="POST">
        <input type="text" name="modelo" placeholder="Modelo" required>
        <label for="marca">Marca:</label>
        <select name="marca" id="marca">
            <option value="DELL">DELL</option>
            <option value="LENOVO">LENOVO</option>
            <option value="ASUS">ASUS</option>
            <option value="HP">HP</option>
        </select>
        <label for="estado">Estado:</label>
        <select name="estado" id="estado">
            <option value="FUNCIONAL">FUNCIONAL</option>
            <option value="NO FUNCIONAL">NO FUNCIONAL</option>
            <option value="EN REPARACION">EN REPARACIÓN</option>
        </select>
        <input type="text" name="serial" placeholder="Serial" required>
        <button type="submit">Agregar</button>
    </form>

    <table>
        <tr><th>ID</th><th>Modelo</th><th>Marca</th><th>Estado</th><th>Serial</th><th>Registrado por</th><th>Fecha</th><th>Acciones</th></tr>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $fila['id'] ?></td>
                <td><?= $fila['modelo'] ?></td>
                <td><?= $fila['marca'] ?></td>
                <td><?= $fila['estado'] ?></td>
                <td><?= $fila['serial'] ?></td>
                <td><?= $fila['usuario_registra'] ?></td>
                <td><?= $fila['fecha_registro'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $fila['id'] ?>">Editar</a>
                    <a href="eliminar.php?id=<?= $fila['id'] ?>" onclick="return confirm('¿Eliminar equipo?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>