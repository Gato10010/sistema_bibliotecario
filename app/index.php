<?php
// Incluir conexión a la base de datos
require_once 'conexion.php';
$conexion = new Conexion();
$conn = $conexion->conectar();
?>

<?php include 'header.php'; ?>

<!-- Título principal -->
<h1 class="text-center mb-4">Biblioteca Municipal</h1>
<p class="lead text-center">Sistema de Gestión Digital</p>

<!-- Tarjetas de estadísticas -->
<div class="row mt-5">
    <?php
    // Consultar estadísticas
    try {
        $total_libros = $conn->query("SELECT COUNT(*) FROM libro")->fetchColumn();
        $total_autores = $conn->query("SELECT COUNT(*) FROM autor")->fetchColumn();
        $total_socios = $conn->query("SELECT COUNT(*) FROM socio")->fetchColumn();
    } catch (Exception $e) {
        $total_libros = $total_autores = $total_socios = 0;
    }
    ?>

    <!-- Tarjeta Libros -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary text-center">
            <div class="card-body">
                <h3><?php echo $total_libros; ?></h3>
                <p>Libros</p>
            </div>
        </div>
    </div>

    <!-- Tarjeta Autores -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success text-center">
            <div class="card-body">
                <h3><?php echo $total_autores; ?></h3>
                <p>Autores</p>
            </div>
        </div>
    </div>

    <!-- Tarjeta Socios -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-warning text-center">
            <div class="card-body">
                <h3><?php echo $total_socios; ?></h3>
                <p>Socios</p>
            </div>
        </div>
    </div>
</div>

<!-- Enlaces a módulos -->
<div class="row mt-4">
    <div class="col-md-12 text-center">
        <h4>Módulos del Sistema</h4>
        <a href="catalogo/libros.php" class="btn btn-primary me-2">Ver Libros</a>
        <a href="catalogo/autores.php" class="btn btn-success me-2">Ver Autores</a>
        <a href="catalogo/categorias.php" class="btn btn-info">Ver Categorías</a>
    </div>
</div>

<?php include 'footer.php'; ?>