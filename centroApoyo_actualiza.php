<?php
require "conecta.php";
$con = conecta();

$id_centro      = $_REQUEST['id_centro'];
$nombre         = $_REQUEST['nombre'];
$direccion      = $_REQUEST['direccion'];
$telefono       = $_REQUEST['telefono'];
$estatus        = $_REQUEST['estatus'];

$resp = 0;

$sql = "SELECT * FROM centro_apoyo";
$res = $con->query($sql);

$actualizaCentro = "UPDATE centro_apoyo SET
    nombre = '$nombre', direccion = '$direccion', telefono = '$telefono', estatus = '$estatus' WHERE id_centro = $id_centro";
$con->query($actualizaCentro);

echo $resp;
?>