<?php
require_once 'PersonajeBase.php';
require_once 'ArmaDecorator.php';

$personajeTipo = $_POST['personaje'] ?? null;
$armaTipo = $_POST['arma'] ?? null;

$personaje = null;
if($personajeTipo && $armaTipo) {
    $base = $personajeTipo === "guerrero" ? new Guerrero() : new Arquero();
    $personaje = $armaTipo === "espada" ? new Espada($base) : new Arco($base);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3: Decorator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2>Ejercicio 3: Decorator</h2>
    <form method="POST">
        <label>Selecciona personaje:</label>
        <select name="personaje" class="form-select w-25">
            <option value="guerrero">Guerrero</option>
            <option value="arquero">Arquero</option>
        </select>
        <label class="mt-2">Selecciona arma:</label>
        <select name="arma" class="form-select w-25">
            <option value="espada">Espada</option>
            <option value="arco">Arco</option>
        </select>
        <button class="btn btn-primary mt-2" type="submit">Aplicar Decorator</button>
    </form>
    <?php if($personaje): ?>
        <p class="mt-3"><strong>Resultado:</strong> <?= $personaje->descripcion() ?></p>
    <?php endif; ?>
</body>
</html>
