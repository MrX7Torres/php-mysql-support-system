<?php
require "conecta.php";
$con = conecta();

$id_tutor = $_GET['id'];
$sql = "SELECT * FROM tutor WHERE id_tutor = $id_tutor";
$res = $con->query($sql);
$row = $res->fetch_assoc();

$sqlSolicitantes = "SELECT id_adulto, nombre FROM adulto_3ra";
$resSolicitantes = $con->query($sqlSolicitantes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edición de Tutor</title>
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

        input[type="text"], select {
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

        .btn-editar, .btn-volver {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-top: 20px;
        }

        .btn-editar:hover, .btn-volver:hover {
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

        #mensaje {
            width: 200px;
            height: 25px;
            background: #EFEFEF;
            border-radius: 5px;
            color: #F00;
            font-size: 16px;
            line-height: 25px;
            text-align: center;
            margin-top: 20px;
            padding: 5px;
            display: none;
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
            <h2 class="title">Edición de Tutor</h2>
            <form action="tutor_actualiza.php" method="post">
                <input type="hidden" name="id_tutor" value="<?php echo $row['id_tutor']; ?>">

                <div class="form-group">
                    <label for="nombre">Nombre del Tutor:</label>
                    <input type="text" name="nombre" value="<?php echo $row['nombre']; ?>" required><br>
                </div>

                <div class="form-group">
                    <label for="curp">CURP:</label>
                    <input type="text" name="curp" value="<?php echo $row['curp']; ?>"><br>
                </div>

                <div class="form-group">
                    <label for="edad">Edad:</label>
                    <input type="text" name="edad" value="<?php echo $row['edad']; ?>"><br>
                </div>

                <div class="form-group">
                    <label for="id_adulto">Solicitante Asociado:</label>
                    <select name="id_adulto" required>
                        <?php while ($rowSolicitante = $resSolicitantes->fetch_assoc()) { ?>
                            <option value="<?php echo $rowSolicitante['id_adulto']; ?>" 
                                <?php echo $row['id_adulto'] == $rowSolicitante['id_adulto'] ? 'selected' : ''; ?>>
                                <?php echo $rowSolicitante['nombre']; ?>
                            </option>
                        <?php } ?>
                    </select><br>
                </div>

                <button type="submit" class="btn-editar">Actualizar</button>
            </form>
        </div>
        <a href="tutor_lista.php" class="btn-volver">← Volver</a>
    </main>
</body>
</html>
