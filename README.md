# Sistema de Gestión para Venta de Componentes de PC

Este proyecto es una aplicación web funcional desarrollada para la **Actividad 2 de la Unidad 2**. El sistema simula una tienda de accesorios y componentes de computadora con manejo de sesiones, roles de usuario y persistencia de datos.

## Características Principales
- **Sistema de Login:** Validación de credenciales mediante base de datos.
- **Seguridad de Contraseñas:** Uso de expresiones regulares para garantizar contraseñas robustas (Mayúscula inicial, número, carácter especial y mínimo 8 caracteres).
- **Control de Roles:** 3 Dashboards distintos (Admin, Vendedor, Cliente).
- **Carrito de Compras:** El cliente puede agregar productos y realizar un pago simulado que descuenta stock en tiempo real.
- **Gestión de Pedidos:** El vendedor visualiza y despacha las compras de los clientes.

##  Usuarios de Prueba
Para probar las diferentes funcionalidades, se pueden utilizar las siguientes credenciales (asegúrese de que cumplan con la política de contraseñas si crea nuevos):

| Usuario | Contraseña | Rol |
| :--- | :--- | :--- |
| **admin** | Admin123! | Administrador |
| **vendedor1** | Vendedor123! | Vendedor |
| **cliente1** | Cliente123! | Cliente |

## Requisitos e Instalación

### 1. Requisitos
- Servidor local (XAMPP, WAMP o Laragon).
- MariaDB / MySQL.
- PHP 7.4 o superior.

### 2. Instalación
1. Clona o descarga este repositorio en tu carpeta `htdocs`.
2. Inicia el panel de control de tu servidor local (Apache y MySQL).
3. Accede a **phpMyAdmin** (`localhost/phpmyadmin`).
4. Crea una nueva base de datos llamada `tienda_pc`.
5. Importa el archivo `tienda_pc.sql` que se encuentra en la raíz de este proyecto.
6. Abre el navegador y dirígete a `http://localhost/tu_carpeta_del_proyecto/`.

## Estructura del Proyecto
- `index.php`: Pantalla de inicio de sesión.
- `validar.php`: Lógica de validación de contraseñas y redirección de roles.
- `admin.php`: Panel de administración (CRUD de usuarios y productos).
- `cliente.php`: Interfaz de tienda para el usuario final.
- `carrito.php`: Gestión de compras y actualización de inventario.
- `vendedor.php`: Panel para despachar órdenes pendientes.
- `estilos.css`: Hoja de estilos unificada para todos los módulos.
- `tienda_pc.sql`: Script para recrear la base de datos completa.

---
**Desarrollado por:** Jorge Bustamante y Eneyda Juliet Celis- Estudiantes de Ingeniería en Informatica 8vo Semestre (ITVO)
