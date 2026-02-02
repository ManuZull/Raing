<!-- 
Este archivo maneja la lógica para la sección de productos.
Es el intermediario entre los archivos de la vista (views/productos) y el modelo (models/Producto.php).
Recibe las peticiones del usuario, interactúa con los modelos para obtener o modificar datos, 
y luego selecciona la vista que se debe mostrar al usuario.
    - La lógica para listar, crear, modificar y eliminar productos utiliza
    los métodos definidos en el modelo Producto.php (selectAll(), create(), update() y delete()).
    - Este controlador es el responsable de que se añadan a todas las páginas el header y el footer comunes.
-->

<?php
// Inclusión de archivos necesarios:
require_once '../config/database.php';
require_once '../models/Producto.php';

// Instancia del modelo Producto, pasando la conexión a la base de datos
$productoModel = new Producto($db);

// Lógica para GUARDAR UN NUEVO PRODUCTO
// Se ejecuta cuando se envía el formulario de creación
// Recupera los datos del formulario enviados con el método POST
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    error_log("Entrando en el bloque de creación de producto");
    $nombre = $_POST['nombre'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $iva = $_POST['IVA'];
    $stock = 0;
    $codigo_proveedor = $_POST['codigo_proveedor'];
    $codigo_almacen = $_POST['codigo_almacen'];

    // Intenta crear un nuevo producto utilizando el método create() del modelo Producto
    if ($productoModel->create($nombre, $precio_compra, $precio_venta, $iva, $stock, $codigo_proveedor, $codigo_almacen)) {	
        header('Location: ../controllers/ProductoController.php?action=list'); // Redirige a la lista de productos
        exit(); // Detiene la ejecución del script después de la redirección
    } else {
        echo "Error al crear el producto.";
    }
}

// Lógica para ACTUALIZAR UN PRODUCTO
// Se ejecuta cuando se envía el formulario de edición
// Recupera los datos del formulario enviados con el método POST
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    error_log("Entrando en el bloque de edición de producto", 0); // Log para depuración
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $iva = $_POST['IVA'];
    $stock = $_POST['stock'];
    $codigo_proveedor = $_POST['codigo_proveedor'];
    $codigo_almacen = $_POST['codigo_almacen'];

    // Intenta actualizar un producto utilizando el método update() del modelo Producto
    if ($productoModel->update($codigo, $nombre, $precio_compra, $precio_venta, $iva, $stock, $codigo_proveedor, $codigo_almacen)) {
        header('Location: ../controllers/ProductoController.php?action=list'); // Redirige a la lista de productos
        exit(); // Detiene la ejecución del script después de la redirección
    } else {
        echo "Error al actualizar el producto.";
    }
}

// Lógica para ELIMINAR UN PRODUCTO
// Se ejecuta cuando se hace clic en el botón de eliminar
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    // Intenta eliminar un producto con un bloque try-catch
    try {
        if ($productoModel->delete($codigo)) {
            header('Location: ../controllers/ProductoController.php?action=list'); // Redirige a la lista
            exit(); // Detiene la ejecución del script después de la redirección
        } else {
            throw new Exception("Error al eliminar el producto.");
        }
    } catch (Exception $e) {
        // Muestra una alerta Bootstrap si no se puede eliminar el producto
        include '../views/layouts/header.php';
        echo '
            <div class="container mt-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error</h4>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <hr>
                    <a href="../controllers/ProductoController.php?action=list" class="btn btn-primary">Volver a la lista de productos</a>
                </div>
            </div>
        ';
        include '../views/layouts/footer.php';
        exit();
    }
}

// Lógica para LISTAR PRODUCTOS
// Se ejecuta cuando se accede a la página
if (isset($_GET['action']) && $_GET['action'] == 'list') {
    $productos = $productoModel->selectAllWithDetails(); 
    include '../views/layouts/header.php';
    include '../views/productos/editar.php'; 
    include '../views/productos/crear.php'; 
    include '../views/productos/index.php'; // Vista principal para listar productos
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE CREAR PRODUCTOS
// Se ejecuta cuando se hace clic en el botón de crear producto
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    // Necesitamos los proveedores y almacenes para llenar los selects en el formulario
    require_once '../models/Proveedor.php';
    $proveedorModel = new Proveedor($db);
    $proveedores = $proveedorModel->selectAll();
    // Almacenes
    require_once '../models/Almacen.php';
    $almacenModel = new Almacen($db);
    $almacenes = $almacenModel->selectAll();

    include '../views/layouts/header.php';
    include '../views/productos/crear.php';
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE EDITAR PRODUCTO
// Se ejecuta cuando se hace clic en el botón de editar
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $producto = $productoModel->getById($codigo);

    // Necesitamos los proveedores y almacenes para llenar los selects en el formulario
    require_once '../models/Proveedor.php';
    $proveedorModel = new Proveedor($db);
    $proveedores = $proveedorModel->selectAll();
    // Almacenes
    require_once '../models/Almacen.php';
    $almacenModel = new Almacen($db);
    $almacenes = $almacenModel->selectAll();

    include '../views/layouts/header.php';
    include '../views/productos/editar.php';
    include '../views/layouts/footer.php';
}

?>