<?php
include('conexion/conexion.php');
include('head.php');

$sql = "SELECT id, titulo, intro, imagen FROM noticia ORDER BY id DESC";
$result = mysqli_query($conexion, $sql); // Usa $conexion directamente

if (!$result) {
    die("Error en consulta: " . mysqli_error($conexion));
}

while ($fila = mysqli_fetch_assoc($result)) {
    echo "<table><tr>";
    echo "<td><img src='{$fila['imagen']}' width='100px'></td>";
    echo "<td>";
    echo "<h3>" . $fila['titulo'] . "</h3>";
    echo "<div style='padding:20px;'> {$fila['intro']}</div>";
    echo "<center><a href='ver.php?id={$fila['id']}'>Leer más...</a></center>";
    echo "</td>";
    echo "</tr></table>";
    echo "<hr>";
}

// Cerrar conexión (opcional)
mysqli_close($conexion);

include('foot.php');
?>