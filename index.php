<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADSUM</title>
</head>
<body>

    <h1>Hola Mundo, Esta es mi primer aplicacion web con electron!</h1>
    <h3>Estos son los datos de la tabla</h3>
    
 

<?php 
    include 'conn.php'; 

    //Consulta a SQL
    $sqlConsultaprueba = $conn->query ("SELECT * FROM prueba");
    //$sqlConsultaprueba = new mysqli($host, $user, $password, $database)->query("SELECT * FROM prueba");
    //$sqlConsultaprueba = new mysqli("localhost", "Luis", "luiskike03$", "pruebadb")->query ("SELECT * FROM prueba");

    //Verifica errores
    if($sqlConsultaprueba === false){
        die("Error de consulta SQL: " . $conn->error);
    }

    if($sqlConsultaprueba->num_rows === 0) {
        echo "No se econtraron resultados en la tabla 'prueba'.";
    }
    else{
        ?>
        <Table border="1">
            <tr>
              <th>Usuario</th>
              <th>Contraseña</th>
            </tr>
        <?php
        while($fila = $sqlConsultaprueba->fetch_assoc()){
        echo "Usuario: " . $fila["usuario"] . " - Password: " . $fila["pswd"] . "<br>";
         ?>
            <tr>
               <td><?php echo $fila["usuario"]; ?></td>
               <td><?php echo $fila["pswd"]; ?></td>
            </tr>
        <?php
        }
        ?>
        </Table>
        <?php
    }
     //Consulta a SQL

?>

<h1>cololomo></h1>
</body>
</html>