<?php require __DIR__ . '/includes/header.php'; ?>

<h1>Новости без перезагрузки</h1>

<p>Добавление и удаление новостей через JavaScript (fetch API). Данные сохраняются в базе.</p>

<button id="reload" type="button">Загрузить записи</button>

<form id="news-form">
    <p>
        <label>Заголовок
            <input name="title" maxlength="120" required>
        </label>
    </p>
    <p>
        <label>Текст
            <textarea name="content" maxlength="3000" required></textarea>
        </label>
    </p>
    <p>
        <label>Вид спорта
            <select name="sport" required>
                <option value="">— выберите —</option>
                <option value="Футбол">Футбол</option>
                <option value="Волейбол">Волейбол</option>
                <option value="Шахматы">Шахматы</option>
            </select>
        </label>
    </p>
    <button type="submit">Добавить</button>
</form>

<p id="message" role="status" aria-live="polite"></p>
<ul id="news-list"></ul>

<script src="/api-news.js" defer></script>

<?php require __DIR__ . '/includes/footer.php'; ?>