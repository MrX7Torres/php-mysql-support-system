<?php
require "conecta.php";
$con = conecta();

$id_adulto      = $_REQUEST['id_adulto'];
$nombre         = $_REQUEST['nombre'];
$curp           = $_REQUEST['curp'];
$edad           = $_REQUEST['edad'];
$domicilio      = $_REQUEST['domicilio'];

$resp = 0;

$sql = "SELECT * FROM adulto_3ra";
$res = $con->query($sql);

$actualizaSolicitante = "UPDATE adulto_3ra SET
    nombre = '$nombre', curp = '$curp', edad = '$edad', domicilio = '$domicilio' WHERE id_adulto = $id_adulto";
$con->query($actualizaSolicitante);

echo $resp;
?>