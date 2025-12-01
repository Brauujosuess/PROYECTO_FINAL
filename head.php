<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Página de Noticias</title>

    <!-- Estilos generales -->
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
        }

        /* Encabezado */
        header {
            background-color: #ff3befff; /* amarillo */
            padding: 20px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
        }

        /* Menú de navegación */
        #menu {
            background-color: #0C231E; /* verde oscuro */
            color: white;
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 10px 0;
        }

        #menu a {
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            transition: background-color 0.3s, color 0.3s;
        }

        #menu a:hover {
            background-color: #ff3bcbff;
            color: #0C231E;
            border-radius: 5px;
        }

        /* Contenido principal */
        main {
            min-height: 300px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <header>
        Bienvenido a mi sitio de noticias!
    </header>

    <div id="menu">
        <a href="#">Inicio</a>
        <a href="#">Noticias</a>
        <a href="#">Deportes</a>
        <a href="#">Contacto</a>
    </div>

    <main>
     