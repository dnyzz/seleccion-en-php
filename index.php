<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>agencia de viajes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <h1>Personaliza tu paquete</h1>
        <p>Selecciona tus destinos, actividades y servicios adicionales :)</p>

        <form action="resultados.php" method="POST">
            <h2>Datos del cliente</h2>
            <div class="campo">
                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <div class="campo">
                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" name="correo" required>
            </div>

            <h2>A. Destinos turísticos</h2>
            <div class="campo">
                <label for="destinos">Elige tus destinos:</label>
                <select id="destinos" name="destinos[]" multiple size="7">
                    <option value="Cancún">Cancún</option>
                    <option value="Puerto Vallarta">Puerto Vallarta</option>
                    <option value="Acapulco">Acapulco</option>
                    <option value="Los Cabos">Los Cabos</option>
                    <option value="Mazatlán">Mazatlán</option>
                    <option value="Huatulco">Huatulco</option>
                    <option value="Puerto Escondido">Puerto Escondido</option>
                </select>
            </div>

            <h2>B. Actividades turísticas</h2>
            <div class="grupo-checkbox">
                <label><input type="checkbox" name="actividades[]" value="Buceo"> Buceo</label>
                <label><input type="checkbox" name="actividades[]" value="Paseo en lancha"> Paseo en lancha</label>
                <label><input type="checkbox" name="actividades[]" value="Visita a zonas arqueológicas"> Visita a zonas arqueológicas</label>
                <label><input type="checkbox" name="actividades[]" value="Senderismo"> Senderismo</label>
                <label><input type="checkbox" name="actividades[]" value="Pesca deportiva"> Pesca deportiva</label>
                <label><input type="checkbox" name="actividades[]" value="Recorrido gastronómico"> Recorrido gastronómico</label>
                <label><input type="checkbox" name="actividades[]" value="Visita a museos"> Visita a museos</label>
            </div>

            <h2>C. Servicios adicionales</h2>
            <div class="grupo-checkbox">
                <label><input type="checkbox" name="servicios[]" value="Transporte al aeropuerto"> Transporte al aeropuerto</label>
                <label><input type="checkbox" name="servicios[]" value="Desayuno incluido"> Desayuno incluido</label>
                <label><input type="checkbox" name="servicios[]" value="Hospedaje de lujo"> Hospedaje de lujo</label>
                <label><input type="checkbox" name="servicios[]" value="Seguro de viajero"> Seguro de viajero</label>
                <label><input type="checkbox" name="servicios[]" value="Renta de automóvil"> Renta de automóvil</label>
                <label><input type="checkbox" name="servicios[]" value="Guía turístico"> Guía turístico</label>
            </div>

            <button type="submit" class="btn-enviar">Generar paquete</button>
        </form>
    </main>
</body>
</html>