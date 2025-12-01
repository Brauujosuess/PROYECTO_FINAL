<?php
session_start();
include('../conexion/conexion.php');

if ($_SESSION['rol'] != 1) {
    die("Acceso denegado");
}

$titulo = $_POST['titulo'];
$intro = $_POST['intro'];
$imagen = $_POST['imagen'];

$sql = "INSERT INTO noticia (titulo, intro, texto, imagen)
        VALUES ('$titulo', '$intro', '$texto', '$imagen')";
mysqli_query($conexion, $sql);

header("Location: index.php");
?>
