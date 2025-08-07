<?php
require "conecta.php";
$con = conecta();

$id_tutor = $_GET['id'];
$sql = "DELETE FROM tutor WHERE id_tutor = $id_tutor";
$con->query($sql);

header("Location: tutor_lista.php");
?>
