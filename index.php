<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Compras - Login</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="login-container">
    <h2>Módulo de Compras</h2>
    <form id="formLogin">
        <div class="form-group">
            <input type="text" id="usuario" placeholder="Usuario (comprador)" required>
        </div>
        <div class="form-group">
            <input type="password" id="password" placeholder="Contraseña (compras123)" required>
        </div>
        <button type="submit" class="btn">Ingresar al Sistema</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px; font-size: 14px;">
        <a href="registro_vista.php" style="color: #ff0011; text-decoration: none; font-weight: bold;">
            ¿No tienes cuenta? Regístrate aquí 📝
        </a>
    </p>
    
    <div id="mensaje" style="margin-top:15px; color:#ff0011; text-align:center; font-weight:bold; text-shadow: 0px 0px 5px rgba(255,0,17,0.3);"></div>
</div>

<script>
// Programación en JavaScript utilizando la librería jQuery
$(document).ready(function(){
    $('#formLogin').on('submit', function(e){
        e.preventDefault(); // Evitamos que la página se recargue al dar clic en enviar

        var usuario = $('#usuario').val();
        var password = $('#password').val();

        // Enviamos los datos mediante AJAX en segundo plano
        $.ajax({
            url: 'login_controlador.php', // Archivo PHP que procesará los datos
            type: 'POST',
            dataType: 'json', // Esperamos una respuesta estructurada en formato JSON
            data: {user: usuario, pass: password},
            success: function(response){
                // Si la validación es correcta (true)
                if(response.success){
                    // Direccionamiento inteligente basado en el ROL del usuario
                    if(response.rol === 'admin') {
                        window.location.href = 'admin_vista.php'; // Redirige al panel del Administrador
                    } else {
                        window.location.href = 'compras_vista.php'; // Redirige al catálogo de Compras del Cliente
                    }
                } else {
                    // Si falla, muestra el error sin recargar la pantalla
                    $('#mensaje').text(response.message); 
                }
            }
        });
    });
});
</script>

</body>
</html>