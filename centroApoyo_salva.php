<?php
// centro_salva.php
require "conecta.php";
$con = conecta();

// Recibe las variables
$nombre = $_REQUEST['nombre'];
$direccion = $_REQUEST['direccion'];
$telefono = $_REQUEST['telefono'];

$resp = 0;

$insertaCentro = "INSERT INTO centro_apoyo 
    (nombre, direccion, telefono, estatus) 
    VALUES ('$nombre', '$direccion', '$telefono', 'Activo')";

if ($con->query($insertaCentro) === TRUE) {
    header("Location: centroApoyo_lista.php");
} else {
    echo "Error: " . $con->error;
}

echo $resp;
?>