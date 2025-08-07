<?php
require "conecta.php";
$con = conecta();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Solicitante</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e0e7ff;
            text-align: center;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #b5c9f9;
            padding: 10px 20px;
        }

        header .logo h1 {
            margin: 0;
        }
        
        hr {
            border: none;
            border-top: 2px solid #333;
            margin: 10px auto;
            width: 80%;
        }
        .menu {
            display: flex;
        }

        .menu div {
            margin: 0 15px;
            cursor: pointer;
            color: #333;
            font-weight: bold;
        }

        .menu div:hover {
            text-decoration: underline;
        }

        .nav-menu {
            margin-right: 20px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            font-size: 16px;
            margin-left: 20px;
            transition: color 0.3s ease;
        }

        .nav-menu a:hover {
            color: #007bff;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .container h2 {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button[type="submit"] {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        .volver {
            background-color: #000;
            color: #fff;
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            text-decoration: none;
        }

        .volver:hover {
            background-color: #333;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <h1>FONDO VITAL</h1>
        </div>
        <div class="nav-menu">
            <a href="home.php">INICIO</a>
            <a href="acerca.php">ACERCA DE</a>
            <a href="soporte.php">SOPORTE</a>
        </div>
    </header>
    <hr>
    
    <main>
        <div class="container">
            <h2>Agregar Solicitante</h2>
            <form action="solicitante_salva.php" method="post">
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="form-group">
                    <label>CURP:</label>
                    <input type="text" name="curp" required>
                </div>
                <div class="form-group">
                    <label>Edad:</label>
                    <input type="number" name="edad" required>
                </div>
                <div class="form-group">
                    <label>Direccion:</label>
                    <input type="text" name="direccion" required>
                </div>
                <button type="submit">Guardar</button>
            </form>
        </div>
        <a href="solicitante_lista.php" class="volver">← Volver</a>
    </main>
</body>
</html>