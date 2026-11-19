<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adivina el número</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <div class="tarjeta">
            <?php
            $numerointroducido = $_POST['numerointroducido'];
            $oportunidades = $_POST['oportunidades'];

            $numerosecreto = 32;

            if ($numerointroducido == $numerosecreto) {
                echo '<p class="mensaje acierto">Felicidades, has adivinado el número secreto.</p>';
            } else {
                if ($oportunidades == 0) {
                    echo '<p class="mensaje error">Lo siento, has agotado todas las oportunidades.</p>';
                } else {
                    if ($numerointroducido != 555) {
                        if ($numerosecreto > $numerointroducido) {
                            echo '<p class="mensaje pista">El número que estoy pensando es mayor que el que estás introduciendo.</p>';
                        } else {
                            echo '<p class="mensaje pista">El número que estoy pensando es menor que el que estás introduciendo.</p>';
                        }
                    }
                    ?>
                    <p>Te quedan <?= $oportunidades-- ?> oportunidades para adivinar el número</p>
                    <p>Introduce un número del 0 al 100</p>

                    <form action="adivina.php" method="post">
                        <input type="number" name="numerointroducido" min="0" max="100" required autofocus>
                        <input type="hidden" name="oportunidades" value="<?= $oportunidades ?>">
                        <button type="submit" class="boton">Continuar</button>
                    </form>
                    <?php
                }
            }
            ?>
        </div>
    </main>
</body>
</html>
