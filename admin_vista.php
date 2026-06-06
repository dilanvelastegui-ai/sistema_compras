<?php
session_start();
// Control estricto: Si no es admin, lo expulsa
if(!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include_once 'Productos.php';
$productosModel = new Productos();

// Si envió el formulario, validamos con XML/DTD antes de guardar
$mensaje = "";
if(isset($_POST['btnAgregar'])) {
    
    // 1. Estructurar los datos recibidos en un string XML con su referencia DTD
    $xmlString = '<?xml version="1.0" encoding="UTF-8"?>';
    $xmlString .= '<!DOCTYPE producto SYSTEM "producto.dtd">';
    $xmlString .= '<producto>';
    $xmlString .= '  <nombre>' . htmlspecialchars($_POST['nombre']) . '</nombre>';
    $xmlString .= '  <descripcion>' . htmlspecialchars($_POST['desc']) . '</descripcion>';
    $xmlString .= '  <precio>' . htmlspecialchars($_POST['precio']) . '</precio>';
    $xmlString .= '  <stock>' . htmlspecialchars($_POST['stock']) . '</stock>';
    $xmlString .= '</producto>';

    // 2. Instanciar DOMDocument para realizar la validación estructural
    $dom = new DOMDocument();
    
    // Desactivar los errores nativos de PHP en pantalla para manejarlos limpiamente
    libxml_use_internal_errors(true); 
    
    // Cargar el string XML en el objeto DOM
    $dom->loadXML($xmlString);

    // 3. Evaluar si cumple estrictamente las reglas definidas en producto.dtd
    if ($dom->validate()) {
        // Si el XML es válido, se procede a guardar en MySQL de forma normal
        $res = $productosModel->insertarProducto($_POST['nombre'], $_POST['desc'], $_POST['precio'], $_POST['stock']);
        if($res) {
            $mensaje = "<p style='color:#28a745; font-weight:bold;'>📦 ¡Producto validado mediante XML/DTD y añadido al almacén con éxito!</p>";
        }
    } else {
        // Si no cumple con el formato o estructura esperados por el DTD
        $mensaje = "<p style='color:#ff0011; font-weight:bold;'>❌ Error: Los datos del formulario no superaron la validación estricta XML / DTD.</p>";
    }
    
    // Limpiar el búfer de errores de libxml
    libxml_clear_errors();
}

$inventario = $productosModel->listarParaCompras();
?>