<?php
require_once 'Personaje.php';
require_once 'PersonajeFactory.php';

$nivel = $_POST['nivel'] ?? null;
$personaje = $nivel ? PersonajeFactory::crearPersonaje($nivel) : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1: Factory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2>Ejercicio 1: Factory</h2>
    <form method="POST" class="mb-3">
        <label>Nivel del juego:</label>
        <select name="nivel" class="form-select w-25">
            <option value="facil">Fácil (Esqueleto)</option>
            <option value="dificil">Difícil (Zombi)</option>
        </select>
        <button class="btn btn-primary mt-2" type="submit">Crear Personaje</button>
    </form>
    <?php if($personaje): ?>
        <p><strong>Personaje creado:</strong></p>
        <ul>
            <li>Ataca: <?= $personaje->atacar() ?></li>
            <li>Velocidad: <?= $personaje->velocidad() ?></li>
        </ul>
    <?php endif; ?>
</body>
</html>
