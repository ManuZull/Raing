<!-- 
Este archivo maneja la lógica para la sección de proveedores.
Es el intermediario entre los archivos de la vista (views/proveedores) y el modelo (models/Proveedor.php).
Recibe las peticiones del usuario, interactúa con los modelos para obtener o modificar datos, 
y luego selecciona la vista que se debe mostrar al usuario.
    - La lógica para listar, crear, modificar y eliminar proveedores utiliza
    los métodos definidos en el modelo Proveedor.php (selectAll(), create(), update() y delete()).
    - Este controlador es el responsable de que se añadan a todas las páginas el header y el footer comunes.
-->

<?php
// Inclusión de archivos necesarios:
require_once '../config/database.php';
require_once '../models/Proveedor.php';

// Instancia del modelo Proveedor, pasando la conexión a la base de datos
$proveedorModel = new Proveedor($db);

// Lógica para GUARDAR UN NUEVO PROVEEDOR
// Se ejecuta cuando se envía el formulario de creación
// Recupera los datos del formulario enviados con el método POST
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    error_log("Entrando en el bloque de creación de proveedor");
    $telefono = $_POST['telefono'];
    $nif = $_POST['nif'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $poblacion = $_POST['poblacion'];
    $email = $_POST['email'];
    $deuda_existente = $_POST['deuda_existente'];

    // Intenta crear un nuevo proveedor utilizando el método create() del modelo Proveedor
    if ($proveedorModel->create($telefono, $nif, $nombre, $direccion, $poblacion, $email, $deuda_existente)) {
        header('Location: ../controllers/ProveedorController.php?action=list'); // Redirige a la lista de proveedores
        exit(); // Detiene la ejecución del script después de la redirección
    } else {
        echo "Error al crear el proveedor.";
    }
}

// Lógica para ACTUALIZAR UN PROVEEDOR
// Se ejecuta cuando se envía el formulario de edición
// Recupera los datos del formulario enviados con el método POST
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    error_log("Entrando en el bloque de edición de proveedor", 0); // Log para depuración
    $codigo = $_POST['codigo'];
    $telefono = $_POST['telefono'];
    $nif = $_POST['nif'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $poblacion = $_POST['poblacion'];
    $email = $_POST['email'];
    $deuda_existente = $_POST['deuda_existente'];

    // Intenta actualizar un proveedor utilizando el método update() del modelo Proveedor
    if ($proveedorModel->update($codigo, $telefono, $nif, $nombre, $direccion, $poblacion, $email, $deuda_existente)) {
        header('Location: ../controllers/ProveedorController.php?action=list'); // Redirige a la lista de proveedores
        exit(); // Detiene la ejecución del script después de la redirección
    } else {
        echo "Error al actualizar el proveedor.";
    }
}

// Lógica para ELIMINAR UN PROVEEDOR
// Se ejecuta cuando se hace clic en el botón de eliminar
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    // Intenta eliminar un proveedor con un bloque try-catch
    try {
        if ($proveedorModel->delete($codigo)) {
            header('Location: ../controllers/ProveedorController.php?action=list'); // Redirige a la lista
            exit(); // Detiene la ejecución del script después de la redirección
        } else {
            throw new Exception("Error al eliminar el proveedor.");
        }
    } catch (Exception $e) {
        // Muestra una alerta Bootstrap si no se puede eliminar el proveedor
        include '../views/layouts/header.php';
        echo '
            <div class="container mt-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error</h4>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <hr>
                    <a href="../controllers/ProveedorController.php?action=list" class="btn btn-primary">Volver a la lista de proveedores</a>
                </div>
            </div>
        ';
        include '../views/layouts/footer.php';
        exit();
    }
}

// Lógica para LISTAR PROVEEDORES
// Se ejecuta cuando se accede a la página
if (isset($_GET['action']) && $_GET['action'] == 'list') {
    $proveedores = $proveedorModel->selectAll();
    include '../views/layouts/header.php';
    include '../views/proveedores/index.php'; // Vista principal para listar proveedores
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE CREAR PROVEEDOR
// Se ejecuta cuando se hace clic en el botón de crear proveedor
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    include '../views/layouts/header.php';
    include '../views/proveedores/crear.php';
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE EDITAR PROVEEDOR
// Se ejecuta cuando se hace clic en el botón de editar
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $proveedor = $proveedorModel->getById($codigo);
    include '../views/layouts/header.php';
    include '../views/proveedores/editar.php';
    include '../views/layouts/footer.php';
}

?>