<?php


//
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vote'])) {
    $mensaje = "";

    if ($_POST['vote'] === 'yes') {
        $mensaje = "Has votado que SÍ";
    } elseif ($_POST['vote'] === 'no') {
        $mensaje = "Has votado que NO";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¿Encuesta — Independizar Linares?</title>
</head>

<body>

    

    <h1>¿Independizar Linares de la provincia de Jaén?</h1>

    <form method="post">
        <button name="vote" value="yes">Sí</button>
        <button name="vote" value="no">No</button>
    </form>

    <?php if (!empty($mensaje)): ?>
        <p><?= $mensaje ?></p>
    <?php endif; ?>
</body>
</html>