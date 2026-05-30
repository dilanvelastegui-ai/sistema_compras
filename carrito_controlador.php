<?php
session_start();
include_once 'Productos.php'; // Incluimos el modelo de productos

$response = array('success' => false, 'total_items' => 0);

if(isset($_POST['accion'])) {
    
    // Acción de agregar artículo al carrito
    if($_POST['accion'] == 'agregar') {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $precio = $_POST['precio'];

        if(!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = array();
        }

        if(isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad'] += 1;
        } else {
            $_SESSION['carrito'][$id] = array(
                'nombre' => $nombre,
                'precio' => $precio,
                'cantidad' => 1
            );
        }

        $count = 0;
        foreach($_SESSION['carrito'] as $item) {
            $count += $item['cantidad'];
        }

        $response['success'] = true;
        $response['total_items'] = $count;
    }

    // Acción de pagar/vaciar (¡AQUÍ RESTAMOS EL STOCK REAL!)
    if($_POST['accion'] == 'vaciar') {
        if(isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0) {
            $objProductos = new Productos();

            // Recorremos el carrito para restar artículo por artículo de la Base de Datos
            foreach($_SESSION['carrito'] as $id_producto => $datos) {
                $objProductos->restarStock($id_producto, $datos['cantidad']);
            }
            
            // Una vez descontado del inventario, limpiamos el carrito de la sesión
            unset($_SESSION['carrito']);
            $response['success'] = true;
        }
    }
}

echo json_encode($response);
?>