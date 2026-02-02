<?php
// Inclusión de archivos necesarios:
require_once '../config/database.php';
require_once '../models/Empleado.php';

// Instancia del modelo Empleado, pasando la conexión a la base de datos
$empleadoModel = new Empleado($db);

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

// Lógica para GUARDAR UN NUEVO EMPLEADO
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    error_log("Entrando en el bloque de creación de empleado");
    $telefono = $_POST['telefono'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';

    // Validar datos antes de crear
    if (!empty($telefono) && !empty($nombre) && !empty($email)) {
        if ($empleadoModel->create($telefono, $nombre, $email)) {
            header('Location: ../controllers/EmpleadoController.php?action=list');
            exit();
        } else {
            echo '
                <div class="container mt-5">
                    <div class="alert alert-danger" role="alert">
                        <h4 class="alert-heading">Error</h4>
                        <p>Error al crear el empleado.</p>
                        <hr>
                        <a href="javascript:history.back()" class="btn btn-outline-danger">Volver atrás</a>
                    </div>
                </div>
            ';
            exit();
        }
    } else {
        echo '
            <div class="container mt-5">
                <div class="alert alert-warning" role="alert">
                    <h4 class="alert-heading">Advertencia</h4>
                    <p>Todos los campos son obligatorios.</p>
                    <hr>
                    <a href="javascript:history.back()" class="btn btn-outline-warning">Volver atrás</a>
                </div>
            </div>
        ';
        exit();
    }
}

// Lógica para ACTUALIZAR UN EMPLEADO
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    error_log("Entrando en el bloque de edición de empleado", 0);
    $codigo = $_POST['codigo'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';

    // Validar datos antes de actualizar
    if (!empty($codigo) && !empty($telefono) && !empty($nombre) && !empty($email)) {
        if ($empleadoModel->update($codigo, $telefono, $nombre, $email)) {
            header('Location: ../controllers/EmpleadoController.php?action=list');
            exit();
        } else {
            echo '
                <div class="container mt-5">
                    <div class="alert alert-danger" role="alert">
                        <h4 class="alert-heading">Error</h4>
                        <p>Error al actualizar el empleado.</p>
                        <hr>
                        <a href="javascript:history.back()" class="btn btn-outline-danger">Volver atrás</a>
                    </div>
                </div>
            ';
            exit();
        }
    } else {
        echo '
            <div class="container mt-5">
                <div class="alert alert-warning" role="alert">
                    <h4 class="alert-heading">Advertencia</h4>
                    <p>Todos los campos son obligatorios.</p>
                    <hr>
                    <a href="javascript:history.back()" class="btn btn-outline-warning">Volver atrás</a>
                </div>
            </div>
        ';
        exit();
    }
}

// Lógica para ELIMINAR UN EMPLEADO
elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];

    try {
        if ($empleadoModel->delete($codigo)) {
            header('Location: ../controllers/EmpleadoController.php?action=list');
            exit();
        } else {
            throw new Exception("Error al eliminar el empleado.");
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

// Lógica para LISTAR EMPLEADOS
if (isset($_GET['action']) && $_GET['action'] == 'list') {
    $empleados = $empleadoModel->selectAll();
    include '../views/layouts/header.php';
    includeWithErrorHandling('../views/empleados/admin.php');
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE CREAR EMPLEADO
elseif (isset($_GET['action']) && $_GET['action'] == 'create') {
    include '../views/layouts/header.php';
    includeWithErrorHandling('../views/empleados/crear.php');
    include '../views/layouts/footer.php';
}

// Lógica para mostrar el FORMULARIO DE EDITAR EMPLEADO
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $empleado = $empleadoModel->getById($codigo);
    if ($empleado) {
        include '../views/layouts/header.php';
        includeWithErrorHandling('../views/empleados/editar.php');
        include '../views/layouts/footer.php';
    } else {
        include '../views/layouts/header.php';
        echo '
            <div class="container mt-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error</h4>
                    <p>El empleado no existe.</p>
                    <hr>
                    <a href="../controllers/EmpleadoController.php?action=list" class="btn btn-outline-danger">Volver a la lista</a>
                </div>
            </div>
        ';
        include '../views/layouts/footer.php';
    }
}
?>