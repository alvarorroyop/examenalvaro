<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';

$sql = "SELECT modelos.nombre AS modelo, modelos.anio, marcas.nombre AS marca
        FROM modelos
        JOIN marcas ON modelos.marca_id = marcas.id";

$result = $conn->query($sql);

if (!$result) {
    die("Error en la consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modelos de Coches</title>
</head>
<body>
    <h1>Listado de Modelos</h1>
    <table border="1">
        <tr>
            <th>Modelo</th>
            <th>Año</th>
            <th>Marca</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['modelo'] ?></td>
            <td><?= $row['anio'] ?></td>
            <td><?= $row['marca'] ?></td>
        </tr>
        <?php endwhile; ?>

    </table>
</body>
</html>
