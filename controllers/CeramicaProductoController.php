<?php
// Inclusión de archivos necesarios:
require_once '../config/database.php';
require_once '../models/Producto.php';

// Instancia del modelo Producto, pasando la conexión a la base de datos
$productoModel = new Producto($db);

// Lógica para GUARDAR UN NUEVO PRODUCTO
// Se ejecuta cuando se envía el formulario de creación
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    error_log("Entrando en el bloque de creación de producto");
    $nombre = $_POST['nombre_producto'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    
    // Manejo de la subida de la foto
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $foto = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $foto_path = '../uploads/' . basename($foto);
        move_uploaded_file($foto_tmp, $foto_path);
    }
    
    // Intenta crear un nuevo producto utilizando el método create() del modelo Producto
    if ($productoModel->create($nombre, $titulo, $foto, $descripcion)) {
        header('Location: ../controllers/CeramicaProductoController.php?action=list');
        exit();
    } else {
        echo "Error al crear el producto.";
    }
}

// Lógica para ACTUALIZAR UN PRODUCTO
// Se ejecuta cuando se envía el formulario de edición
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    error_log("Entrando en el bloque de edición de producto", 0);
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre_producto'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    
    // Manejo de la subida de una nueva foto (si se proporciona)
    $foto = $_POST['foto_actual']; // Conservar la foto actual si no se sube una nueva
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $foto = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $foto_path = '../uploads/' . basename($foto);
        move_uploaded_file($foto_tmp, $foto_path);
    }
    
    // Intenta actualizar el producto utilizando el método update() del modelo Producto
    if ($productoModel->update($codigo, $nombre, $titulo, $foto, $descripcion)) {
        header('Location: ../controllers/CeramicaProductoController.php?action=list');
        exit();
    } else {
        echo "Error al actualizar el producto.";
    }
}

// Lógica para ELIMINAR UN PRODUCTO
// Se ejecuta cuando se hace clic en el botón de eliminar
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    
    // Intenta eliminar el producto utilizando el método delete() del modelo Producto
    if ($productoModel->delete($codigo)) {
        header('Location: ../controllers/CeramicaProductoController.php?action=list');
        exit();
    } else {
        echo "Error al eliminar el producto.";
    }
}

// Lógica para LISTAR PRODUCTOS
// Se ejecuta cuando se accede a la página
if (isset($_GET['action']) && $_GET['action'] == 'list') {
    $productos = $productoModel->selectAll();
    include '../views/layouts/header.php';
    include '../views/productos/admin.php';
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE CREAR PRODUCTO
// Se ejecuta cuando se hace clic en el botón de crear producto
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    include '../views/layouts/header.php';
    include '../views/productos/crear.php';
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE EDITAR PRODUCTO
// Se ejecuta cuando se hace clic en el botón de editar
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $producto = $productoModel->getById($codigo);
    include '../views/layouts/header.php';
    include '../views/productos/editar.php';
    include '../views/layouts/footer.php';
}
?>