<?php
session_start();
include('conexion.php');

if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'vendedor') {
    header("Location: index.php");
    exit();
}

// Lógica para despachar orden
if (isset($_GET['despachar'])) {
    $id_ped = $_GET['despachar'];
    mysqli_query($conexion, "UPDATE pedidos SET estado = 'Despachado' WHERE id = $id_ped");
    header("Location: vendedor.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="estilos.css">
    <title>Panel Vendedor</title>
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar vendedor">
            <h2>VENDEDOR</h2>
            <p>Gestión de Entregas</p>
            <hr>
            <a href="logout.php" style="color:white;">Cerrar Sesión</a>
        </nav>

        <main class="content">
            <h2>Pedidos de Clientes</h2>
            <div class="card" style="max-width: 100%;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Producto</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conexion, "SELECT * FROM pedidos ORDER BY fecha DESC");
                        while($ped = mysqli_fetch_assoc($res)) {
                            $color = ($ped['estado'] == 'Pendiente') ? 'orange' : 'green';
                            echo "<tr>
                                    <td>#{$ped['id']}</td>
                                    <td>{$ped['usuario']}</td>
                                    <td>{$ped['producto']}</td>
                                    <td>\${$ped['precio']}</td>
                                    <td style='color: $color; font-weight:bold;'>{$ped['estado']}</td>
                                    <td>";
                            if($ped['estado'] == 'Pendiente') {
                                echo "<a href='vendedor.php?despachar={$ped['id']}' style='color:blue;'>Marcar como Despachado</a>";
                            } else {
                                echo "Listo";
                            }
                            echo "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>