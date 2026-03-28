<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Matemática</title>
</head>
<body>

<h2>Calculadora Matemática</h2>

<form method="POST">
    <label>Ingrese un número:</label><br>
    <input type="number" name="numero" required><br><br>

    <label>Seleccione la operación:</label><br>
    <select name="operacion">
        <option value="fibonacci">Fibonacci</option>
        <option value="factorial">Factorial</option>
    </select><br><br>

    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST["numero"];
    $op = $_POST["operacion"];

    echo "<h3>Resultado:</h3>";

    if ($op == "fibonacci") {
        $a = 0;
        $b = 1;

        echo "Serie Fibonacci:<br>";

        for ($i = 0; $i < $num; $i++) {
            echo $a . " ";
            $temp = $a + $b;
            $a = $b;
            $b = $temp;
        }

    } elseif ($op == "factorial") {
        $factorial = 1;

        for ($i = 1; $i <= $num; $i++) {
            $factorial *= $i;
        }

        echo "Factorial de $num: " . $factorial;
    }
}
?>

</body>
</html>