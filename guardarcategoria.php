<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Inserción de Categorias</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeHolder="Ingrese Nombre">
            <select name="cbxIdFam">
                <option value="0">Seleccione Familia</option>
                <?php
                    require_once 'conexion.php';
                    $sql='select * from familia';
                    $ps= $cn->prepare($sql);
                    $ps->execute();
                    $filas= $ps->fetchAll();
                    foreach($filas as $f){
                ?>
                <option value="<?=$f[0]?>"><?=$f[1]?></option>
                <!--          id a guardar   texto a mostrar-->
                <?php
                    }
                ?>
            </select>
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    if($_POST){
        $nom=$_POST['txtNom'];
        $idfam=$_POST['cbxIdFam'];
        $sql='insert into categoria (nombre, idfamilia) values (:nom, :idfam)';
        $ps=$cn->prepare($sql);
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':idfam', $idfam);
        $ps->execute();
        header('Location: cargarcategorias.php');
    }
?>