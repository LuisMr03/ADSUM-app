<?php
// Se usa require_once para asegurar la conexión una sola vez y cerrar procesos
require_once 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // Consulta preparada para mayor seguridad (protección contra SQL Injection)
    $stmt = $conn->prepare("SELECT id, usuario, pswd FROM prueba WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();

        // Verificación de la contraseña cifrada
        if (password_verify($contrasena, $fila['pswd'])) {
            echo "Inicio de sesión exitoso";
            // Aquí iniciarías variables de sesión: session_start(); $_SESSION['usuario'] = $fila['usuario'];
        } else {
            echo "Contraseña no es correcta";
        }
    } else {
        echo "Usuario no fue encontrado";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Acceso no autorizado";
}
?>