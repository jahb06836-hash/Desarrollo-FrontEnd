<?php 
session_start(); 
include('conexion.php');

// Verificación de seguridad
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

// --- LÓGICA DE ELIMINACIÓN ---
if (isset($_GET['eliminar_u'])) {
    $id = $_GET['eliminar_u'];
    mysqli_query($conexion, "DELETE FROM usuarios WHERE id = $id");
    header("Location: admin.php");
}

if (isset($_GET['eliminar_p'])) {
    $id = $_GET['eliminar_p'];
    mysqli_query($conexion, "DELETE FROM productos WHERE id = $id");
    header("Location: admin.php");
}

// --- LÓGICA DE REGISTRO DE USUARIO ---
if (isset($_POST['reg_usuario'])) {
    $u = $_POST['nuevo_usuario'];
    $p = $_POST['nueva_pass'];
    $r = $_POST['nuevo_rol'];
    $regex = '/^[A-Z](?=.*[a-z])(?=.*\d)(?=.*[\W_]).{7,}$/';

    if (preg_match($regex, $p)) {
        mysqli_query($conexion, "INSERT INTO usuarios (usuario, password, rol) VALUES ('$u', '$p', '$r')");
    } else {
        echo "<script>alert('La contraseña no cumple los requisitos');</script>";
    }
}

// --- LÓGICA DE REGISTRO DE PRODUCTO ---
if (isset($_POST['reg_producto'])) {
    $n = $_POST['nombre']; $p = $_POST['precio']; $s = $_POST['stock'];
    mysqli_query($conexion, "INSERT INTO productos (nombre, precio, stock) VALUES ('$n', '$p', '$s')");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Admin - Gestión Total</title>
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar admin">
            <h2>SISTEMA PC</h2>
            <p>Panel: Administrador</p>
            <hr>
            <a href="logout.php" style="color:white; display:block; margin-top:20px;">Cerrar Sesión</a>
        </nav>
        
        <main class="content">
            <h2>Gestión de Usuarios y Productos</h2>
            
            <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                <div class="card">
                    <h3>Nuevo Usuario</h3>
                    <form method="POST">
                        <input type="text" name="nuevo_usuario" placeholder="Usuario" required>
                        <input type="password" name="nueva_pass" placeholder="Contraseña (Mayús, #, @)" required>
                        <select name="nuevo_rol">
                            <option value="cliente">Cliente</option>
                            <option value="vendedor">Vendedor</option>
                            <option value="admin">Admin</option>
                        </select>
                        <button type="submit" name="reg_usuario" class="btn-admin">Crear Usuario</button>
                    </form>
                </div>

                <div class="card">
                    <h3>Nuevo Producto</h3>
                    <form method="POST">
                        <input type="text" name="nombre" placeholder="Nombre Componente" required>
                        <input type="number" step="0.01" name="precio" placeholder="Precio" required>
                        <input type="number" name="stock" placeholder="Stock Inicial" required>
                        <button type="submit" name="reg_producto" class="btn-admin" style="background:#2ecc71;">Registrar Producto</button>
                    </form>
                </div>
            </div>

            <div class="card" style="max-width: 100%; margin-bottom: 20px;">
                <h3>Usuarios Registrados</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Usuario</th><th>Rol</th><th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conexion, "SELECT * FROM usuarios");
                        while($f = mysqli_fetch_assoc($res)){
                            echo "<tr>
                                    <td>{$f['id']}</td>
                                    <td>{$f['usuario']}</td>
                                    <td>{$f['rol']}</td>
                                    <td><a href='admin.php?eliminar_u={$f['id']}' style='color:red;'>Eliminar</a></td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="card" style="max-width: 100%;">
                <h3>Inventario de Productos</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Producto</th><th>Precio</th><th>Stock</th><th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res_p = mysqli_query($conexion, "SELECT * FROM productos");
                        while($p = mysqli_fetch_assoc($res_p)){
                            echo "<tr>
                                    <td>{$p['id']}</td>
                                    <td>{$p['nombre']}</td>
                                    <td>\${$p['precio']}</td>
                                    <td>{$p['stock']}</td>
                                    <td><a href='admin.php?eliminar_p={$p['id']}' style='color:red;'>Eliminar</a></td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>