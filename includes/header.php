<?php
if (!isset($pageTitle)) {
    $pageTitle = 'My Site';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> My Site</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header class="topo">
        <div class="container topo-inner">
            <a href="index.php" class="logo">🐘 My Site</a>
            <nav>
                <ul class="menu">
                    <li><a href="index.php">Task</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php foreach (get_flashes() as $flashMessage): ?>
            <div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['msg']) ?></div>
        <?php endforeach; ?>