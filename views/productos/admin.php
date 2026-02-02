<?php
// Vista para listar todos los productos
?>
<div class="container mt-5">
    <h2>Lista de Productos</h2>
    <a href="../controllers/ProductoController.php?action=create" class="btn btn-primary mb-3">Crear Nuevo Producto</a>
    <?php if (!empty($productos)): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Precio Compra</th>
                    <th>Precio Venta</th>
                    <th>IVA (%)</th>
                    <th>Stock</th>
                    <th>Proveedor</th>
                    <th>Almacén</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($producto['codigo']); ?></td>
                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($producto['precio_compra']); ?></td>
                        <td><?php echo htmlspecialchars($producto['precio_venta']); ?></td>
                        <td><?php echo htmlspecialchars($producto['IVA']); ?></td>
                        <td><?php echo htmlspecialchars($producto['stock']); ?></td>
                        <td><?php echo htmlspecialchars($producto['nombre_proveedor']); ?></td>
                        <td><?php echo htmlspecialchars($producto['nombre_almacen']); ?></td>
                        <td>
                            <a href="../controllers/ProductoController.php?action=edit&codigo=<?php echo $producto['codigo']; ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="../controllers/ProductoController.php?action=delete&codigo=<?php echo $producto['codigo']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info" role="alert">
            No hay productos registrados.
        </div>
    <?php endif; ?>
</div>