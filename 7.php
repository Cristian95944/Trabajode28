<?php
session_start();


if (!isset($_SESSION['historial'])) {
    $_SESSION['historial'] = [];
}


if (isset($_POST['borrar'])) {
    $_SESSION['historial'] = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora con Historial</title>
</head>

<body>

<h2>Calculadora</h2>

<form method="POST">
    <label>Número 1:</label><br>
    <input type="number" step="any" name="num1" required><br><br>

    <label>Número 2:</label><br>
    <input type="number" step="any" name="num2" required><br><br>

    <label>Operación:</label><br>
    <select name="operacion">
        <option value="suma">Suma</option>
        <option value="resta">Resta</option>
        <option value="multiplicacion">Multiplicación</option>
        <option value="division">División</option>
        <option value="porcentaje">Porcentaje</option>
    </select><br><br>

    <button type="submit" name="calcular">Calcular</button>
</form>

<form method="POST">
    <button type="submit" name="borrar">Borrar Historial</button>
</form>

<?php
if (isset($_POST['calcular'])) {

    $n1 = $_POST['num1'];
    $n2 = $_POST['num2'];
    $op = $_POST['operacion'];

    $resultado = 0;
    $texto = "";

    switch ($op) {
        case "suma":
            $resultado = $n1 + $n2;
            $texto = "$n1 + $n2 = $resultado";
            break;

        case "resta":
            $resultado = $n1 - $n2;
            $texto = "$n1 - $n2 = $resultado";
            break;

        case "multiplicacion":
            $resultado = $n1 * $n2;
            $texto = "$n1 * $n2 = $resultado";
            break;

        case "division":
            if ($n2 != 0) {
                $resultado = $n1 / $n2;
                $texto = "$n1 / $n2 = $resultado";
            } else {
                $texto = "No se puede dividir por cero";
            }
            break;

        case "porcentaje":
            $resultado = ($n1 * $n2) / 100;
            $texto = "$n2% de $n1 = $resultado";
            break;
    }

    $_SESSION['historial'][] = $texto;

    echo "<h3>Resultado:</h3>";
    echo $texto;
}


echo "<h3>Historial:</h3>";

if (empty($_SESSION['historial'])) {
    echo "No hay operaciones aún.";
} else {
    foreach ($_SESSION['historial'] as $item) {
        echo $item . "<br>";
    }
}
?>

</body>
</html>