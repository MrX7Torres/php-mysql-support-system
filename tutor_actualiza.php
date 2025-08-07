<?php
require "conecta.php";
$con = conecta();

$id_tutor = $_POST['id_tutor'];
$nombre = $_POST['nombre'];
$curp = $_POST['curp'];
$edad = $_POST['edad'];
$id_adulto = $_POST['id_adulto'];

$sql = "UPDATE tutor SET 
        nombre = '$nombre', 
        curp = '$curp', 
        edad = '$edad', 
        id_adulto = $id_adulto 
        WHERE id_tutor = $id_tutor";
$con->query($sql);

header("Location: tutor_lista.php");
?>
