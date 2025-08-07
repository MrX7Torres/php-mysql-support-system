<html>
<head>
    <title>Menu principal</title>
    <script src="jquery-3.3.1.min.js"></script>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            margin: 1% 4%;
            padding: 0;
            background-color: #c0d5ff;
        }

        nav{ 
            display: flex;
            justify-content: space-between;
        }

        nav .title{
            display: flex;
        }

        .title img{
            max-height: 50px;
        }

        nav h2{
            margin-top: 15px;
            padding: 0 15px;
        }

        nav a{
            text-decoration: none;
            color: rgb(58, 58, 58);
            padding: 0 15px;
        }

        nav a:hover{
            color: black;
            font-weight: bold;
        }

        .links img{
            max-height: 45px;
            margin-left: 30px;
        }

        hr{
            border: 1px solid rgb(58, 58, 58);
        }

        .bienvenido{
            align-items: center;
            text-align: center;
        }

        .bienvenido p{
            font-size: 18px;
        }

        .bienvenido hr{
            margin: 0 30px;
        }

        .tarjetas-container{
            display: flex;
            justify-content: center;
        }

        .tarjeta{
            height: 300px;
            width: 300px;
            margin: 25px;
            padding: 25px;
            border-radius: 20px;

            text-align: center;

            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .morado{
            background-color: #eaccff;
        }

        .azul{
            background-color: #bdffe5;
        }

        .verde{
            background-color: #dcff9a;
        }

        .salmon{
            background-color: #ffacac;
        }

        .rosa{
            background-color: #ffa1e7;
        }
        .tarjetas-container2{
            display: flex;
            justify-content: center;
        }

        .tarjeta img{
            min-width: 200px;
            min-height: 200px;
            max-width: 200px;
            max-height: 200px;
        }

        .tarjeta button{
            background-color: #fbffd2;
            font-weight: bold;
            margin: 10px;
            padding: 10px 35px;
            border-radius: 12px;
        }

        .btn-container {
            text-align: center;
            margin-top: 10px;
        }

        .btn {
            display: inline-block;
            padding: 10px 35px;
            font-size: 12px;
            font-weight: bold;
            background-color: #fbffd2;
            color: black;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #f9ffb8;
        }
    </style>
</head>
<body>
<?php include ('menu.php'); ?>
    <div class="container">
        <?php
            require "conecta.php";
            $con = conecta();
            
            //$sql = "SELECT * FROM apoyos";
            //$res = $con->query($sql);
            //$adulto = "SELECT * FROM promociones WHERE status = 1 AND eliminado = 0";
            //$promos = $con->query($promocion);
        ?>

    
        <div class="bienvenido">
            <h1>BIENVENIDO</h1>
            <p>Fondo Vital: Apoyos seguros y rapidos para el bienestar de nuestros mayores.</p>
            <hr>
        </div>


        <div class="tarjetas-container">
        <div class="tarjeta morado">
            <img src="./img/centroimg.png" alt="vector">
            <h5>CENTROS DE APOYO</h6>
            <div class="btn-container">
                <a class="btn" href="centroApoyo_lista.php">CONSULTAR</a>
            </div>
        </div>

        <div class="tarjeta azul">
            <img src="./img/apoyoimg.png" alt="vector">
            <h5>APOYOS</h6>
            <div class="btn-container">
                <a class="btn" href="apoyo_lista.php">CONSULTAR</a>
            </div>
        </div>

        <div class="tarjeta verde">
            <img src="./img/solicitantesimg.png" alt="vector">
            <h5>SOLICITANTES</h6>
            <div class="btn-container">
                <a class="btn" href="solicitante_lista.php">CONSULTAR</a>
            </div>
        </div>
    </div>

    <div class="tarjetas-container2">
        <div class="tarjeta salmon">
            <img src="./img/tutorimg.png" alt="vector">
            <h5>TUTORES</h6>
            <div class="btn-container">
                <a class="btn" href="tutor_lista.php">CONSULTAR</a>
            </div>
        </div>

        <div class="tarjeta rosa">
            <img src="./img/coordinadorimg.png" alt="vector">
            <h5>COORDINADORES</h6>
            <div class="btn-container">
                <a class="btn" href="coordinador_lista.php">CONSULTAR</a>
            </div>
        </div>
    </div>

    </div>
    <?php include ('piePagina.php'); ?>
</body>
</html>