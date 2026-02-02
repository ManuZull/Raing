<?php
require_once '../config/database.php';
require_once '../models/Producto.php';

// Instancia del modelo Producto
$productoModel = new Producto($db);

// Función auxiliar para manejar errores de inclusión de archivos
function includeWithErrorHandling($file) {
    if (file_exists($file)) {
        include $file;
    } else {
        echo '
            <div class="container mt-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error</h4>
                    <p>No se pudo encontrar el archivo: ' . htmlspecialchars($file) . '</p>
                    <hr>
                    <a href="javascript:history.back()" class="btn btn-outline-danger">Volver atrás</a>
                </div>
            </div>
        ';
        exit();
    }
}

// Lógica para GUARDAR UN NUEVO PRODUCTO
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    error_log("Entrando en el bloque de creación de producto");
    $nombre = $_POST['nombre'] ?? '';
    $precio_compra = $_POST['precio_compra'] ?? '';
    $precio_venta = $_POST['precio_venta'] ?? '';
    $iva = $_POST['iva'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $codigo_proveedor = $_POST['codigo_proveedor'] ?? '';
    $codigo_almacen = $_POST['codigo_almacen'] ?? '';

    try {
        if ($productoModel->create($nombre, $precio_compra, $precio_venta, $iva, $stock, $codigo_proveedor, $codigo_almacen)) {
            header('Location: ../controllers/ProductoController.php?action=list');
            exit();
        } else {
            throw new Exception("Error al crear el producto.");
        }
    } catch (Exception $e) {
        include '../views/layouts/header.php';
        echo '
            <div class="container mt-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error</h4>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <hr>
                    <a href="javascript:history.back()" class="btn btn-outline-danger">Volver atrás</a>
                </div>
            </div>
        ';
        include '../views/layouts/footer.php';
        exit();
    }
}

// Lógica para ACTUALIZAR UN PRODUCTO
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    error_log("Entrando en el bloque de edición de producto", 0);
    $codigo = $_POST['codigo'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $precio_compra = $_POST['precio_compra'] ?? '';
    $precio_venta = $_POST['precio_venta'] ?? '';
    $iva = $_POST['iva'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $codigo_proveedor = $_POST['codigo_proveedor'] ?? '';
    $codigo_almacen = $_POST['codigo_almacen'] ?? '';

    try {
        if ($productoModel->update($codigo, $nombre, $precio_compra, $precio_venta, $iva, $stock, $codigo_proveedor, $codigo_almacen)) {
            header('Location: ../controllers/ProductoController.php?action=list');
            exit();
        } else {
            throw new Exception("Error al actualizar el producto.");
        }
    } catch (Exception $e) {
        include '../views/layouts/header.php';
        echo '
            <div class="container mt-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error</h4>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <hr>
                    <a href="javascript:history.back()" class="btn btn-outline-danger">Volver atrás</a>
                </div>
            </div>
        ';
        include '../views/layouts/footer.php';
        exit();
    }
}

// Lógica para ELIMINAR UN PRODUCTO
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];

    try {
        if ($productoModel->delete($codigo)) {
            header('Location: ../controllers/ProductoController.php?action=list');
            exit();
        } else {
            throw new Exception("Error al eliminar el producto.");
        }
    } catch (Exception $e) {
        include '../views/layouts/header.php';
        echo '
            <div class="container mt-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error al eliminar</h4>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <hr>
                    <a href="javascript:history.back()" class="btn btn-outline-danger">Volver atrás</a>
                </div>
            </div>
        ';
        include '../views/layouts/footer.php';
        exit();
    }
}

// Lógica para LISTAR PRODUCTOS
if (isset($_GET['action']) && $_GET['action'] == 'list') {
    $productos = $productoModel->selectAllWithDetails();
    include '../views/layouts/header.php';
    includeWithErrorHandling('../views/productos/admin.php');
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE CREAR PRODUCTO
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    include '../views/layouts/header.php';
    includeWithErrorHandling('../views/productos/crear.php');
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE EDITAR PRODUCTO
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $producto = $productoModel->getById($codigo);
    if ($producto) {
        include '../views/layouts/header.php';
        includeWithErrorHandling('../views/productos/editar.php');
        include '../views/layouts/footer.php';
    } else {
        include '../views/layouts/header.php';
        echo '
            <div class="container mt-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error</h4>
                    <p>El producto no existe.</p>
                    <hr>
                    <a href="../controllers/ProductoController.php?action=list" class="btn btn-outline-danger">Volver a la lista</a>
                </div>
            </div>
        ';
        include '../views/layouts/footer.php';
    }
}
?>