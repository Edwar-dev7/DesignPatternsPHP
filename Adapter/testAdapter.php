<?php
require_once 'ArchivosAntiguos.php';
require_once 'Adapter.php';

$tipo = $_POST['tipo'] ?? null;
$mensaje = '';
if($tipo === "word") $mensaje = (new WordAdapter(new Word7()))->abrir();
if($tipo === "excel") $mensaje = (new ExcelAdapter(new Excel7()))->abrir();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2: Adapter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2>Ejercicio 2: Adapter</h2>
    <form method="POST">
        <label>Tipo de archivo:</label>
        <select name="tipo" class="form-select w-25">
            <option value="word">Word</option>
            <option value="excel">Excel</option>
        </select>
        <button class="btn btn-primary mt-2" type="submit">Abrir Archivo</button>
    </form>
    <?php if($mensaje): ?>
        <p class="mt-3"><strong>Resultado:</strong> <?= $mensaje ?></p>
    <?php endif; ?>
</body>
</html>
