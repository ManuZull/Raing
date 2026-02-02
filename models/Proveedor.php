<!--  
Los archivos dentro de la carpeta models definen las clases para 
cada una de las tablas de la base de datos.
En este caso, la clase Proveedor representa la tabla proveedor de la base de datos.
Contiene la lógica para interactuar con la base de datos, es decir,
los métodos para realizar operaciones CRUD (Crear, Leer, Actualizar y Eliminar).
-->

<?php
class Proveedor {
    private $db;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($db) {
        $this->db = $db;
    }

    // MÉTODOS PARA REALIZAR OPERACIONES CRUD

    // Obtener todos los proveedores
    public function selectAll() {
        $stmt = $this->db->query("SELECT * FROM proveedor"); // Selecciona todos los proveedores
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Devuelve un array con todos los resultados
    }

    // Crear un nuevo proveedor
    public function create($telefono, $nif, $nombre, $direccion, $poblacion, $email, $deuda_existente) {
        $stmt = $this->db->prepare(
            "INSERT INTO proveedor (telefono, nif, nombre, direccion, poblacion, email, deuda_existente) 
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$telefono, $nif, $nombre, $direccion, $poblacion, $email, $deuda_existente]);
    }

    // Actualizar un proveedor existente
    public function update($codigo, $telefono, $nif, $nombre, $direccion, $poblacion, $email, $deuda_existente) {
        $stmt = $this->db->prepare(
            "UPDATE proveedor 
            SET telefono = ?, nif = ?, nombre = ?, direccion = ?, poblacion = ?, email = ?, deuda_existente = ? 
            WHERE codigo = ?"
        );
        return $stmt->execute([$telefono, $nif, $nombre, $direccion, $poblacion, $email, $deuda_existente, $codigo]);
    }

    // Eliminar un proveedor
    public function delete($codigo) {
        try {
            $stmt = $this->db->prepare("DELETE FROM proveedor WHERE codigo = ?");
            return $stmt->execute([$codigo]);
        } catch (PDOException $e) {
            // Verifica si el error es por clave foránea
            if ($e->getCode() == 23000) {
                throw new Exception("No se puede eliminar el proveedor porque tiene facturas asociadas.");
            } else {
                throw $e;
            }
        }
    }

    // Obtener un proveedor por su código
    public function getById($codigo) {
        $stmt = $this->db->prepare("SELECT * FROM proveedor WHERE codigo = ?");
        $stmt->execute([$codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>