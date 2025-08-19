<?php
// Cargar productos
$productos = json_decode(file_get_contents("productos.json"), true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Administración</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>Administrar Productos</h1>

  <form action="guardar.php" method="POST" enctype="multipart/form-data">
    <?php foreach($productos as $i => $p): ?>
      <div class="card">
        <h3>Producto <?= $p["id"] ?></h3>
        <input type="hidden" name="id[]" value="<?= $p["id"] ?>">
        
        <label>Nombre:</label><br>
        <input type="text" name="nombre[]" value="<?= $p["nombre"] ?>"><br><br>
        
        <label>Precio:</label><br>
        <input type="number" name="precio[]" value="<?= $p["precio"] ?>"><br><br>
        
        <label>Descripción:</label><br>
        <textarea name="descripcion[]"><?= $p["descripcion"] ?></textarea><br><br>
        
        <label>Imagen actual:</label><br>
        <img src="<?= $p["imagen"] ?>" width="100"><br><br>
        <input type="file" name="imagen[]">
      </div>
    <?php endforeach; ?>

    <button type="submit">Guardar Cambios</button>
  </form>
</body>
</html>
