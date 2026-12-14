<?php 
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/config.php';

// Если уже вошёл — сразу в профиль
if (isset($_SESSION['user_id']) && is_int($_SESSION['user_id'])) {
    header('Location: /profile.php', true, 303);
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_post();

    $rawEmail = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $rawPassword = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    $email = $rawEmail;

    // Ищем пользователя по email
    $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
    $stmt->execute([$rawEmail]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Одинаковое сообщение для неверного пароля и неизвестного email
    $genericError = 'Неверный email или пароль.';

    if (!$user) {
        $errors[] = $genericError;
    } elseif (!password_verify($rawPassword, $user['password_hash'])) {
        $errors[] = $genericError;
    } else {
        // Успешный вход: обновляем id сессии (защита от session fixation)
        session_regenerate_id(true);

        // Сохраняем id пользователя в сессии
        $_SESSION['user_id'] = (int) $user['id'];

        // POST → 303 → GET
        header('Location: /profile.php', true, 303);
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<h1>Вход</h1>

<?php if (!empty($errors)): ?>
    <div style="background: #ffe0e0; border-left: 4px solid #c00; padding: 12px; margin: 16px 0;">
        <strong>Ошибка входа:</strong>
        <ul style="margin: 8px 0 0 20px;">
            <?php foreach ($errors as $error): ?>
                <li><?= auth_e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="/login.php">
    <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">

    <p>
        <label>Email
            <input type="email" name="email" maxlength="191" required value="<?= auth_e($email) ?>">
        </label>
    </p>

    <p>
        <label>Пароль
            <input type="password" name="password" required>
        </label>
    </p>

    <button type="submit">Войти</button>
</form>

<p><a href="/register.php">Создать учётную запись</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>