<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Integración PHP + HTML</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <div class="tarjeta">
            <h1>Integración de PHP + HTML</h1>
            <p>Variables / Operadores aritméticos / Recogida de datos por formulario</p>

            <h3>Calcula la suma de dos números:</h3>
            <form action="suma.php" method="post">
                <input type="number" name="a" placeholder="Primer número">
                <input type="number" name="b" placeholder="Segundo número">
                <button type="submit" class="boton">Calcular suma</button>
            </form>

            <?php
            $x = 30;
            $pi = 3.1416321564896;
            $animal = "Perro";
            $saludo = "Hola aprendices de PHP";

            echo $x, "<br>", $pi, "<br>", $animal, "<br>", $saludo, "<br>";

            $a = 10;
            $b = 5;

            echo "<br> Suma: ", $a + $b;
            echo "<br> Resta: ", $a - $b;
            echo "<br> Multiplicacion: ", $a * $b;
            echo "<br> Division: ", $a / $b, "<br>";

            $a++;
            echo "<br> Incremento: ", $a, "<br>";

            $b--;
            echo "<br> Decremento: ", $b, "<br>";
            ?>

            <h2>Sentencia condicional del IF y SWITCH</h2>

            <pre>if (condicion) {
    // código a ejecutar si la condición es verdadera
} else {
    // código a ejecutar si la condición es falsa
}</pre>

            <?php
            $a = 10;
            $b = 5;

            if ($a < $b) {
                echo "a es menor que b";
            } else {
                echo "<p>a no es menor que b</p>";
            }

            $x = (10 < 5) ? 11 : 22;
            echo $x;
            ?>

            <h3>Operadores de Comparacion</h3>

            <?php
            $a = 5;
            $b = "5";

            echo ($a == 5) ? "Verdadera " : "Falso", " <br>";
            echo ($a === 5) ? "Verdadera " : "Falso", " <br>";
            echo ($b == 5) ? "Verdadera " : "Falso", " <br>";
            echo ($b === 5) ? "Verdadera " : "Falso", " <br>";
            ?>

            <h3>Operadores Logicos</h3>

            <?php
            $a = 8;
            $b = 3;
            $c = 3;

            echo ($a == $b) && ($c > $b), " <br>";
            echo ($a == $b) || ($b == $c), " <br>";
            echo !($b <= $c), " <br>";
            ?>

            <?php
            $posicion = "arriba";
            switch ($posicion) {
                case "arriba":
                    echo "La variable contiene el valor de arriba";
                    break;
                case "abajo":
                    echo "La variable contiene el valor de abajo";
                    break;
                default:
                    echo "La variable contiene otro valor distinto al que seleccionaste";
            }
            ?>
        </div>
    </main>
</body>
</html>
