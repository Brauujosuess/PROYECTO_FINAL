conexion.php (830 B)
<?php
$servidor = "mysql";
$usuario = "root";
$password = "root";
$basedatos = "final";

// Establecer conexión con la base de datos MySQL
$conexion = mysqli_connect($servidor, $usuario, $password, $basedatos);

// Verificar si la conexión fue exitosa
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// ESTA LÍNEA ES IMPORTANTE: Establecer charset UTF-8
mysqli_set_charset($conexion, "utf8");

// Función EjecutarConsulta
function EjecutarConsulta($sql, $baseDatos = 'final') {
    global $conexion;
    
    if ($baseDatos != 'final') {
        mysqli_select_db($conexion, $baseDatos);
    }
    
    $resultado = mysqli_query($conexion, $sql);
    if (!$resultado) {
        die("Error en consulta: " . mysqli_error($conexion));
    }
    return $resultado;
}
?>