<?php
session_start();
include('conexion/conexion.php');

// VERIFICAR QUE EL USUARIO SEA ADMINISTRADOR
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
    header("Location: login.php");
    exit();
}

// VERIFICAR QUE SE RECIBIÓ UN ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);

// ELIMINAR LA NOTICIA
$sql = "DELETE FROM noticia WHERE id = $id";

if (mysqli_query($conexion, $sql)) {
    // Redirigir con mensaje de éxito
    header("Location: login.php?mensaje=eliminado");
} else {
    // Redirigir con mensaje de error
    header("Location: login.php?mensaje=error");
}

mysqli_close($conexion);
?>