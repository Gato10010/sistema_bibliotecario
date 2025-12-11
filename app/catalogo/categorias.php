<?php
    // Conexxiona a la BD
    require_once '../conexion.php';
    $conexion = new Conexion();
    $conn = $conexion->conectar();
    
    //Consultar todos los categorias en la BD
    $categorias = $conn->query('SELECT * FROM "Categoria"');
?>

<?PHP INCLUDE '../header.php'; ?>

<!-- Codigo en HTML  para la presentacion de datos-->
    <h2>Lista de categorias</h2>
    <div class="card">   
        <div class="card-body">
            <?php if($categorias ->rowCount() >0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <tr>Nombre</tr>
                        <tr>Descripcion</tr>
                    </tr>
                </thead>
                <tbody>
                    <? while($Categoria = $categorias->fetch()):?>
                        <tr>
                            <td><?php echo $Categoria["Nombre_categoria"];?> </td>
                            <td><?php echo $Categoria["Descripcion"];?> </td>
                        </tr>
                        <?php endwhile;?>
                </tbody>
            </table>
            <?php else: ?>
                <div class="alert alert-info">
                    No hay categorias registrados.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../footer.php'; ?>