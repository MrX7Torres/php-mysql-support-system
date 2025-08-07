<?php
require "conecta.php";
$con = conecta();

$id_adulto = $_POST['id_adulto'];
$id_centro = $_POST['id_centro'];
$id_coordinador = $_POST['id_coordinador'];
$coste = $_POST['coste'];

$sql = "INSERT INTO detalle_apoyo (id_adulto, id_centro, id_coordinador, coste) 
        VALUES ($id_adulto, $id_centro, $id_coordinador, $coste)";

if ($con->query($sql) === TRUE) {
    header("Location: apoyo_lista.php");
} else {
    echo "Error: " . $con->error;
}
?>
