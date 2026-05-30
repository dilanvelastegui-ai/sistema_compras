<?php
session_start();
include_once 'Conexion.php';

$response = array('success' => false, 'message' => '', 'rol' => 'cliente');

if(!empty($_POST['user']) && !empty($_POST['pass'])) {
    $database = new Conexion();
    $db = $database->conectar();

    $usuario = $_POST['user'];
    $password = md5($_POST['pass']); 

    // Modificamos la consulta para traer también el rol
    $query = "SELECT * FROM usuarios WHERE usuario = :usuario AND password = :password";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->bindParam(':password', $password);
    $stmt->execute();

    if($stmt->rowCount() > 0){
        $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $_SESSION['usuario'] = $userRow['usuario']; 
        $_SESSION['rol'] = $userRow['rol']; // Guardamos el rol en la sesión
        
        $response['success'] = true;
        $response['rol'] = $userRow['rol']; // Le avisamos a AJAX qué tipo de usuario es
    } else {
        $response['message'] = "Usuario o contraseña incorrectos.";
    }
} else {
    $response['message'] = "Por favor, llene todos los campos.";
}

echo json_encode($response);
?>