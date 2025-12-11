<?php
// Conectar a la base de datos
require_once '../conexion.php';
$conexion = new Conexion();
$conn = $conexion->conectar();

// Consultar todos los autores
$autores = $conn->query("SELECT * FROM autor");
?>

<?php include '../header.php'; ?>

<h2>Lista de Autores</h2>

<div class="card">
    <div class="card-body">
        <?php if ($autores->rowCount() > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Nacionalidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($autor = $autores->fetch()): ?>
                    <tr>
                        <td><?php echo $autor['nombre_completo']; ?></td>
                        <td><?php echo $autor['nacionalidad']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                No hay autores registrados.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../footer.php'; ?>