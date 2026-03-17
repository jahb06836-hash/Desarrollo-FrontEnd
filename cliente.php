<?php
session_start();
include('conexion.php');

// Seguridad: Solo clientes
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: index.php");
    exit();
}

// Lógica para agregar al carrito
if (isset($_POST['agregar'])) {
    $id = $_POST['id_producto'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    // Si el carrito no existe, lo creamos
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = array();
    }

    // Estructura del item
    $item = array(
        'id' => $id,
        'nombre' => $nombre,
        'precio' => $precio,
        'cantidad' => 1
    );

    // Si el producto ya está, aumentamos cantidad (opcional)
    $_SESSION['carrito'][$id] = $item;
    echo "<script>alert('Producto agregado al carrito');</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Tienda - Cliente</title>
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar cliente" style="background: var(--cliente-color);">
            <h2>CLIENTE</h2>
            <p>Hola, <?php echo $_SESSION['usuario']; ?></p>
            <hr>
            <a href="carrito.php" style="color:white; font-weight:bold;">🛒 Ver Carrito (<?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>)</a>
            <br><br>
            <a href="logout.php" style="color:white;">Cerrar Sesión</a>
        </nav>

        <main class="content">
            <h2>Componentes Disponibles</h2>
            <div class="grid-productos">
                <?php
                // Solo mostramos productos con stock mayor a 0
                $res = mysqli_query($conexion, "SELECT * FROM productos WHERE stock > 0");
                while($p = mysqli_fetch_assoc($res)){
                    echo "
                    <div class='producto-card'>
                        <h4>{$p['nombre']}</h4>
                        <p style='color: var(--cliente-color); font-weight:bold;'>\${$p['precio']}</p>
                        <p>Stock: {$p['stock']}</p>
                        <form method='POST'>
                            <input type='hidden' name='id_producto' value='{$p['id']}'>
                            <input type='hidden' name='nombre' value='{$p['nombre']}'>
                            <input type='hidden' name='precio' value='{$p['precio']}'>
                            <button type='submit' name='agregar' class='btn-cliente'>Agregar al Carrito</button>
                        </form>
                    </div>";
                }
                ?>
            </div>
        </main>
    </div>
</body>
</html>