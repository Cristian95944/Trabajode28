<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas Básicas</title>
</head>

<body>

<h2>Calcular Promedio, Media y Moda</h2>

<form method="POST">
    <label>Ingrese números separados por coma:</label><br>
    <input type="text" name="numeros" placeholder="Ej: 1,2,2,3,4,5" required><br><br>

    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numeros = explode(",", $_POST["numeros"]);
    $numeros = array_map('trim', $numeros);


    $numeros = array_map('floatval', $numeros);

  
    $suma = array_sum($numeros);
    $cantidad = count($numeros);
    $promedio = $suma / $cantidad;


    sort($numeros);
    if ($cantidad % 2 == 0) {
        $medio1 = $numeros[$cantidad / 2 - 1];
        $medio2 = $numeros[$cantidad / 2];
        $mediana = ($medio1 + $medio2) / 2;
    } else {
        $mediana = $numeros[floor($cantidad / 2)];
    }

   
    $frecuencia = array_count_values($numeros);
    $maxFrecuencia = max($frecuencia);

    $moda = [];
    foreach ($frecuencia as $num => $freq) {
        if ($freq == $maxFrecuencia) {
            $moda[] = $num;
        }
    }

    echo "<h3>Resultados:</h3>";

    echo "Promedio: " . $promedio . "<br><br>";
    echo "Mediana: " . $mediana . "<br><br>";
    echo "Moda: " . implode(", ", $moda);
}
?>

</body>
</html>