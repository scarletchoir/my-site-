<?php 
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/config.php';

// Инициализация избранного
if (!isset($_SESSION['saved']) || !is_array($_SESSION['saved'])) {
    $_SESSION['saved'] = [];
}

// Получаем id из GET
$rawId = $_GET['id'] ?? '';

if (!is_string($rawId)) {
    http_response_code(400);
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title></head><body>';
    echo '<p>Некорректный идентификатор.</p>';
    echo '<p><a href="/catalog.php">← Вернуться в каталог</a></p>';
    echo '</body></html>';
    exit;
}

$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    http_response_code(400);
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title></head><body>';
    echo '<p>Идентификатор должен быть целым положительным числом.</p>';
    echo '<p><a href="/catalog.php">← Вернуться в каталог</a></p>';
    echo '</body></html>';
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, content, created_at, sport FROM news WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Новость не найдена</title></head><body>';
    echo '<p>Новость не найдена.</p>';
    echo '<p><a href="/catalog.php">← Вернуться в каталог</a></p>';
    echo '</body></html>';
    exit;
}

// Проверяем, есть ли новость в избранном
$inSaved = in_array($id, $_SESSION['saved'], true);

require __DIR__ . '/includes/header.php';
?>

<p><a href="/catalog.php">← Вернуться в каталог</a></p>

<h1><?= auth_e($item['title']) ?></h1>
<p class="meta"><?= auth_e($item['created_at']) ?></p>
<p><span class="tag"><?= auth_e($item['sport']) ?></span></p>
<p><?= nl2br(auth_e($item['content'])) ?></p>

<!-- Форма избранного -->
<form method="post" action="/saved.php">
    <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
    <?php if ($inSaved): ?>
        <input type="hidden" name="action" value="remove">
        <button type="submit">Убрать из избранного</button>
    <?php else: ?>
        <input type="hidden" name="action" value="add">
        <button type="submit">Добавить в избранное</button>
    <?php endif; ?>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>