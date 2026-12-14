<?php
// Общие переменные шаблона
$siteTitle = "Пульс колледжа";
$siteSubtitle = "Спортивные новости";
$currentPage = basename($_SERVER['PHP_SELF']);

// Старт сессии для счётчика избранного и проверки входа
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$savedCount = is_array($_SESSION['saved'] ?? null) ? count($_SESSION['saved']) : 0;

// Проверяем, вошёл ли пользователь (без редиректа)
$currentUser = null;
if (isset($_SESSION['user_id']) && is_int($_SESSION['user_id'])) {
    require_once __DIR__ . '/../config.php';
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $currentUser = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($siteTitle) ?> — <?= htmlspecialchars($siteSubtitle) ?></title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<a class="skip" href="#main">К содержимому</a>
<header>
    <a class="brand" href="/index.php"><?= htmlspecialchars($siteTitle) ?></a>
    <nav>
        <a href="/index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Главная</a>
        <a href="/catalog.php" <?= $currentPage === 'catalog.php' ? 'aria-current="page"' : '' ?>>Новости</a>
        <a href="/contacts.php" <?= $currentPage === 'contacts.php' ? 'aria-current="page"' : '' ?>>Контакты</a>
        <a href="/saved.php" <?= $currentPage === 'saved.php' ? 'aria-current="page"' : '' ?>>Избранное<?= $savedCount > 0 ? ' (' . $savedCount . ')' : '' ?></a>
        <?php if ($currentUser !== null): ?>
            <a href="/profile.php" <?= $currentPage === 'profile.php' ? 'aria-current="page"' : '' ?>>Профиль</a>
        <?php else: ?>
            <a href="/login.php" <?= $currentPage === 'login.php' ? 'aria-current="page"' : '' ?>>Вход</a>
        <?php endif; ?>
        <a href="/admin.php" <?= $currentPage === 'admin.php' ? 'aria-current="page"' : '' ?>>Управление</a>
    </nav>
</header>
<main id="main">