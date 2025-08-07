<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edición de Coordinador</title>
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

        input[type="text"] {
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
    <script src="jquery-3.3.1.min.js"></script>
    <script>
        function editarCoordinador(id_coordinador) {
            var nombre = $('#nombre').val();
            var clave = $('#clave').val();
            
            var formData = new FormData();
            formData.append('id_coordinador', id_coordinador);
            formData.append('nombre', nombre);
            formData.append('clave', clave);

            $('#mensaje').show();
            if (nombre != '' && clave != '') {
                $.ajax({
                    url: 'coordinador_actualiza.php',
                    type: 'post',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(resp) {
                        console.log(resp); 
                        if (resp == 0) {
                            window.location.href = 'coordinador_lista.php';
                        }
                    },
                    error: function() {
                        alert('Error en la conexión...');
                    }
                });  
            } else {
                $('#mensaje').html('Faltan campos por llenar');
            } 
            setTimeout("$('#mensaje').html(''); $('#mensaje').hide();", 5000);
        }
    </script>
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
            <h2 class="title">Edición de Coordinador</h2>
            <?php
                require "conecta.php";
                $con = conecta();
                $id_coordinador = $_REQUEST['id'];
                    
                $sql = "SELECT * FROM coordinador WHERE id_coordinador = $id_coordinador";
                $res = $con->query($sql);

                while($row = $res->fetch_array()) {
                    $nombre = $row["nombre"];
                    $clave = $row["clave"];
            ?>
            <form enctype="multipart/form-data" name="editaCoordinador" method="post">
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input value="<?php echo $nombre; ?>" type="text" id="nombre" name="nombre" placeholder="Escribe el nombre">
                </div>
                <div class="form-group">
                    <label for="clave">Clave:</label>
                    <input value="<?php echo $clave; ?>" type="text" id="clave" name="clave" placeholder="Escribe la clave">
                </div>
                <div class="form-group">
                    <a href="javascript:void(0);" onclick="editarCoordinador(<?php echo $id_coordinador ?>);" class="btn-editar">Actualizar</a>
                </div>
                <div id="mensaje"></div>
            </form>
        </div>
        <a href="coordinador_lista.php" class="btn-volver">← Volver</a>
        <?php } ?>
    </main>
</body>
</html>
