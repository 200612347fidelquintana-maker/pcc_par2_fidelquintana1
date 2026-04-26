<?php
$frase = $_POST['frase'];
$num = $_POST['num'];

if (strlen($frase) > 5) {
    $estado = "Frase larga";
} else {
    $estado = "Frase corta";
}

$repetida = "";
for ($i = 1; $i <= $num; $i++) {
    $repetida = $repetida . $i . ". " . $frase . "<br>";
}

$mayusculas = strtoupper($frase);
$vocales = substr_count($frase, 'a') + substr_count($frase, 'e') + substr_count($frase, 'i') + substr_count($frase, 'o') + substr_count($frase, 'u');
$vocales = $vocales + substr_count($frase, 'A') + substr_count($frase, 'E') + substr_count($frase, 'I') + substr_count($frase, 'O') + substr_count($frase, 'U');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resultado</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h1>Resultados</h1>
        <p>Frase: <?php echo $frase; ?></p>
        <p>Condición: <?php echo $estado; ?></p>
        <p>Ciclo for:<br><?php echo $repetida; ?></p>
        <p>Mayúsculas: <?php echo $mayusculas; ?></p>
        <p>Vocales: <?php echo $vocales; ?></p>
        <a href="index1.html">Volver</a>
    </div>
</body>
</html>