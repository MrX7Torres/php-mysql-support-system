<?php
require "conecta.php";
$con = conecta();

$id             = $_REQUEST['id_coordinador'];
$nombre         = $_REQUEST['nombre'];
$clave          = $_REQUEST['clave'];

$resp = 0;

$passEnc   = md5($pass);
$sql = "SELECT * FROM coordinador";
$res = $con->query($sql);


$actualizaCoordinador = "UPDATE coordinador SET
    nombre = '$nombre', clave = '$clave' WHERE id = $id";
$con->query($actualizaCoordinador);

echo $resp;
?>