<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Operaciones con Conjuntos</title>
</head>

<body>

<h2>Operaciones con Conjuntos</h2>

<form method="POST">
    <label>Conjunto A:</label><br>
    <input type="text" name="A" placeholder="Ej: 1,2,3,4" required><br><br>

    <label>Conjunto B:</label><br>
    <input type="text" name="B" placeholder="Ej: 3,4,5,6" required><br><br>

    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Convertir texto a arreglos
    $A = explode(",", $_POST["A"]);
    $B = explode(",", $_POST["B"]);

    // Quitar espacios
    $A = array_map('trim', $A);
    $B = array_map('trim', $B);

    // Unión
    $union = array_unique(array_merge($A, $B));

    // Intersección
    $interseccion = array_intersect($A, $B);

    // Diferencias
    $diferenciaAB = array_diff($A, $B);
    $diferenciaBA = array_diff($B, $A);

    echo "<h3>Resultado:</h3>";

    echo "<strong>Unión:</strong> " . implode(", ", $union) . "<br><br>";
    echo "<strong>Intersección:</strong> " . implode(", ", $interseccion) . "<br><br>";
    echo "<strong>A - B:</strong> " . implode(", ", $diferenciaAB) . "<br><br>";
    echo "<strong>B - A:</strong> " . implode(", ", $diferenciaBA);
}
?>

</body>
</html>
