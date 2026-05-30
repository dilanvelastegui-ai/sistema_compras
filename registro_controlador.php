<?php
include_once 'Conexion.php';

if(!empty($_POST['user']) && !empty($_POST['pass'])) {
    $database = new Conexion();
    $db = $database->conectar();

    $usuario = $_POST['user'];
    $password = md5($_POST['pass']);

    // Verificar primero si el usuario ya existe
    $check = $db->prepare("SELECT id FROM usuarios WHERE usuario = :user");
    $check->bindParam(':user', $usuario);
    $check->execute();

    if($check->rowCount() > 0) {
        echo "El nombre de usuario ya está ocupado.";
    } else {
        // Insertar con rol cliente por defecto
        $query = "INSERT INTO usuarios (usuario, password, rol) VALUES (:user, :pass, 'cliente')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user', $usuario);
        $stmt->bindParam(':pass', $password);
        
        if($stmt->execute()) {
            echo "ok";
        } else {
            echo "Error al registrar el usuario.";
        }
    }
}
?>