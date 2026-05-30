<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

include_once 'Productos.php';
$productosModel = new Productos();
$catalogo = $productosModel->listarParaCompras();

// Cuenta cuántos artículos hay en el carrito actualmente
$totalArticulos = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Compras</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="dashboard">
    <h2>Sistema de Compras - Panel de Artículos</h2>
    
    <p>Comprador activo: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong> | 
       <a href="logout.php" style="color: red; font-weight: bold; text-decoration: none;">Cerrar Sesión</a>
    </p>

    <div style="text-align: right; margin-bottom: 20px;">
        <a href="carrito_vista.php" class="btn-comprar" style="background-color: #f4b400; text-decoration: none; padding: 10px 20px;">
            🛒 Ver Carrito (<span id="num-carrito"><?php echo $totalArticulos; ?></span>)
        </a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Artículo</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock Disponible</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($catalogo) > 0): ?>
                <?php foreach($catalogo as $item): ?>
                <tr>
                    <td><?php echo $item['id']; ?></td>
                    <td><strong><?php echo $item['nombre']; ?></strong></td>
                    <td><?php echo $item['descripcion']; ?></td>
                    <td style="color: #28a745; font-weight: bold;">$<?php echo number_format($item['precio'], 2); ?></td>
                    <td><?php echo $item['stock_disponible']; ?> unidades</td>
                    <td>
                        <button class="btn-comprar" onclick="agregarAlCarrito(<?php echo $item['id']; ?>, '<?php echo $item['nombre']; ?>', <?php echo $item['precio']; ?>)">
                            Agregar al Carrito
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No hay productos disponibles.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function agregarAlCarrito(id, nombre, precio) {
    $.ajax({
        url: 'carrito_controlador.php',
        type: 'POST',
        dataType: 'json',
        data: { accion: 'agregar', id: id, nombre: nombre, precio: precio },
        success: function(response) {
            if(response.success) {
                // Actualiza el número del carrito flotante en la pantalla de inmediato
                $('#num-carrito').text(response.total_items);
                alert('¡' + nombre + ' agregado al carrito con éxito!');
            }
        }
    });
}
</script>

</body>
</html>