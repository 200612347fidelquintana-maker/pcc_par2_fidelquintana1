<?php
require_once 'clases.php';

$e = new Estudiante($_POST['nombre'], $_POST['edad'], $_POST['ciudad'], $_POST['carrera'], $_POST['semestre']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Datos Estudiante</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h1>Datos del Estudiante</h1>
        <p><?php echo $e->verEstudiante(); ?></p>
        <p>Semestres restantes: <?php echo $e->semestresRestantes(); ?></p>
        <a href="index2.html">Nuevo registro</a>
        <br><br>
        <a href="index1.html">Ir a Serie 1</a>
    </div>
</body>
</html>