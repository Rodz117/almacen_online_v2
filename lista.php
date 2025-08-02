<?php
require_once 'includes/Electronico.php';
require_once 'includes/Alimento.php';
require_once 'includes/Ropa.php';

$inventario = [];
$inventario[] = new Electronico("Smartphone", 6000, 10, "Samsung");
$inventario[] = new Alimento("Leche", 25, 30, "2025-10-01");
$inventario[] = new Ropa("Camiseta", 150, 20, "M");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de productos</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
        function filtrarProductos() {
            let input = document.getElementById('buscador').value.toLowerCase();
            let filas = document.querySelectorAll('tbody tr');
            filas.forEach(fila => {
                let texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(input) ? '' : 'none';
            });
        }
    </script>
</head>
<body>
    <header>Lista de productos</header>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="lista.php">Lista de productos</a>
    </nav>
    <input type="text" id="buscador" onkeyup="filtrarProductos()" placeholder="Buscar productos...">
    <table>
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Detalle</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inventario as $producto): ?>
                <tr>
                    <?php
                        $tipo = get_class($producto);
                        $detalle = "";
                        if ($producto instanceof Electronico) {
                            $detalle = "Marca: " . $producto->marca;
                        } elseif ($producto instanceof Alimento) {
                            $detalle = "Caduca: " . $producto->verificarCaducidad(date("Y-m-d"));
                        } elseif ($producto instanceof Ropa) {
                            $detalle = "Talla: " . $producto->talla;
                        }
                    ?>
                    <td><?= $tipo ?></td>
                    <td><?= $producto->getNombre() ?></td>
                    <td><?= $producto->getPrecio() ?></td>
                    <td><?= $producto->getStock() ?></td>
                    <td><?= $detalle ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>