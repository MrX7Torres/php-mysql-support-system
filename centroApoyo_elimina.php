<?php
require "conecta.php";
$con = conecta();

$id = $_REQUEST['id'];

$sql = "DELETE FROM centro_apoyo 
        WHERE id_centro = $id";
$res = $con->query($sql);

header("Location: centroApoyo_lista.php");
?>