<?php
    // Conexxiona a la BD
    require_once '../conexion.php';
    $conexion = new Conexion();
    $conn = $conexion->conectar();
    
    //Consultar todos los libros en la BD

    $sql = "SELECT L.*, A.Nombre_completo,
        C.Nombre_categoria FROM
        Libro 1
        LEFT JOIN Autor A ON L.Id_autor = A.Id_autor
        LEFT JOIN Categoria C ON L.Id_categoria = C.Id_categoria";

    $libros = $conn->query($sql);
?>

<?php include '../header.php';?>

<!-- Codigo en HTML  para la presentacion de datos-->
    <h2>Lista de libros registrados</h2>
    <div class="card">   
        <div class="card-body">
            <?php if($libros ->rowCount() >0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <tr>Titulo</tr>
                        <tr>Nombre del autor</tr>
                        <tr>Categoria</tr>
                        <tr>Año</tr>
                    </tr>
                </thead>
                <tbody>
                    <? while($Libro = $libros->fetch()):?>
                        <tr>
                            <td><?php echo $Libro["Titulo"];?> </td>
                            <td><?php echo $Libro["Nombre_completo"];?> </td>
                            <td><?php echo $Libro["Nombre_categoria"];?> </td>
                            <td><?php echo $Libro["Anio_publicacion"];?> </td>
                        </tr>
                        <?php endwhile;?>
                </tbody>
            </table>
            <?php else: ?>
                <div class="alert alert-info">
                    Inventario de libros vacio.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../footer.php'; ?>