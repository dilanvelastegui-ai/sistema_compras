<?php
session_start();
// Control estricto: Si no es admin, lo expulsa
if(!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include_once 'Productos.php';
$productosModel = new Productos();

// Si envió el formulario, guardamos el producto nuevo
$mensaje = "";
if(isset($_POST['btnAgregar'])) {
    $res = $productosModel->insertarProducto($_POST['nombre'], $_POST['desc'], $_POST['precio'], $_POST['stock']);
    if($res) {
        $mensaje = "<p style='color:#28a745; font-weight:bold;'>📦 ¡Producto añadido al almacén con éxito!</p>";
    }
}

$inventario = $productosModel->listarParaCompras();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración RGB</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="dashboard" style="max-width: 600px;">
    <h2>⚙️ Panel de Control - Administrador</h2>
    <p>Admin activo: <strong><?php echo $_SESSION['usuario']; ?></strong> | <a href="logout.php" style="color:red;">Cerrar Sesión</a></p>
    
    <?php echo $mensaje; ?>

    <form method="POST" style="background:#111; padding:20px; border-radius:10px; border:1px solid #ff0011; margin-bottom:30px;">
        <h3 style="color:#ff0011; margin-top:0;">⚡ Añadir Nuevo Artículo al Sistema</h3>
        <div class="form-group">
            <label>Nombre del Producto:</label>
            <input type="text" name="nombre" placeholder="Ej. Teclado Mecánico Pro" required style="padding-left:15px;">
        </div>
        <div class="form-group">
            <label>Descripción:</label>
            <input type="text" name="desc" placeholder="Ej. Switch Cherry MX Red, Inalámbrico" required style="padding-left:15px;">
        </div>
        <div style="display:flex; gap:15px;">
            <div class="form-group" style="flex:1;">
                <label>Precio ($):</label>
                <input type="number" step="0.01" name="precio" placeholder="0.00" required style="padding-left:15px;">
            </div>
            <div class="form-group" style="flex:1;">
                <label>Stock Inicial:</label>
                <input type="number" name="stock" placeholder="10" required style="padding-left:15px;">
            </div>
        </div>
        <button type="submit" name="btnAgregar" class="btn">Guardar en Inventario</button>
    </form>

    <h3 style="color:#fff;">📋 Inventario en Tiempo Real</h3>
    <table>
        <thead>
            <tr>
                <th>Artículo</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($inventario as $p): ?>
            <tr>
                <td><strong><?php echo $p['nombre']; ?></strong></td>
                <td style="color:#28a745;">$<?php echo $p['precio']; ?></td>
                <td><?php echo $p['stock_disponible']; ?> unds</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>