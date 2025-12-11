<?php
    // Conexxiona a la BD
    require_once '../conexion.php';
    $conexion = new Conexion();
    $conn = $conexion->conectar();
    
    //Consultar todos los autores en la BD
    $autores = $conn->query('SELECT * FROM "Autor"');
?>

<?php include '../header.php';?>

<!-- Codigo en HTML  para la presentacion de datos-->
    <h2>Lista de autores</h2>
    <div class="card">   
        <div class="card-body">
            <?php if($autores ->rowCount() >0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <tr>Nombre</tr>
                        <tr>Fecha de nacimiento</tr>
                        <tr>Nacionalidad</tr>
                    </tr>
                </thead>
                <tbody>
                    <? while($Autor = $autores->fetch()):?>
                        <tr>
                            <td><?php echo $Autor["Nombre_completo"];?> </td>
                            <td><?php echo $Autor["Fecha_nac"];?> </td>
                            <td><?php echo $Autor["Nacionalidad"];?> </td>
                        </tr>
                        <?php endwhile;?>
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