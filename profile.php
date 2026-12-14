<?php 
require_once __DIR__ . '/auth.php';

// Требование входа: гость будет перенаправлен на login.php
$user = auth_require_user();

require __DIR__ . '/includes/header.php';
?>

<h1>Личный профиль</h1>

<table>
    <tr>
        <th>Имя</th>
        <td><?= auth_e($user['name']) ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= auth_e($user['email']) ?></td>
    </tr>
    <tr>
        <th>Роль</th>
        <td><?= auth_e($user['role']) ?></td>
    </tr>
</table>

<p><a href="/saved.php">Избранное</a></p>

<form method="post" action="/logout.php">
    <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
    <button type="submit">Выйти</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>