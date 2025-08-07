<?php
require "conecta.php";
$con = conecta();

$id = $_REQUEST['id'];

$sql = "DELETE FROM coordinador 
        WHERE id_coordinador = $id";
$res = $con->query($sql);

header("Location: coordinador_lista.php");
?>