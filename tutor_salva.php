<?php
// tutor_salva.php
require "conecta.php";
$con = conecta();

// Recibe las variables
$nombre = $_REQUEST['nombre'];
$curp = $_REQUEST['curp'];
$edad = $_REQUEST['edad'];
$id_adulto = $_REQUEST['id_adulto'];

$resp = 0;

$insertaTutor = "INSERT INTO tutor 
    (nombre, curp, edad, id_adulto) 
    VALUES ('$nombre', '$curp', '$edad', '$id_adulto')";
    $con->query($insertaTutor); 

echo $resp;
?>
