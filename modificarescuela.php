<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        require_once 'conexion.php';
        $idescuela=$_GET['idescuela'];
        $sql='select * from escuela where idescuela=:idescuela';
        $ps=$cn->prepare($sql);
        $ps->bindParam(':idescuela', $idescuela);
        $ps->execute();
        $fila=$ps->fetch();
    ?>
    <div>
        <h1>Modificación de escuela</h1>
        <hr>
        <form action="" method="post">
            <input type="hidden" name="txtId" value="<?=$fila[0]?>">
            <input type="text" name="txtNom" value="<?=$fila[1]?>">
            <br>
            <input type="submit" value="Modificar">
        </form>
    </div>
</body>
</html>

<?php
    if($_POST){
        $id=$_POST['txtId'];
        $nom=$_POST['txtNom'];
        $sql='update escuela set nombre=:nom where idescuela=:id';
        $ps=$cn->prepare($sql);
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':id', $id);
        $ps->execute();
        header('Location: cargarescuela.php');
    }
?>