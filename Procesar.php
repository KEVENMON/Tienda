<?php
// --- Capturar datos del formulario ---
$cedula = $_POST['cedula'];
$nombre = $_POST['nombre'];
$fecha = $_POST['fecha'];

// --- Inicializar variables ---
$productos = [];
$total = 0;

// --- Procesar los productos enviados ---
for ($i = 1; $i <= 5; $i++) {
    if (!empty($_POST["producto$i"]) && !empty($_POST["cantidad$i"])) {
        $precio = floatval($_POST["producto$i"]);
        $cantidad = intval($_POST["cantidad$i"]);
        $subtotal = $precio * $cantidad;
        $productos[] = [
            "precio" => $precio,
            "cantidad" => $cantidad,
            "subtotal" => $subtotal
        ];
        $total += $subtotal;
    }
}

// --- Aplicar descuento del 20% si supera los $50 ---
$descuento = 0;
if ($total > 50) {
    $descuento = $total * 0.20;
    $total -= $descuento;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resumen de Compra</title>
  <link rel="icon" type="image/x-icon" href="img/favicon.ico">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #4CAF50;
    }
    .datos {
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    th {
      background-color: #4CAF50;
      color: white;
      padding: 10px;
    }
    td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    .total {
      font-weight: bold;
      background-color: #e8f5e9;
    }
    .descuento {
      color: #e53935;
      font-weight: bold;
    }
    footer {
      text-align: center;
      margin-top: 30px;
      font-size: 0.9em;
      color: #555;
    }
    .boton-volver {
      display: block;
      width: 200px;
      margin: 20px auto;
      text-align: center;
      padding: 10px;
      background-color: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    .boton-volver:hover {
      opacity: 0.8;
    }
  </style>
</head>
<body>

  <h1>Resumen de Compra</h1>

  <div class="datos">
    <p><strong>Cédula:</strong> <?= htmlspecialchars($cedula) ?></p>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></p>
    <p><strong>Fecha de compra:</strong> <?= htmlspecialchars($fecha) ?></p>
  </div>

  <table>
    <tr>
      <th>Producto ($)</th>
      <th>Cantidad</th>
      <th>Subtotal ($)</th>
    </tr>

    <?php foreach ($productos as $p): ?>
      <tr>
        <td><?= number_format($p['precio'], 2) ?></td>
        <td><?= $p['cantidad'] ?></td>
        <td><?= number_format($p['subtotal'], 2) ?></td>
      </tr>
    <?php endforeach; ?>

    <?php if ($descuento > 0): ?>
      <tr>
        <td colspan="2" class="descuento">Descuento aplicado (20%)</td>
        <td class="descuento">- $<?= number_format($descuento, 2) ?></td>
      </tr>
    <?php endif; ?>

    <tr class="total">
      <td colspan="2">Total a Pagar</td>
      <td>$<?= number_format($total, 2) ?></td>
    </tr>
  </table>

  <a href="index.html" class="boton-volver">Volver a la Tienda</a>

  <footer>
    <p>© 2025 Tienda de Productos | Desarrollado por Kevin Anchatuña</p>
  </footer>

</body>
</html>
