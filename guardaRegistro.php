<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    $id_estatus = $_POST['id_estatus'];

    $stmt = $conn->prepare("INSERT INTO prueba (usuario, pswd, id_estatus) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $usuario, $contrasena, $id_estatus);

    if ($stmt->execute()) {
        // Obtenemos el ID que acaba de generar la base de datos
        $ultimoID = $conn->insert_id; 

        echo "<h1>Hola, si llega el formulario</h1>";
        echo "Usuario: " . $usuario . "<br>";
        echo "Contraseña: " . $contrasena . "<br>";
        echo "Estatus: " . $id_estatus . "<br>";
        echo "Nuevo registro creado correctamente. Con el ID: " . $ultimoID;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>