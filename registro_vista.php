<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Compras - Registro</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="login-container">
    <h2>📝 Crear Cuenta</h2>
    <form id="formRegistro">
        <div class="form-group">
            <input type="text" id="nuevo_usuario" placeholder="Elige un nombre de usuario" required>
        </div>
        <div class="form-group">
            <input type="password" id="nuevo_password" placeholder="Crea una contraseña segura" required>
        </div>
        <button type="submit" class="btn">Registrarse</button>
    </form>
    <p style="text-align:center; margin-top:15px;"><a href="index.php" style="color:#aaa; text-decoration:none;">← Volver al Login</a></p>
    <div id="mensaje_registro" style="margin-top:15px; text-align:center; font-weight:bold;"></div>
</div>

<script>
$(document).ready(function(){
    $('#formRegistro').on('submit', function(e){
        e.preventDefault();
        $.ajax({
            url: 'registro_controlador.php',
            type: 'POST',
            data: { user: $('#nuevo_usuario').val(), pass: $('#nuevo_password').val() },
            success: function(response){
                if(response.trim() === "ok") {
                    $('#mensaje_registro').css('color', '#28a745').text('¡Usuario creado con éxito! Redirigiendo...');
                    setTimeout(function(){ window.location.href = 'index.php'; }, 2000);
                } else {
                    $('#mensaje_registro').css('color', '#ff0011').text(response);
                }
            }
        });
    });
});
</script>

</body>
</html>