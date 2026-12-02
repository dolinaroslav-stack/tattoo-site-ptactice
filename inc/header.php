<?php
$base = $base ?? '';
$pageTitle = $pageTitle ?? BRAND;
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($pageTitle) ?></title>
<script>
// Тема применяется до отрисовки, чтобы не мигала белая/чёрная вспышка
(function () {
    var t = localStorage.getItem('theme');
    if (t === 'light' || t === 'dark') document.documentElement.setAttribute('data-theme', t);
})();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>
<body>
<header class="top">
    <a class="brand" href="<?= $base ?>index.php"><?= h(MASTER_NAME) ?></a>
    <nav>
        <a href="<?= $base ?>index.php" class="<?= $current === 'index.php' ? 'on' : '' ?>">работы</a>
        <a href="<?= $base ?>about.php" class="<?= $current === 'about.php' ? 'on' : '' ?>">о мастере</a>
        <a href="<?= $base ?>services.php" class="<?= $current === 'services.php' ? 'on' : '' ?>">цены</a>
        <a href="<?= $base ?>booking.php" class="<?= $current === 'booking.php' ? 'on' : '' ?>">запись</a>
        <a href="<?= $base ?>contacts.php" class="<?= $current === 'contacts.php' ? 'on' : '' ?>">контакты</a>
    </nav>
    <button type="button" class="theme-toggle" id="themeToggle" aria-label="сменить тему">белый фон</button>
</header>
<main>
