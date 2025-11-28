<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Especialidades</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <h1>Generar Reporte de Especialidades por Escuela</h1>
    <hr>

    <select name="cbxEscuela" id="cbxEscuela" onchange="cargarEspecialidades();">
        <option value="0">Seleccione Escuela</option>

        <?php
            require_once 'conexion.php';
            $sql = "SELECT * FROM escuela";
            $ps = $cn->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();

            foreach($filas as $f){
        ?>
            <option value="<?= $f['idescuela'] ?>"><?= $f['nombre'] ?></option>
        <?php } ?>
    </select>

    <hr>
    <div id="resultado"></div>

</body>
</html>

<script>
function cargarEspecialidades(){
    let idescuela = $("#cbxEscuela").val();

    if(idescuela == "0"){
        $("#resultado").html("");
        return;
    }

    $.ajax({
        url: "reporteespecialidad.php",
        type: "GET",
        data: { idescuela: idescuela },
        success: function(res){
            $("#resultado").html(res);
        }
    });
}
</script>

