<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Categorías por Familia</h1>
        <hr>
        <?php
            require_once 'conexion.php';
            $idfam=$_GET['idfam'];
            $sql='select * from categoria where idfamilia=:idfam';
            $ps= $cn->prepare($sql);
            $ps->bindParam(':idfam', $idfam);
            $ps->execute();
            $filas= $ps->fetchAll();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>IdFamilia</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($filas as $f){
                ?> 
                <tr>
                    <td><?=$f[0]?></td>
                    <td><?=$f[1]?></td>
                    <td><?=$f[2]?></td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>