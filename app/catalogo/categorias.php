<?php
// Conectar a la base de datos
require_once '../conexion.php';
$conexion = new Conexion();
$conn = $conexion->conectar();

// Consultar todas las categorías
$categorias = $conn->query("SELECT * FROM categoria");
?>

<?php include '../header.php'; ?>

<h2>Lista de Categorías</h2>

<div class="card">
    <div class="card-body">
        <?php if ($categorias->rowCount() > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($categoria = $categorias->fetch()): ?>
                    <tr>
                        <td><?php echo $categoria['nombre_categoria']; ?></td>
                        <td><?php echo $categoria['descripcion']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                No hay categorías registradas.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../footer.php'; ?>