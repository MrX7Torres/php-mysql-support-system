<?php
require "conecta.php";
$con = conecta();

$sql = "SELECT da.id_apoyo, ad.nombre AS adulto_nombre, ca.nombre AS centro_nombre, c.nombre AS coordinador_nombre, da.coste 
        FROM detalle_apoyo da
        INNER JOIN adulto_3ra ad ON da.id_adulto = ad.id_adulto
        INNER JOIN coordinador c ON da.id_coordinador = c.id_coordinador
        INNER JOIN centro_apoyo ca ON da.id_centro = ca.id_centro";
$res = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Apoyos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0e8ff;
            color: #333;
            margin: 0;
            padding: 0;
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

        hr {
            border: none;
            border-top: 2px solid #333;
            margin: 10px auto;
            width: 80%;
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

        .editar, .eliminar {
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

        .editar:hover {
            background-color: #45a049;
        }

        .eliminar:hover {
            background-color: #d11f1f;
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

        .agregar:hover {
            background-color: #0056b3;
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
    <header>
        <div class="logo">
            <h1>FONDO VITAL</h1>
        </div>
        <div class="menu">
            <div onclick="window.location.href='home.php'">INICIO</div>
            <div onclick="window.location.href='acerca.php'">ACERCA DE</div>
            <div onclick="window.location.href='soporte.php'">SOPORTE</div>
        </div>
    </header>
    <hr>
    <main>
        <h2>Lista de Apoyos</h2>
        <div class="table-container">
            <div class="table-header">
                <div class="table-cell">ID</div>
                <div class="table-cell">Adulto Mayor</div>
                <div class="table-cell">Centro de Apoyo</div>
                <div class="table-cell">Coordinador</div>
                <div class="table-cell">Coste</div>
                <div class="table-cell">Editar</div>
                <div class="table-cell">Eliminar</div>
            </div>
            <?php
            while($row = $res->fetch_array()) {
                $id_apoyo            = $row["id_apoyo"];
                $adulto_nombre       = $row["adulto_nombre"];
                $centro_nombre       = $row["centro_nombre"];
                $coordinador_nombre  = $row["coordinador_nombre"];
                $coste               = $row["coste"];
            ?>
            <div class="table-row">
                <div class="table-cell"><?php echo $id_apoyo; ?></div>
                <div class="table-cell"><?php echo $adulto_nombre; ?></div>
                <div class="table-cell"><?php echo $centro_nombre; ?></div>
                <div class="table-cell"><?php echo $coordinador_nombre; ?></div>
                <div class="table-cell"><?php echo $coste; ?></div>
                <div class="table-cell">
                    <a href="apoyo_editar.php?id=<?php echo $id_apoyo; ?>" class="editar">Editar</a>
                </div>
                <div class="table-cell">
                    <a href="apoyo_elimina.php?id=<?php echo $id_apoyo; ?>" class="eliminar">Eliminar</a>
                </div>
            </div>
            <?php } ?>
        </div>
        <a href="apoyo_alta.php" class="agregar">Agregar</a>
        <a href="home.php" class="volver">← Volver</a>
    </main>
</body>
</html>
