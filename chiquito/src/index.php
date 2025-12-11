<?php
$chistes = [
    "En mi CV puse que soy programador ninja. Nadie me ha visto trabajar todavía… y eso lo confirma.",
    "¿Qué hace un programador cuando está triste? -> Console.log(‘:(');",
    "¿Cómo saludan los programadores? -> ¡Hola Mundo!",
    "Error 404: Chiste no encontrado.",
    "¿Qué es un terapeuta? -> 1024 gigapeutas."
];

$chiste="";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chiste = $chistes[array_rand($chistes)];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Chistes informáticos</title>
</head>
<body>

    <h1>Chiste informático</h1>

    <?php if ($chiste !== ""): ?>
        <p><?= $chiste ?></p>
    <?php endif; ?>

    <form method="post">
        <button type="submit">Más chistes</button>
    </form>

</body>
</html>
