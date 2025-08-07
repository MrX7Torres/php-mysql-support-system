<?php
require "conecta.php";
$con = conecta();

$id_apoyo = $_POST['id_apoyo'];
$id_adulto = $_POST['id_adulto'];
$id_centro = $_POST['id_centro'];
$id_coordinador = $_POST['id_coordinador'];
$coste = $_POST['coste'];

$sql = "UPDATE detalle_apoyo SET 
            id_adulto = $id_adulto, 
            id_centro = $id_centro, 
            id_coordinador = $id_coordinador, 
            coste = $coste 
        WHERE id_apoyo = $id_apoyo";

if ($con->query($sql) === TRUE) {
    header("Location: apoyo_lista.php");
} else {
    echo "Error: " . $con->error;
}
?>
