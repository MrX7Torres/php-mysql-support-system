<?php
//empleados_salva.php
require "conecta.php";
$con = conecta();

//Recibe variables
$nombre    = $_REQUEST['nombre'];
$clave = $_REQUEST['clave'];

$resp = 0;

$insertaCoordinador = "INSERT INTO coordinador
    (nombre, clave) 
    VALUES ('$nombre', '$clave')";
    $con->query($insertaCoordinador);  

echo $resp;
?>