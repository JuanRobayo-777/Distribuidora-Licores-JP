<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tasa USD / COP - Distribuidora de Licores</title>
</head>
<body>
    <h1>Referencia de cambio para licores importados</h1>

    @if($trmCop)
        <p>1 USD equivale a <strong>{{ number_format($trmCop, 2, ',', '.') }} COP</strong>.</p>
    @else
        <p>No pudimos consultar la tasa de cambio en este momento. Intenta más tarde.</p>
    @endif
</body>
</html>
