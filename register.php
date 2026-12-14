<?php 
// Сначала bootstrap (сессия + CSRF) — ДО любого вывода HTML
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/config.php';

// Состояние формы
$errors = [];
$name = '';
$email = '';
$saved = false;

// === ОБРАБОТКА POST ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Проверяем CSRF
    auth_check_post();

    // Читаем поля с защитой от массивов
    $rawName = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
    $rawEmail = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $rawPassword = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $rawConfirmation = is_string($_POST['confirmation'] ?? null) ? $_POST['confirmation'] : '';

    // Сохраняем введённые значения для возврата в форму (кроме пароля!)
    $name = $rawName;
    $email = $rawEmail;

    // Проверка имени: 1–80 символов
    $nameLength = mb_strlen($rawName, 'UTF-8');
    if ($nameLength < 1 || $nameLength > 80) {
        $errors[] = 'Имя должно содержать от 1 до 80 символов.';
    }

    // Проверка email: не пустой, валидный формат, до 191 символа
    if ($rawEmail === '') {
        $errors[] = 'Введите email.';
    } elseif (!filter_var($rawEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный формат email.';
    } elseif (mb_strlen($rawEmail, 'UTF-8') > 191) {
        $errors[] = 'Email слишком длинный (максимум 191 символ).';
    }

    // Проверка пароля: 12–72 БАЙТА (не символов!)
    $passwordBytes = strlen($rawPassword);
    if ($passwordBytes < 12 || $passwordBytes > 72) {
        $errors[] = 'Пароль должен содержать от 12 до 72 байт. Сейчас: ' . $passwordBytes . ' байт.';
    }

    // Проверка совпадения паролей
    if ($rawPassword !== $rawConfirmation) {
        $errors[] = 'Пароли не совпадают.';
    }

    // Если ошибок нет — регистрируем
    if (empty($errors)) {
        try {
            // Хешируем пароль (bcrypt, стоимость 10)
            $hash = password_hash($rawPassword, PASSWORD_BCRYPT, ['cost' => 10]);

            // Роль ВСЕГДА 'user' — подмена из формы игнорируется
            $role = 'user';

            $stmt = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$name, $rawEmail, $hash, $role]);

            // POST → 303 → GET
            header('Location: /register.php?saved=1', true, 303);
            exit;
        } catch (PDOException $e) {
            // Код 23000 = нарушение UNIQUE-ограничения (дубликат email)
            if (strpos($e->getCode(), '23000') !== false) {
                $errors[] = 'Этот email уже зарегистрирован. Войдите или используйте другой.';
            } else {
                error_log((string) $e);
                $errors[] = 'Ошибка при регистрации. Попробуйте позже.';
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<h1>Регистрация</h1>

<?php if (isset($_GET['saved'])): ?>
    <p style="color: green; font-weight: bold;">Учётная запись создана. Теперь можно <a href="/login.php">войти</a>.</p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div style="background: #ffe0e0; border-left: 4px solid #c00; padding: 12px; margin: 16px 0;">
        <strong>Ошибки:</strong>
        <ul style="margin: 8px 0 0 20px;">
            <?php foreach ($errors as $error): ?>
                <li><?= auth_e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="/register.php">
    <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">

    <p>
        <label>Имя
            <input name="name" maxlength="80" required value="<?= auth_e($name) ?>">
        </label>
    </p>

    <p>
        <label>Email
            <input type="email" name="email" maxlength="191" required value="<?= auth_e($email) ?>">
        </label>
        <small>Email используется для входа.</small>
    </p>

    <p>
        <label>Пароль
            <input type="password" name="password" required>
        </label>
        <small>12–72 байта. Для первой проверки используйте латинские буквы и цифры.</small>
    </p>

    <p>
        <label>Повтор пароля
            <input type="password" name="confirmation" required>
        </label>
    </p>

    <button type="submit">Зарегистрироваться</button>
</form>

<p><a href="/login.php">Уже есть учётная запись</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>