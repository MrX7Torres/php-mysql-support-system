<html>
<head>
    <title>Detalle de Coordinador</title>
    <style>
        .container {
                border: 5px solid black;
                border-color: blue;
                width: 60%;
                height: 300px;
                margin: 0 auto;
                background-color: #79D551;
                display: table;
                padding: 2px;
            }
            .row {
                display: table-row;
                align-items: center;
                border-bottom: 1px solid black;
                padding: 10px;
                height: 120px;
            }
            .cell{
                text-align: center; 
                flex-grow: 1; 
                display: table-cell;
                border: 3px solid black;
                border-color: white;
                width: 20%;
                font-size: 20px;
            }
            .first-row {
                height: 10%; 
            }
    </style>
</head>
<body>
    <form action="coordinador_lista.php">
        <input type="submit" value="Regresar">
    </form>
    <div class="cell"> <?php $id = $_REQUEST['id'];
     echo "Detalles de coordinador con id: $id <br><br>"; 
    ?> </div>
    <div class="container" >
        <div class="row">
            <div class="cell">
                 <a>Nombre</a>
            </div>
            <div class="cell">
                <a>Clave</a>
             </div>
        </div>
        <?php
            require "conecta.php";
            $con = conecta();
            
            $sql = "SELECT * FROM coordinador WHERE id_coordinador = $id";
            $res = $con->query($sql);

            while($row = $res->fetch_array()) {
                $nombre     = $row["nombre"];
                $clave      = $row["clave"];
        ?>
        <div class="row">
            <div class="cell">
                <?php  echo "$nombre <br>";?>
            </div>
            <div class="cell">
                <?php  echo "$clave <br>";?>
            </div>
        </div>
        
     <?php
        }
    ?>

</body>
</html>
