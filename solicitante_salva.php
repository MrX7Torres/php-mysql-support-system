<?php
// solicitante_salva.php
require "conecta.php";
$con = conecta();

// Recibe las variables
$nombre = $_REQUEST['nombre'];
$direccion = $_REQUEST['direccion'];
$curp = $_REQUEST['telefono'];
$edad = $_REQUEST['edad'];

$resp = 0;

$insertaSolicitante = "INSERT INTO adulto_3ra 
    (nombre, curp, edad, domicilio) 
    VALUES ('$nombre', '$curp', '$edad', '$direccion')";

if ($con->query($insertaSolicitante) === TRUE) {
    header("Location: solicitante_lista.php");
} else {
    echo "Error: " . $con->error;
}

echo $resp;
?>