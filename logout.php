<?php
// Accedemos a la sesión actual
session_start();

// Borramos todas las variables de la sesión
session_unset();

// Destruimos la sesión por completo en el servidor
session_destroy();

// Redirigimos inmediatamente al usuario a la pantalla de Login (index.php)
header("Location: index.php");
exit();
?>