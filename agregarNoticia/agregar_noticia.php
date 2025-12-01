<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
    die("Acceso denegado");
}
?>

<form action="../guardar_noticia.php"method="POST" enctype="multipart/form-data">
    <label>Título</label>
    <input type="text" name="titulo" required>

    <label>Introducción</label>
    <textarea name="intro" required></textarea>

    <label>Contenido</label>
    <textarea name="texto" required></textarea>

    <label>Imagen (URL o archivo)</label>
    <input type="text" name="imagen">

    <button type="submit">Guardar</button>
</form>
