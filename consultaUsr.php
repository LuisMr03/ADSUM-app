<?php
include 'conn.php';

// Asegúrate de que la tabla sea 'prueba'
$rConsulta = $conn->query("SELECT * FROM prueba");
?>

<h1>Usuarios Registrados</h1>
<table border='1'>
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Contraseña</th>
        <th>ID Estatus</th>
    </tr>
    <?php 
    while ($row = $rConsulta->fetch_assoc()) { 
        // Esta línea verifica si existe la clave 'id', si no, intenta buscar la correcta o deja vacío
        $id_valor = isset($row['id']) ? $row['id'] : 'N/A';
    ?>
    <tr>
        <td><?php echo $id_valor; ?></td>
        <td><?php echo isset($row['usuario']) ? $row['usuario'] : ''; ?></td>
        <td><?php echo isset($row['pswd']) ? $row['pswd'] : ''; ?></td>
        <td><?php echo isset($row['id_estatus']) ? $row['id_estatus'] : ''; ?></td>
    </tr>
    <?php } ?>
</table>