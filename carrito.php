<?php
session_start();
include('conexion.php');

// Seguridad: Solo clientes pueden acceder
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') { 
    header("Location: index.php"); 
    exit(); 
}

// Lógica para quitar un producto del carrito
if (isset($_GET['quitar'])) {
    $id_quitar = $_GET['quitar'];
    if (isset($_SESSION['carrito'][$id_quitar])) {
        unset($_SESSION['carrito'][$id_quitar]);
    }
    header("Location: carrito.php");
    exit();
}

// Lógica de Pago y Registro de Pedido
if (isset($_POST['pagar'])) {
    $cliente = $_SESSION['usuario']; // Obtenemos el nombre del cliente de la sesión

    foreach ($_SESSION['carrito'] as $item) {
        $id_p = $item['id'];
        $nom_p = $item['nombre'];
        $pre_p = $item['precio'];
        $cant = $item['cantidad'];

        // 1. Verificamos stock actual por seguridad
        $check = mysqli_query($conexion, "SELECT stock FROM productos WHERE id = $id_p");
        $data = mysqli_fetch_assoc($check);

        if ($data['stock'] >= $cant) {
            // 2. Disminuimos el stock en la tabla productos
            mysqli_query($conexion, "UPDATE productos SET stock = stock - $cant WHERE id = $id_p");
            
            // 3. Insertamos el registro en la tabla pedidos para el Vendedor
            $query_pedido = "INSERT INTO pedidos (usuario, producto, precio, estado) 
                             VALUES ('$cliente', '$nom_p', '$pre_p', 'Pendiente')";
            mysqli_query($conexion, $query_pedido);
        }
    }
    
    // Limpiamos el carrito tras procesar todos los productos
    unset($_SESSION['carrito']);
    echo "<script>alert('Pago realizado con éxito. Tu pedido ha sido enviado al vendedor.'); window.location='cliente.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Mi Carrito - Componentes ITVO</title>
</head>
<body>
    <div class="content" style="max-width: 800px; margin: auto; padding-top: 50px;">
        <h2>🛒 Tu Carrito de Compras</h2>
        <div class="card" style="max-width: 100%;">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio Unitario</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $total = 0;
                if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
                    foreach ($_SESSION['carrito'] as $id => $item) {
                        $total += $item['precio'];
                        echo "<tr>
                                <td>{$item['nombre']}</td>
                                <td>\${$item['precio']}</td>
                                <td><a href='carrito.php?quitar=$id' style='color:red; font-weight:bold;'>Quitar</a></td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center;'>El carrito está vacío</td></tr>";
                }
                ?>
                </tbody>
            </table>
            
            <div style="text-align: right; margin-top: 20px;">
                <h3>Total a Pagar: <span style="color: #27ae60;">$<?php echo number_format($total, 2); ?></span></h3>
            </div>
            
            <?php if($total > 0): ?>
            <form method="POST">
                <button type="submit" name="pagar" class="btn-cliente" style="background:#2ecc71; font-size: 18px;">
                    Confirmar Pago y Finalizar Compra
                </button>
            </form>
            <?php endif; ?>
            
            <br>
            <a href="cliente.php" style="display: block; text-align: center; color: #3498db;">Seguir Comprando</a>
        </div>
    </div>
</body>
</html>