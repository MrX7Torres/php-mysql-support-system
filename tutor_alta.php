<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de Tutores</title>
    <style>
    /* General */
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

    /* Container */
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
    .center{
        margin-bottom: 15px;
        text-align: center;
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        color: #333;
    }

    input[type="text"], input[type="number"], select {
        width: 100%;
        padding: 10px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    /* Buttons */
    button[type="submit"], .btn {
        display: inline-block;
        padding: 10px 20px;
        font-size: 16px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
    }

    button[type="submit"]:hover, .btn:hover {
        background-color: #0056b3;
    }

    .volver {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #000;
        color: #fff;
        border-radius: 4px;
        text-decoration: none;
        font-size: 16px;
    }

    .volver:hover {
        background-color: #333;
    }

    /* Message */
    #mensaje {
        margin-top: 20px;
        font-size: 14px;
        color: #f00;
    }
</style>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script>
        function altaTutor() {
            var nombre = $('#nombre').val();
            var curp = $('#curp').val();
            var edad = $('#edad').val();
            var id_adulto = $('#id_adulto').val();

            var formData = new FormData();
            formData.append('nombre', nombre);
            formData.append('curp', curp);
            formData.append('edad', edad);
            formData.append('id_adulto', id_adulto);

            $('#mensaje').show();
            if (nombre && curp && edad && id_adulto) {
                $.ajax({
                    url: 'tutor_salva.php',
                    type: 'post',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(resp) {
                        if (resp == 0) {
                            window.location.href = 'tutor_lista.php';
                        } else {
                            $('#mensaje').html('Error al registrar el tutor');
                        }
                    },
                    error: function() {
                        alert('Error en la conexión...');
                    }
                });
            } else {
                $('#mensaje').html('Faltan campos por llenar');
            }
            setTimeout(function() {
                $('#mensaje').html('');
                $('#mensaje').hide();
            }, 5000);
        }
    </script>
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
        <h2>Alta de Tutor</h2>
        <form enctype="multipart/form-data" name="altaTutores" method="post">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Escribe el nombre del tutor">
            </div>
            <div class="form-group">
                <label for="curp">CURP:</label>
                <input type="text" id="curp" name="curp" placeholder="Escribe la CURP">
            </div>
            <div class="form-group">
                <label for="edad">Edad:</label>
                <input type="number" id="edad" name="edad" placeholder="Escribe la edad">
            </div>
            <div class="form-group">
                <label for="id_adulto">Solicitante Asociado:</label>
                <select id="id_adulto" name="id_adulto">
                    <option value="">Selecciona un solicitante</option>
                    <?php
                    require "conecta.php";
                    $con = conecta();
                    $sql = "SELECT id_adulto, nombre FROM adulto_3ra";
                    $res = $con->query($sql);
                    while ($row = $res->fetch_array()) {
                        echo "<option value='" . $row['id_adulto'] . "'>" . $row['nombre'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group center">
                <a href="javascript:void(0);" onclick="altaTutor();" class="btn">Guardar</a>
            </div>
            <div id="mensaje" class="message"></div>
        </form>
    </div>
    <a href="tutor_lista.php" class="volver">← Volver</a>
</body>
</html>
