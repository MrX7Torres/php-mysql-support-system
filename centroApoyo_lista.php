<?php 
require "conecta.php";
$con = conecta();

// Consulta para obtener los datos
$sql = "SELECT * FROM centro_apoyo";
$res = $con->query($sql);
$num = $res->num_rows;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fondo Vital - Centro de Apoyo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e0e8ff;
            color: #333;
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

        main {
            padding: 20px;
            text-align: center;
        }

        main h2 {
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        .table-container {
            width: 80%;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .table-header, .table-row {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ccc;
        }

        .table-header {
            background-color: #a9bff5;
            color: #fff;
            font-weight: bold;
        }

        .table-row {
            background-color: #f0f0ff;
        }

        .table-row:nth-child(odd) {
            background-color: #f8d7f4;
        }

        .table-cell {
            flex: 1;
            padding: 5px;
        }

        .editar, .eliminar, .reporte {
            background-color: #4CAF50;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin: 0 5px;
        }

        .eliminar {
            background-color: #EF4444;
        }

        .reporte {
            background-color: #007BFF;
        }

        .editar:hover {
            background-color: #45a049;
        }

        .eliminar:hover {
            background-color: #d11f1f;
        }

        .reporte:hover {
            background-color: #0056b3;
        }

        .agregar {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            margin: 20px 0;
            display: inline-block;
        }

        .volver, .agregar {
            background-color: #000;
            color: #fff;
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 20px 10px;
            text-decoration: none;
        }

        .agregar {
            background-color: #007bff;
        }

        .volver:hover {
            background-color: #333;
        }

        .agregar:hover {
            background-color: #0056b3;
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
        <h2>Centros de Apoyo</h2>
        <div class="table-container">
            <div class="table-header">
                <div class="table-cell">ID</div>
                <div class="table-cell">NOMBRE</div>
                <div class="table-cell">DIRECCION</div>
                <div class="table-cell">TELEFONO</div>
                <div class="table-cell">ESTATUS</div>
                <div class="table-cell">EDITAR</div>
                <div class="table-cell">ELIMINAR</div>
                <div class="table-cell">REPORTE</div>
            </div>
            <?php
            while($row = $res->fetch_array()) {
                $id_centro      = $row["id_centro"];
                $nombre         = $row["nombre"];
                $direccion      = $row["direccion"];
                $telefono       = $row["telefono"];
                $estatus        = $row["estatus"];
            ?>
            <div class="table-row">
                <div class="table-cell"><?php echo "$id_centro"; ?></div>
                <div class="table-cell"><?php echo "$nombre"; ?></div>
                <div class="table-cell"><?php echo "$direccion"; ?></div>
                <div class="table-cell"><?php echo "$telefono"; ?></div>
                <div class="table-cell"><?php echo "$estatus"; ?></div>
                <div class="table-cell">
                    <a href="centroApoyo_editar.php?id=<?php echo $id_centro; ?>" class="editar">Editar</a>
                </div>
                <div class="table-cell">
                    <a href="centroApoyo_elimina.php?id=<?php echo $id_centro; ?>" class="eliminar">Eliminar</a>
                </div>
                <div class="table-cell">
                    <a href="centroApoyo_reporte.php?id=<?php echo $id_centro; ?>" class="reporte">Reporte</a>
                </div>
            </div>
            <?php } ?>
        </div>
        <a href="centroApoyo_alta.php" class="agregar">Agregar</a>
        <a href="home.php" class="volver">← Volver</a>
    </main>
</body>
</html>