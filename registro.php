<?php include 'conn.php'; ?>
<form action="guardaRegistro.php" method="post">
    <input type="text" name="usuario" required placeholder="Usuario"><br><br>
    <input type="password" name="contrasena" required placeholder="Contraseña"><br><br>
    
    <select name="id_estatus">
        <?php
        $rConsulta = $conn->query("SELECT id, estatus FROM estatus");
        while ($row = $rConsulta->fetch_assoc()) {
            echo "<option value='".$row['id']."'>".$row['estatus']."</option>";
        }
        ?>
    </select>
    <br><br>
    <button type="submit">Registrar</button>
</form>