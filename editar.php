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

// CONSULTAR LA NOTICIA ACTUAL
$sql = "SELECT * FROM noticia WHERE id = $id";
$result = mysqli_query($conexion, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: login.php");
    exit();
}

$noticia = mysqli_fetch_assoc($result);

// SI SE ENVIÓ EL FORMULARIO, ACTUALIZAR
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = mysqli_real_escape_string($conexion, $_POST['titulo']);
    $intro = mysqli_real_escape_string($conexion, $_POST['intro']);
    $texto = mysqli_real_escape_string($conexion, $_POST['texto']);
    $categoria = mysqli_real_escape_string($conexion, $_POST['categoria']);
    
    // Si se subió una nueva imagen
    $imagen = $noticia['img']; // mantener la actual
    if (!empty($_POST['imagen'])) {
        $imagen = mysqli_real_escape_string($conexion, $_POST['imagen']);
    }

    $sql_update = "UPDATE noticia SET 
                   titulo = '$titulo',
                   intro = '$intro',
                   texto = '$texto',
                   img = '$imagen',
                   categoria = '$categoria'
                   WHERE id = $id";

    if (mysqli_query($conexion, $sql_update)) {
        header("Location: login.php?mensaje=actualizado");
        exit();
    } else {
        $error = "Error al actualizar: " . mysqli_error($conexion);
    }
}

include('head.php');
?>

<div class="container mt-5">
    <h2>Editar Noticia</h2>
    
    <?php if (isset($error)): ?>
        <div