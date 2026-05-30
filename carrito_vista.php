<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$carrito = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : array();
$subtotal = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Carrito de Compras</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="https://www.paypal.com/sdk/js?client-id=test&currency=USD"></script>
</head>
<body>

<div class="dashboard" style="max-width: 700px;">
    <h2>🛒 Tu Carrito de Compras</h2>
    <p><a href="compras_vista.php" style="text-decoration: none; font-weight: bold; color: #ff0011;">← Volver a la Tienda</a></p>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio Unitario</th>
                <th>Cantidad</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($carrito) > 0): ?>
                <?php foreach($carrito as $id => $item): 
                    $total_item = $item['precio'] * $item['cantidad'];
                    $subtotal += $total_item;
                ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($item['nombre']); ?></strong></td>
                    <td>$<?php echo number_format($item['precio'], 2); ?></td>
                    <td><?php echo $item['cantidad']; ?></td>
                    <td>$<?php echo number_format($total_item, 2); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr style="background-color: #111114; font-size: 18px; font-weight: bold;">
                    <td colspan="3" style="text-align: right; color: #fff;">Total a Pagar:</td>
                    <td style="color: #28a745;">$<?php echo number_format($subtotal, 2); ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Tu carrito está vacío.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if($subtotal > 0): ?>
        <div style="margin-top: 30px; padding: 25px; background: #0b0b0d; border: 2px solid #ff0011; border-radius: 12px; text-align: center;">
            <h3 style="margin-top: 0; color: #ffffff; text-transform: uppercase; letter-spacing: 1px;">💳 Checkout con PayPal</h3>
            <p style="font-size: 13px; color: #a0a0ab; margin-bottom: 20px;">Entorno de simulación educativa. Los botones operan en modo Sandbox.</p>
            
            <div id="paypal-button-container" style="max-width: 400px; margin: 0 auto;"></div>
        </div>
    <?php endif; ?>
</div>

<script>
// Configuración de los Botones Inteligentes de PayPal
paypal.Buttons({
    // 1. Configura la transacción y el monto total a cobrar
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                amount: {
                    value: '<?php echo $subtotal; ?>' // Le pasamos el total del carrito PHP a PayPal
                }
            }]
        });
    },
    
    // 2. Se ejecuta automáticamente si el usuario paga con éxito en la ventana de PayPal
    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            
            // Avisamos al usuario que el dinero ficticio fue procesado por PayPal
            alert('¡Pago autorizado por PayPal con éxito!\nComprador: ' + details.payer.name.given_name + '\nID de Transacción: ' + details.id);
            
            // Ejecutamos el AJAX en segundo plano para vaciar el carrito y restar el stock real en MySQL
            $.ajax({
                url: 'carrito_controlador.php',
                type: 'POST',
                dataType: 'json',
                data: { accion: 'vaciar' },
                success: function(response){
                    if(response.success){
                        alert('Inventario actualizado en la Base de Datos. Volviendo a la tienda...');
                        window.location.href = 'compras_vista.php'; // Redirige al catálogo limpio
                    }
                }
            });

        });
    },

    // En caso de que el cliente cancele el pago
    onCancel: function(data) {
        alert('El pago fue cancelado por el usuario.');
    }
}).render('#paypal-button-container'); // Renderiza los botones en el div asignado arriba
</script>

</body>
</html>