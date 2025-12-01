<?php
session_start();
include('conexion/conexion.php');
include('head.php');
// MOSTRAR MENSAJES
if (isset($_GET['mensaje'])) {
    if ($_GET['mensaje'] == 'eliminado') {
        echo '<div class="alert alert-success">¡Noticia eliminada correctamente!</div>';
    } elseif ($_GET['mensaje'] == 'actualizado') {
        echo '<div class="alert alert-success">¡Noticia actualizada correctamente!</div>';
    } elseif ($_GET['mensaje'] == 'error') {
        echo '<div class="alert alert-danger">Error al procesar la operación.</div>';
    }
}
// CONSULTA DE NOTICIAS
$sql = "SELECT id, titulo, intro,img AS imagen FROM noticia ORDER BY id DESC";
$result = mysqli_query($conexion, $sql);

if (!$result) {
    die("Error en consulta: " . mysqli_error($conexion));
}

// **SI ES ADMIN, mostrar botón para agregar nueva noticia**
if (isset($_SESSION['rol']) && $_SESSION['rol'] == 1) {
    echo '<div style="text-align:right; margin-bottom:20px;">
        <a href="guardarNoticia/agregar_noticia.php" class="btn btn-success">+ Agregar Noticia</a>
      </div>';

}

// MOSTRAR LAS NOTICIAS
while ($fila = mysqli_fetch_assoc($result)) {
    echo "<table><tr>";
    echo "<td><img src='{$fila['imagen']}' width='100px'></td>";
    echo "<td>";

    echo "<h3>{$fila['titulo']}</h3>";
    echo "<div style='padding:20px;'> {$fila['intro']}</div>";
    echo "<center><a href='ver.php?id={$fila['id']}'>Leer más...</a></center>";

    // **BOTONES SOLO PARA ADMINS**
    if (isset($_SESSION['rol']) && $_SESSION['rol'] == 1) {
        echo "
        <div style='margin-top:10px;'>
            <a href='editar.php?id={$fila['id']}' class='btn btn-warning btn-sm'>Editar</a>
            <a href='eliminar.php?id={$fila['id']}' class='btn btn-danger btn-sm'
                onclick=\"return confirm('¿Seguro de eliminar esta noticia?');\">
                Eliminar
            </a>
        </div>
        ";
    }

    echo "</td>";
    echo "</tr></table>";
    echo "<hr>";
}

mysqli_close($conexion);

include('foot.php');
?>
