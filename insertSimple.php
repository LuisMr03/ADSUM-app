<?php
    include 'conn.php';

    //Generar las variables que contiene los datos del formulario
    $usuario = "El chavez";
    $password = "del 8";

    //Construccion de la consulta de SQL para insertar los datos en la tabla "pruebas"
    $insertUsuario_sql = "INSERT INTO prueba (usuario, pswd) VALUES ('$usuario', '$password')";

    //Ejecutar la consutla
    if ($conn->query($insertUsuario_sql) === TRUE) {
        echo"Nuevo registro creado correctamente . con el ID: " . $conn->insert_id;
    } else {
        echo "Error: " . $insertusuario_sql . "<br>" . $conn->error;
    }

?>
