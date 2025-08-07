<?php
require "conecta.php";
$con = conecta();

$id_apoyo = $_GET['id'];
$sql = "DELETE FROM detalle_apoyo WHERE id_apoyo = $id_apoyo";

if ($con->query($sql) === TRUE) {
    header("Location: apoyo_lista.php");
} else {
    echo "Error: " . $con->error;
}
?>
