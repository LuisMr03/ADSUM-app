<?php
     include 'conn.php';

    $usuario = "Corage";
    $password = "El perro cobarde";

    //preparar la consulta SQL con marcadores
    $stmt = $conn->prepare("INSERT INTO prueba (usuario, pswd) VALUES (?, ?)");

    //Comprobacion de la preparacion de la consulta
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);

    }

    // vincular los parametros a la consulta preparada
     $stmt->bind_param("ss", $usuario, $password);

     if ($stmt->execute()) {
        echo "Nuevo registro creado correctamente. Con el ID: " . $stmt->insert_id;
   } else {
         echo "Error al ejecutar la consulta: " . $stmt->error;
   }
?>