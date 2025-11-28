<?php
    require_once 'conexion.php';
    $idescuela=$_GET['idescuela'];
    $sql='delete from escuela where idescuela=:idescuela';
    $ps=$cn->prepare($sql);
    $ps->bindParam(':idescuela', $idescuela);
    $ps->execute();
    header('Location: cargarescuela.php');
?>