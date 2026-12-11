<?php
$host = getenv('MYSQL_HOST');
$dbname = getenv('MYSQL_DATABASE');
$user = getenv('MYSQL_USER');
$password = getenv('MYSQL_PASSWORD');

try {
    $conexion = new mysqli(
        $host,
        $user,
        $password,
        $dbname
    );

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Establecer codificación UTF-8
    $conexion->set_charset("utf8mb4");

    $sql = "SELECT * FROM envios";
    $resultado = $conexion->query($sql);

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Envíos</title>

<style>
body{
    font-family: Arial, sans-serif;
    margin:20px;
}

table{
    border-collapse: collapse;
    width:100%;
}

th, td{
    border:1px solid #ddd;
    padding:8px;
}

th{
    background:#f2f2f2;
}
</style>

</head>
<body>

<h2>Listado de Envíos</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Cliente</th>
            <th>Origen</th>
            <th>Destino</th>
            <th>Peso</th>
            <th>Costo</th>
            <th>Estado</th>
            <th>Fecha Envío</th>
        </tr>
    </thead>

    <tbody>

    <?php while($fila = $resultado->fetch_assoc()) : ?>

        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= $fila['codigo'] ?></td>
            <td><?= $fila['cliente'] ?></td>
            <td><?= $fila['origen'] ?></td>
            <td><?= $fila['destino'] ?></td>
            <td><?= $fila['peso'] ?></td>
            <td><?= $fila['costo'] ?></td>
            <td><?= $fila['estado'] ?></td>
            <td><?= $fila['fecha_envio'] ?></td>
        </tr>

    <?php endwhile; ?>

    </tbody>
</table>

</body>
</html>