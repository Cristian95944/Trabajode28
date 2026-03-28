<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Árbol Binario</title>
</head>

<body>

<h2>Árbol Binario</h2>

<form method="POST">
    <label>Preorden:</label><br>
    <input type="text" name="preorden" placeholder="A,B,D,E,C"><br><br>

    <label>Inorden:</label><br>
    <input type="text" name="inorden" placeholder="D,B,E,A,C"><br><br>

    <button type="submit">Construir Árbol</button>
</form>

<?php

class Nodo {
    public $valor;
    public $izq;
    public $der;

    function __construct($valor) {
        $this->valor = $valor;
        $this->izq = null;
        $this->der = null;
    }
}

function construirArbol($preorden, $inorden) {
    if (empty($preorden) || empty($inorden)) return null;

    $raiz = $preorden[0];
    $nodo = new Nodo($raiz);

    $indice = array_search($raiz, $inorden);

    $inIzq = array_slice($inorden, 0, $indice);
    $inDer = array_slice($inorden, $indice + 1);

    $preIzq = array_slice($preorden, 1, count($inIzq));
    $preDer = array_slice($preorden, 1 + count($inIzq));

    $nodo->izq = construirArbol($preIzq, $inIzq);
    $nodo->der = construirArbol($preDer, $inDer);

    return $nodo;
}

function mostrarArbol($nodo, $nivel = 0) {
    if ($nodo == null) return "";

    $espacios = str_repeat("-", $nivel);
    $resultado = $espacios . $nodo->valor . "<br>";

    $resultado .= mostrarArbol($nodo->izq, $nivel + 1);
    $resultado .= mostrarArbol($nodo->der, $nivel + 1);

    return $resultado;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pre = explode(",", $_POST["preorden"]);
    $in = explode(",", $_POST["inorden"]);

    $pre = array_map('trim', $pre);
    $in = array_map('trim', $in);

    $arbol = construirArbol($pre, $in);

    echo "<h3>Árbol construido:</h3><br>";
    echo mostrarArbol($arbol);
}

?>

</body>
</html>