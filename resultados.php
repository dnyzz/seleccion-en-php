<?php
$nombre = isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '';
$correo = isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : '';
$destinos = isset($_POST['destinos']) ? $_POST['destinos'] : [];
$actividades = isset($_POST['actividades']) ? $_POST['actividades'] : [];
$servicios = isset($_POST['servicios']) ? $_POST['servicios'] : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <h1>Resumen de tu paquete</h1>
        <p>seleccionaste</p>

        <h2>Datos del cliente</h2>
        <p><strong>Nombre completo:</strong> <?php echo $nombre; ?></p>
        <p><strong>Correo electrónico:</strong> <?php echo $correo; ?></p>

        <h2>A. Destinos seleccionados</h2>
        <?php if (!empty($destinos)) : ?>
            <ul>
                <?php foreach ($destinos as $destino) : ?>
                    <li><?php echo htmlspecialchars($destino); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p>No seleccionaste ningún elemento</p>
        <?php endif; ?>

        <h2>B. Actividades seleccionadas</h2>
        <?php if (!empty($actividades)) : ?>
            <ul>
                <?php foreach ($actividades as $actividad) : ?>
                    <li><?php echo htmlspecialchars($actividad); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p>No seleccionaste ningún elemento</p>
        <?php endif; ?>

        <h2>C. Servicios adicionales seleccionados</h2>
        <?php if (!empty($servicios)) : ?>
            <ul>
                <?php foreach ($servicios as $servicio) : ?>
                    <li><?php echo htmlspecialchars($servicio); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p>No seleccionaste ningún elemento</p>
        <?php endif; ?>

        <p><a href="index.php">Volver al formulario</a></p>
    </main>
</body>
</html>