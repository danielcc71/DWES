
<?php
$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = (float) $_POST["a"];
    $b = (float) $_POST["b"];
    $op = $_POST["op"];
    switch ($op) {
        case "sumar": $resultado = $a + $b; break;
        case "restar": $resultado = $a - $b; break;
        case "multiplicar": $resultado = $a * $b; break;
        case "dividir":
            $resultado = ($b != 0) ? $a / $b : "Error: división por cero";
            break;
        case "potencia": $resultado = $a ** $b; break;
        case "raiz": $resultado = ($a >= 0) ? sqrt($a) : "Error: raíz negativa"; break;
        case "seno": $resultado = sin(deg2rad($a)); break;
        case "coseno": $resultado = cos(deg2rad($a)); break;
        case "tangente": $resultado = tan(deg2rad($a)); break;
        case "logaritmo": $resultado = ($a > 0) ? log10($a) : "Error: número no válido"; break;
        case "porcentaje": $resultado = $a * $b / 100; break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora científica</title>
</head>
<body>
    <h1>Calculadora científica</h1>
    <form method="post">
        <label>Primer número:</label>
        <input type="number" step="any" name="a" required><br><br>
        <label>Segundo número:</label>
        <input type="number" step="any" name="b" value="0"><br><br>
        <label>Operación:</label>
        <select name="op">
            <option value="sumar">Suma (+)</option>
            <option value="restar">Resta (-)</option>
            <option value="multiplicar">Multiplicación (*)</option>
            <option value="dividir">División (/)</option>
            <option value="potencia">Potencia</option>
            <option value="raiz">Raíz cuadrada</option>
            <option value="seno">Seno</option>
            <option value="coseno">Coseno</option>
            <option value="tangente">Tangente</option>
            <option value="logaritmo">Logaritmo decimal</option>
            <option value="porcentaje">Porcentaje (%)</option>
        </select><br><br>
        <button type="submit">Calcular</button>
    </form>
    <?php if ($resultado !== "") echo "<h2>Resultado: " . $resultado . "</h2>"; ?>
</body>
</html>
