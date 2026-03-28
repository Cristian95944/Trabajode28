<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$numero_decimal_val = "";
$resultado_binario = "";
$mostrar_resultados = false;
$mensaje_error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["numero"])) {
    
    $num_input = $_POST["numero"];
    

    if (is_numeric($num_input)) {
        $num = intval($num_input);
        
        if ($num >= 0) {
            $numero_decimal_val = $num;
          
            $resultado_binario = decbin($num); 
            $mostrar_resultados = true;
        } else {
            $mensaje_error = "Error: La conversión a binario estándar requiere números positivos.";
        }
    } else {
        $mensaje_error = "Error: Por favor, ingrese un número entero válido.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor Binario - Taller PHP</title>

    <link rel="stylesheet" href="estilos.css?v=<?php echo time(); ?>">
</head>
<body>


    <header>
        <h1>Conversor de Sistemas Numéricos</h1>
        <p>Herramienta de transformación de base decimal a base binaria</p>
    </header>

    <main>
        <section class="contenedor-formulario">
       
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="campo">
                 
                    <label for="numero">Ingrese el número decimal (Base 10):</label>
                    <input type="number" id="numero" name="numero" 
                           placeholder="Ej: 15" 
                           value="<?php echo htmlspecialchars((string)$numero_decimal_val); ?>" 
                           required min="0">
                </div>
                <button type="submit" class="btn-primario">Convertir Datos</button>
            </form>
        </section>

        <?php if ($mensaje_error): ?>
          
            <div class="alerta-error">
                <p><?php echo htmlspecialchars($mensaje_error); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($mostrar_resultados): ?>
   
            <article class="resultado-display">
                <header>
                    <h3>Resultado del Procesamiento:</h3>
                </header>
                
                <section class="pantalla-binaria">
               
                    <strong class="dato-binario">
                        <?php echo htmlspecialchars($resultado_binario); ?>
                    </strong>
                </section>

                <div class="detalles-tecnicos">
                    <p><strong>Decimal ingresado:</strong> <?php echo htmlspecialchars((string)$numero_decimal_val); ?></p>
                    <p><strong>Formato de salida:</strong> Binario (Base 2)</p>
                </div>
                
                <nav class="navegacion-retorno">
                    <a href="punto_10.php" class="btn-link">Realizar nueva conversión</a>
                </nav>
            </article>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> - Módulo de Desarrollo Web con PHP</p>
    </footer>

</body>
</html>