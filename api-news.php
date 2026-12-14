<?php
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply(array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

try {
    require_once __DIR__ . '/auth.php';

    $method = $_SERVER['REQUEST_METHOD'];
    $currentUser = auth_user();

    // GET — читаем все новости (доступно всем)
    if ($method === 'GET') {
        $news = $pdo->query('SELECT id, title, content, created_at, sport FROM news ORDER BY id DESC')
            ->fetchAll(PDO::FETCH_ASSOC);
        reply([
            'news' => $news,
            'csrf' => $currentUser !== null && $currentUser['role'] === 'admin'
                ? auth_csrf() : null,
        ]);
    }

    // Только GET и POST разрешены
    if ($method !== 'POST') {
        header('Allow: GET, POST');
        reply(['error' => 'Метод не поддерживается.'], 405);
    }

    // === ЗАЩИТА ИЗМЕНЯЮЩИХ ОПЕРАЦИЙ ===
    if ($currentUser === null) {
        reply(['error' => 'Сначала войдите в систему.'], 401);
    }
    if ($currentUser['role'] !== 'admin') {
        reply(['error' => 'Недостаточно прав.'], 403);
    }
    if (!auth_valid_csrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        reply(['error' => 'Обновите список и повторите действие: неверный токен.'], 403);
    }

    // Проверка Content-Type
    $type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
    if ($type !== 'application/json') {
        reply(['error' => 'Ожидается application/json.'], 415);
    }

    // Чтение JSON
    try {
        $data = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $e) {
        reply(['error' => 'Некорректный JSON.'], 400);
    }

    if (!is_array($data) || !isset($data['action']) || !is_string($data['action'])) {
        reply(['error' => 'Укажите операцию action.'], 400);
    }

    $allowedSports = ['Футбол', 'Волейбол', 'Шахматы'];

    // CREATE
    if ($data['action'] === 'create') {
        $title = is_string($data['title'] ?? null) ? trim($data['title']) : '';
        $content = is_string($data['content'] ?? null) ? trim($data['content']) : '';
        $sport = is_string($data['sport'] ?? null) ? trim($data['sport']) : '';

        if ($title === '' || mb_strlen($title, 'UTF-8') > 120) {
            reply(['error' => 'Введите заголовок (1–120 символов).'], 422);
        }
        if ($content === '' || mb_strlen($content, 'UTF-8') > 3000) {
            reply(['error' => 'Введите текст (1–3000 символов).'], 422);
        }
        if (!in_array($sport, $allowedSports, true)) {
            reply(['error' => 'Выберите вид спорта: Футбол, Волейбол или Шахматы.'], 422);
        }

        $stmt = $pdo->prepare('INSERT INTO news (title, content, sport) VALUES (?, ?, ?)');
        $stmt->execute([$title, $content, $sport]);

        reply([
            'item' => [
                'id' => (int) $pdo->lastInsertId(),
                'title' => $title,
                'content' => $content,
                'sport' => $sport,
            ]
        ], 201);
    }

    // DELETE
    if ($data['action'] === 'delete') {
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]);
        if (!$id) {
            reply(['error' => 'Некорректный идентификатор.'], 422);
        }
        $stmt = $pdo->prepare('DELETE FROM news WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            reply(['error' => 'Новость не найдена. Обновите список.'], 404);
        }
        reply(['deleted' => $id]);
    }

    reply(['error' => 'Неизвестная операция.'], 400);
} catch (Throwable $e) {
    error_log((string) $e);
    reply(['error' => 'Ошибка сервера. Проверьте журнал PHP.'], 500);
}