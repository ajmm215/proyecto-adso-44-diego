<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saludo</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <div class="tarjeta">
            <p>Hola, <?php echo $_POST['nombre']; ?>, que tengas un buen día</p>
        </div>
    </main>
</body>
</html>
