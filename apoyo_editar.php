<?php
require "conecta.php";
$con = conecta();

$id_apoyo = $_GET['id'];
$sql = "SELECT * FROM detalle_apoyo WHERE id_apoyo = $id_apoyo";
$res = $con->query($sql);
$row = $res->fetch_assoc();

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
    <title>Editar Apoyo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0e8ff;
            margin: 0;
            padding: 0;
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

        .container {
            width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="text"], input[type="number"], select {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            font-size: 16px;
            border-radius: 4px;
            border: 1px solid #bbb;
            background-color: #f9f9f9;
            margin: 5px 0;
        }

        .btn, input[type="submit"] {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 5px 0;
            text-decoration: none;
        }

        .btn:hover, input[type="submit"]:hover {
            background-color: #45a049;
        }

        .btn-volver {
            background-color: #000;
            color: #fff;
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-volver:hover {
            background-color: #333;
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
        <div class="container">
            <h2 class="title">Editar Apoyo</h2>
            <form action="apoyo_actualiza.php" method="post">
                <input type="hidden" name="id_apoyo" value="<?php echo $row['id_apoyo']; ?>">

                <div class="form-group">
                    <label>Adulto Mayor:</label>
                    <select name="id_adulto" required>
                        <?php while ($rowAdulto = $resAdultos->fetch_assoc()) { ?>
                            <option value="<?php echo $rowAdulto['id_adulto']; ?>"
                                <?php echo $row['id_adulto'] == $rowAdulto['id_adulto'] ? 'selected' : ''; ?>>
                                <?php echo $rowAdulto['nombre']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Centro de Apoyo:</label>
                    <select name="id_centro" required>
                        <?php while ($rowCentro = $resCentros->fetch_assoc()) { ?>
                            <option value="<?php echo $rowCentro['id_centro']; ?>"
                                <?php echo $row['id_centro'] == $rowCentro['id_centro'] ? 'selected' : ''; ?>>
                                <?php echo $rowCentro['nombre']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Coordinador:</label>
                    <select name="id_coordinador" required>
                        <?php while ($rowCoordinador = $resCoordinadores->fetch_assoc()) { ?>
                            <option value="<?php echo $rowCoordinador['id_coordinador']; ?>"
                                <?php echo $row['id_coordinador'] == $rowCoordinador['id_coordinador'] ? 'selected' : ''; ?>>
                                <?php echo $rowCoordinador['nombre']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Coste:</label>
                    <input type="number" name="coste" value="<?php echo $row['coste']; ?>" required>
                </div>

                <button type="submit" class="btn">Actualizar</button>
            </form>
        </div>
        <a href="apoyo_lista.php" class="btn-volver">← Volver</a>
    </main>
</body>
</html>
