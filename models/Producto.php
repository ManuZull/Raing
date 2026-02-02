<?php
class Producto {
    private $db;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($db) {
        $this->db = $db;
    }

    // MÉTODOS PARA REALIZAR OPERACIONES CRUD

    // Obtener todos los productos
    public function selectAll() {
        $stmt = $this->db->query("SELECT * FROM productos");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener todos los productos con detalles de proveedores y almacenes
    public function selectAllWithDetails() {
        $sql = "SELECT
                    prod.codigo,
                    prod.nombre,
                    prod.precio_compra,
                    prod.precio_venta,
                    prod.IVA,
                    prod.codigo_proveedor,
                    prov.nombre AS nombre_proveedor,
                    prod.codigo_almacen,
                    alm.nombre_almacen AS nombre_almacen,
                    prod.stock
                FROM
                    productos prod
                JOIN
                    proveedor prov ON prod.codigo_proveedor = prov.codigo
                JOIN
                    almacen alm ON prod.codigo_almacen = alm.codigo";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Validar si un proveedor existe
    private function proveedorExists($codigo_proveedor) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM proveedor WHERE codigo = ?");
        $stmt->execute([$codigo_proveedor]);
        return $stmt->fetchColumn() > 0;
    }

    // Validar si un almacén existe
    private function almacenExists($codigo_almacen) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM almacen WHERE codigo = ?");
        $stmt->execute([$codigo_almacen]);
        return $stmt->fetchColumn() > 0;
    }

    // Crear un nuevo producto
    public function create($nombre, $precio_compra, $precio_venta, $iva, $stock, $codigo_proveedor, $codigo_almacen) {
        // Validar datos
        if (empty($nombre) || !is_numeric($precio_compra) || !is_numeric($precio_venta) || !is_numeric($iva) || !is_numeric($stock)) {
            throw new Exception("Todos los campos son obligatorios y los valores numéricos deben ser válidos.");
        }
        if (!$this->proveedorExists($codigo_proveedor)) {
            throw new Exception("El código de proveedor no existe.");
        }
        if (!$this->almacenExists($codigo_almacen)) {
            throw new Exception("El código de almacén no existe.");
        }

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO productos (nombre, precio_compra, precio_venta, IVA, stock, codigo_proveedor, codigo_almacen) 
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            return $stmt->execute([$nombre, $precio_compra, $precio_venta, $iva, $stock, $codigo_proveedor, $codigo_almacen]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new Exception("No se puede crear el producto debido a una restricción de clave foránea.");
            }
            throw $e;
        }
    }

    // Actualizar un producto existente
    public function update($codigo, $nombre, $precio_compra, $precio_venta, $iva, $stock, $codigo_proveedor, $codigo_almacen) {
        // Validar datos
        if (empty($nombre) || !is_numeric($precio_compra) || !is_numeric($precio_venta) || !is_numeric($iva) || !is_numeric($stock)) {
            throw new Exception("Todos los campos son obligatorios y los valores numéricos deben ser válidos.");
        }
        if (!$this->proveedorExists($codigo_proveedor)) {
            throw new Exception("El código de proveedor no existe.");
        }
        if (!$this->almacenExists($codigo_almacen)) {
            throw new Exception("El código de almacén no existe.");
        }

        try {
            $stmt = $this->db->prepare(
                "UPDATE productos  
                SET nombre = ?, precio_compra = ?, precio_venta = ?, IVA = ?, stock = ?, codigo_proveedor = ?, codigo_almacen = ? 
                WHERE codigo = ?"
            );
            return $stmt->execute([$nombre, $precio_compra, $precio_venta, $iva, $stock, $codigo_proveedor, $codigo_almacen, $codigo]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new Exception("No se puede actualizar el producto debido a una restricción de clave foránea.");
            }
            throw $e;
        }
    }

    // Eliminar un producto
    public function delete($codigo) {
        try {
            $stmt = $this->db->prepare("DELETE FROM productos WHERE codigo = ?");
            return $stmt->execute([$codigo]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new Exception("No se puede eliminar el producto porque está asociado a otras entidades.");
            }
            throw $e;
        }
    }

    // Obtener un producto por su código
    public function getById($codigo) {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE codigo = ?");
        $stmt->execute([$codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Aumentar el stock de un producto
    public function aumentarStock($codigo, $cantidad) {
        if (!is_numeric($cantidad) || $cantidad < 0) {
            throw new Exception("La cantidad debe ser un número positivo.");
        }
        $stmt = $this->db->prepare("UPDATE productos SET stock = stock + ? WHERE codigo = ?");
        return $stmt->execute([$cantidad, $codigo]);
    }
    
    // Reducir el stock de un producto
    public function reducirStock($codigo, $cantidad) {
        if (!is_numeric($cantidad) || $cantidad < 0) {
            throw new Exception("La cantidad debe ser un número positivo.");
        }
        $producto = $this->getById($codigo);
        if ($producto && $producto['stock'] >= $cantidad) {
            $stmt = $this->db->prepare("UPDATE productos SET stock = stock - ? WHERE codigo = ?");
            return $stmt->execute([$cantidad, $codigo]);
        }
        throw new Exception("No hay suficiente stock para reducir.");
    }
}
?>