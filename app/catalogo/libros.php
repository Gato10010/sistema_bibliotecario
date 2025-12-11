<?php
// Conectar a la base de datos
require_once '../conexion.php';
$conexion = new Conexion();
$conn = $conexion->conectar();

// Consultar todos los libros con información de autores y categorías
$sql = "SELECT l.*, a.nombre_completo, c.nombre_categoria 
        FROM libro l 
        LEFT JOIN autor a ON l.id_autor = a.id_autor 
        LEFT JOIN categoria c ON l.id_categoria = c.id_categoria";
$libros = $conn->query($sql);
?>

<?php include '../header.php'; ?>

<h2>Lista de Libros</h2>

<div class="card">
    <div class="card-body">
        <?php if ($libros->rowCount() > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Categoría</th>
                        <th>Año</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($libro = $libros->fetch()): ?>
                    <tr>
                        <td><?php echo $libro['titulo_libro']; ?></td>
                        <td><?php echo $libro['nombre_completo']; ?></td>
                        <td><?php echo $libro['nombre_categoria']; ?></td>
                        <td><?php echo $libro['anio_publicacion']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                No hay libros registrados.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../footer.php'; ?>