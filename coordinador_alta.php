<?php
// empleados_salva.php: PHP que maneja la inserción de datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require "conecta.php";
    $con = conecta();

    // Recibir variables del formulario
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $clave = isset($_POST['clave']) ? trim($_POST['clave']) : '';

    // Validar campos vacíos
    if (empty($nombre) || empty($clave)) {
        echo "1"; // Error: faltan campos
        exit();
    }

    try {
        // Consulta preparada para evitar inyección SQL
        $stmt = $con->prepare("INSERT INTO coordinador (nombre, clave) VALUES (?, ?)");
        $stmt->bind_param("ss", $nombre, $clave);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            echo "0"; // Éxito
        } else {
            echo "2"; // Error en la consulta
        }

        $stmt->close();
    } catch (Exception $e) {
        echo "3"; // Error general
    }

    $con->close();
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de Coordinadores</title>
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

        input[type="text"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn {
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

        .btn:hover {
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

    <div class="container">
        <h2>Alta de Coordinadores</h2>
        <form id="form-coordinador">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ingrese el nombre">
            </div>
            <div class="form-group">
                <label for="clave">Clave:</label>
                <input type="text" id="clave" name="clave" placeholder="Ingrese la clave">
            </div>
            <button type="button" class="btn" onclick="altaCoordinador()">Registrar</button>
            <div id="mensaje"></div>
        </form>
    </div>
    <button class="volver" onclick="window.location.href='coordinador_lista.php'">← VOLVER</button>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function altaCoordinador() {
            var nombre = $("#nombre").val().trim();
            var clave = $("#clave").val().trim();

            if (nombre === "" || clave === "") {
                $("#mensaje").text("Por favor, complete todos los campos.");
                return;
            }

            $.ajax({
                url: "",
                type: "POST",
                data: { nombre: nombre, clave: clave },
                success: function(resp) {
                    if (resp == "0") {
                        alert("Coordinador registrado correctamente.");
                        window.location.href = "coordinador_lista.php"; 
                    } else if (resp == "1") {
                        $("#mensaje").text("Faltan campos por llenar.");
                    } else if (resp == "2") {
                        $("#mensaje").text("Error al registrar el coordinador. Intente de nuevo.");
                    } else if (resp == "3") {
                        $("#mensaje").text("Ocurrió un error inesperado.");
                    }
                },
                error: function() {
                    $("#mensaje").text("Error en la conexión con el servidor.");
                }
            });
        }
    </script>
</body>
</html>
