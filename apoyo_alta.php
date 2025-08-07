<?php
require "conecta.php";
$con = conecta();

$sqlAdultos = "SELECT id_adulto, nombre FROM adulto_3ra";
$resAdultos = $con->query($sqlAdultos);

$sqlCentros = "SELECT id_centro, nombre FROM centro_apoyo";
$resCentros = $con->query($sqlCentros);

$sqlCoordinadores = "SELECT id_coordinador, nombre FROM coordinador";
$resCoordinadores = $con->query($sqlCoordinadores);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Apoyo</title>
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
            text-align: center;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        #mensaje {
            margin-top: 20px;
            font-size: 14px;
            color: #f00;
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
            <h2>Alta de Apoyo</h2>
            <form action="apoyo_salva.php" method="post">
            <div class="form-group">
                <label>Adulto Mayor:</label>
                <select name="id_adulto" required>
                    <option value="" disabled selected>Seleccionar Adulto Mayor</option>
                    <?php while ($rowAdulto = $resAdultos->fetch_assoc()) { ?>
                        <option value="<?php echo $rowAdulto['id_adulto']; ?>">
                            <?php echo $rowAdulto['nombre']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Centro de Apoyo:</label>
                <select name="id_centro" required>
                    <option value="" disabled selected>Seleccionar Centro de Apoyo</option>
                    <?php while ($rowCentro = $resCentros->fetch_assoc()) { ?>
                        <option value="<?php echo $rowCentro['id_centro']; ?>">
                            <?php echo $rowCentro['nombre']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Coordinador:</label>
                <select name="id_coordinador" required>
                    <option value="" disabled selected>Seleccionar Coordinador</option>
                    <?php while ($rowCoordinador = $resCoordinadores->fetch_assoc()) { ?>
                        <option value="<?php echo $rowCoordinador['id_coordinador']; ?>">
                            <?php echo $rowCoordinador['nombre']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Coste:</label>
                <input type="number" name="coste" required>
            </div>
            <button type="submit">Guardar</button>
            </form>
        </div>
        <a href="apoyo_lista.php" class="volver">← Volver</a>
    </main>
</body>
</html>
