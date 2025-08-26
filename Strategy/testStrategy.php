<?php
require_once 'Salida.php';
require_once 'Mensaje.php';

$texto = $_POST['texto'] ?? null;
$salidaTipo = $_POST['salida'] ?? null;

if($texto && $salidaTipo) {
    switch($salidaTipo){
        case "consola": $mensaje = new Mensaje(new Consola()); break;
        case "json": $mensaje = new Mensaje(new JSONSalida()); break;
        case "archivo": $mensaje = new Mensaje(new Archivo()); break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4: Strategy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2>Ejercicio 4: Strategy</h2>
    <form method="POST">
        <label>Mensaje:</label>
        <input type="text" name="texto" class="form-control w-50 mb-2" required>
        <label>Tipo de salida:</label>
        <select name="salida" class="form-select w-25 mb-2">
            <option value="consola">Consola</option>
            <option value="json">JSON</option>
            <option value="archivo">Archivo</option>
        </select>
        <button class="btn btn-primary" type="submit">Mostrar Mensaje</button>
    </form>
    <?php if(isset($mensaje)): ?>
        <p class="mt-3"><strong>Resultado:</strong></p>
        <?php $mensaje->mostrar($texto); ?>
    <?php endif; ?>
</body>
</html>
