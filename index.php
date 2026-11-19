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
            <h1>Carga reiterada de una página</h1>
            <h3>Adivina el número</h3>
            <p>Adivina el número que estoy pensando</p>

            <form action="adivina.php" method="post">
                <input type="hidden" name="numerointroducido" value="555">
                <input type="hidden" name="oportunidades" value="5">
                <button type="submit" class="boton">Continuar</button>
            </form>
        </div>
    </main>
</body>
</html>
