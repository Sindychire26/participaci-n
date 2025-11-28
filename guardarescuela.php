<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Inserción de Escuela</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeHolder="Ingrese Nombre">
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once 'conexion.php';
    if($_POST){
        $nom=$_POST['txtNom'];
        $sql='insert into escuela (nombre) values (:nom)';
        $ps=$cn->prepare($sql);
        $ps->bindParam(':nom', $nom);
        $ps->execute();
        header('Location: cargarescuela.php');
    }
?>