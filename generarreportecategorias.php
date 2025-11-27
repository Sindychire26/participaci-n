<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Generar reporte de categorías</h1>
    <hr>
    <select name="cbxIdFam" id="cbxIdFam" onchange="generarreporte();">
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
</body>
</html>

<script>
    function generarreporte(){
        idfam=document.getElementById('cbxIdFam').value;
        window.location.href='reportecategorias.php?idfam='+idfam;
    }
</script>