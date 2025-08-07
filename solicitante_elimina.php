<?php
require "conecta.php";
$con = conecta();

$id = $_REQUEST['id'];

$sql = "DELETE FROM adulto_3ra 
        WHERE id_adulto = $id";
$res = $con->query($sql);

header("Location: solicitante_lista.php");
?>