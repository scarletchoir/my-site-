<?php 
// Сначала bootstrap (сессия + CSRF) — ДО header.php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/config.php';

// Инициализация массива избранного
if (!isset($_SESSION['saved']) || !is_array($_SESSION['saved'])) {
    $_SESSION['saved'] = [];
}

// === ОБРАБОТКА POST (добавление/удаление) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_post();

    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $rawId = $_POST['id'] ?? '';
    $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($id === false) {
        http_response_code(400);
        exit('Некорректный идентификатор.');
    }

    // Проверяем, что новость существует в базе
    $stmt = $pdo->prepare('SELECT id FROM news WHERE id = ?');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        exit('Новость не найдена.');
    }

    if ($action === 'add') {
        // Не дублируем id
        if (!in_array($id, $_SESSION['saved'], true)) {
            $_SESSION['saved'][] = $id;
        }
    } elseif ($action === 'remove') {
        $_SESSION['saved'] = array_values(array_filter($_SESSION['saved'], function ($v) use ($id) {
            return $v !== $id;
        }));
    } else {
        http_response_code(400);
        exit('Неизвестная операция.');
    }

    // POST → 303 → GET
    header('Location: /saved.php', true, 303);
    exit;
}

// === ЧТЕНИЕ ИЗБРАННОГО ИЗ БД ===
$savedIds = $_SESSION['saved'];
$savedNews = [];
if (!empty($savedIds)) {
    // Подготавливаем плейсхолдеры (?, ?, ...)
    $placeholders = implode(',', array_fill(0, count($savedIds), '?'));
    $stmt = $pdo->prepare("SELECT id, title, content, created_at, sport FROM news WHERE id IN ($placeholders) ORDER BY FIELD(id, " . implode(',', $savedIds) . ")");
    $stmt->execute($savedIds);
    $savedNews = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

require __DIR__ . '/includes/header.php';
?>

<h1>Избранное</h1>

<p>В избранном: <strong><?= count($savedIds) ?></strong> новостей.</p>

<?php if (empty($savedNews)): ?>
    <p>Пока здесь нет сохранённых новостей.</p>
    <p><a href="/catalog.php">Выбрать новости</a></p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($savedNews as $item): ?>
            <article class="card">
                <h2><?= auth_e($item['title']) ?></h2>
                <p class="meta"><?= auth_e($item['created_at']) ?></p>
                <p><span class="tag"><?= auth_e($item['sport']) ?></span></p>
                <p><?= auth_e($item['content']) ?></p>
                <div class="actions">
                    <a class="button" href="/detail.php?id=<?= (int) $item['id'] ?>">Подробнее</a>
                    <form method="post" action="/saved.php" style="display: inline;">
                        <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                        <button type="submit">Убрать</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>