<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Distribuidora Santiago - Clima</title>
</head>
<body>
    <h1>Distribuidora Santiago</h1>
    <h2>Estado del clima para rutas y entregas (Bogotá)</h2>

    @if($datos)
        <p><strong>Temperatura actual:</strong> {{ $datos['temperature'] }} °C</p>
        <p><strong>Viento:</strong> {{ $datos['windspeed'] }} km/h</p>
    @else
        <p>No pudimos consultar el servicio externo del clima en este momento. Intenta más tarde.</p>
    @endif
</body>
</html>