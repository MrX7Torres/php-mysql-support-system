<?php 
require "conecta.php";
$con = conecta();

// Obtener el ID del centro de apoyo
$id_centro = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consulta para obtener el nombre del centro de apoyo
$sql_centro = "SELECT nombre FROM centro_apoyo WHERE id_centro = $id_centro";
$res_centro = $con->query($sql_centro);
$nombre_centro = ($res_centro && $res_centro->num_rows > 0) ? $res_centro->fetch_assoc()['nombre'] : "Centro Desconocido";

// Consulta para obtener la lista de personas asociadas al centro con el apoyo individual
$sql_personas = "
    SELECT da.id_adulto, ad.nombre, da.coste 
    FROM detalle_apoyo da 
    INNER JOIN adulto_3ra ad ON da.id_adulto = ad.id_adulto
    WHERE da.id_centro = $id_centro
";
$res_personas = $con->query($sql_personas);

// Consulta para calcular el total del apoyo en el centro
$sql_total = "SELECT SUM(coste) AS total_apoyo FROM detalle_apoyo WHERE id_centro = $id_centro";
$res_total = $con->query($sql_total);
$total_apoyo = ($res_total && $res_total->num_rows > 0) ? $res_total->fetch_assoc()['total_apoyo'] : 0.0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte - <?php echo htmlspecialchars($nombre_centro); ?></title>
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

        .volver {
            background-color: #000;
            color: #fff;
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .volver:hover {
            background-color: #333;
        }

        .total-container {
            margin: 20px auto;
            padding: 10px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            font-size: 1.2em;
            font-weight: bold;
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
        <h2>Reporte - <?php echo htmlspecialchars($nombre_centro); ?></h2>
        <div class="table-container">
            <div class="table-header">
                <div class="table-cell">ID SOLICITANTE</div>
                <div class="table-cell">SOLICITANTE</div>
                <div class="table-cell">CANTIDAD DE APOYO ($)</div>
            </div>
            <?php if ($res_personas && $res_personas->num_rows > 0): ?>
                <?php while($row = $res_personas->fetch_assoc()): ?>
                <div class="table-row">
                    <div class="table-cell"><?php echo htmlspecialchars($row["id_adulto"]); ?></div>
                    <div class="table-cell"><?php echo htmlspecialchars($row["nombre"]); ?></div>
                    <div class="table-cell">$<?php echo number_format($row["coste"], 2); ?></div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="table-row">
                    <div class="table-cell" colspan="3">No se encontraron registros.</div>
                </div>
            <?php endif; ?>
        </div>
        <div class="total-container">
            Total Apoyo: $<?php echo number_format((float)$total_apoyo, 2); ?>
        </div>
        <button class="volver" onclick="window.location.href='centroApoyo_lista.php'">← VOLVER</button>
    </main>
</body>
</html>
