<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ruta al archivo productos.json
    $archivo = 'productos.json';

    // Recibir los datos desde el formulario de administración
    $productos = $_POST['productos'];

    // Guardar el JSON actualizado (formato bonito con JSON_PRETTY_PRINT)
    file_put_contents($archivo, json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    echo "✅ Productos actualizados correctamente.";
} else {
    echo "❌ Acceso no permitido.";
}
// archivo donde se guardan los productos
$archivo = 'productos.json';

// obtener datos enviados desde el formulario
$nombre = $_POST['nombre'] ?? '';
$precio = $_POST['precio'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$imagen = $_POST['imagen'] ?? '';

// leer el archivo JSON actual
$productos = [];
if (file_exists($archivo)) {
    $productos = json_decode(file_get_contents($archivo), true);
}

// agregar nuevo producto al array
$productos[] = [
    "nombre" => $nombre,
    "precio" => $precio,
    "descripcion" => $descripcion,
    "imagen" => $imagen
];

// guardar el nuevo contenido en el archivo JSON
file_put_contents($archivo, json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// redirigir de vuelta al panel de administración
header("Location: admin.html?guardado=1");
exit;
?>
