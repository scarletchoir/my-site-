// api-news.js — загрузка, добавление и удаление новостей через fetch
// С поддержкой CSRF-токена для администратора

const form = document.querySelector('#news-form');
const list = document.querySelector('#news-list');
const message = document.querySelector('#message');
const reload = document.querySelector('#reload');

let news = [];
let busy = false;
let csrfToken = '';

function setBusy(value) {
    busy = value;
    document.querySelectorAll('#news-form button, #reload').forEach(button => {
        button.disabled = value;
    });
    form.querySelectorAll('input, textarea, select').forEach(field => {
        field.disabled = value;
    });
    list.querySelectorAll('button').forEach(button => {
        button.disabled = value;
    });
    list.setAttribute('aria-busy', String(value));
}

async function request(payload) {
    const options = payload === undefined ? {} : {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify(payload)
    };
    let response;
    try {
        response = await fetch('/api-news.php', options);
    } catch {
        throw new Error('Нет связи с сервером. Перед повтором обновите список.');
    }
    let data;
    try {
        data = await response.json();
    } catch {
        throw new Error('Сервер вернул не JSON. Проверьте ответ во вкладке Network.');
    }
    if (!response.ok) {
        throw new Error(data.error || `Ошибка HTTP ${response.status}`);
    }
    return data;
}

async function run(task) {
    if (busy) return;
    setBusy(true);
    message.textContent = 'Выполняется запрос…';
    try {
        await task();
    } catch (error) {
        message.textContent = error.message;
    } finally {
        setBusy(false);
    }
}

function render() {
    list.replaceChildren();

    if (news.length === 0) {
        const empty = document.createElement('li');
        empty.textContent = 'Новостей пока нет.';
        list.append(empty);
        return;
    }

    for (const item of news) {
        const li = document.createElement('li');

        const title = document.createElement('strong');
        title.textContent = item.title;

        const meta = document.createElement('p');
        meta.className = 'meta';
        meta.textContent = item.created_at || '';

        const tag = document.createElement('span');
        tag.className = 'tag';
        tag.textContent = item.sport || '';

        const content = document.createElement('p');
        content.textContent = item.content;

        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = 'Удалить';
        button.addEventListener('click', () => {
            if (busy || !confirm(`Удалить «${item.title}»?`)) return;
            run(async () => {
                const data = await request({ action: 'delete', id: item.id });
                news = news.filter(row => String(row.id) !== String(data.deleted));
                render();
                message.textContent = 'Новость удалена.';
            });
        });

        li.append(title, meta, tag, content, button);
        list.append(li);
    }
}

function loadNews() {
    return run(async () => {
        const data = await request();
        // Сохраняем токен, если он пришёл (только для admin)
        csrfToken = typeof data.csrf === 'string' ? data.csrf : '';
        news = data.news;
        render();
        message.textContent = `Список загружен. Новостей: ${news.length}.`;
    });
}

form.addEventListener('submit', event => {
    event.preventDefault();
    if (busy) return;

    const fields = new FormData(form);
    const payload = {
        action: 'create',
        title: fields.get('title'),
        content: fields.get('content'),
        sport: fields.get('sport')
    };

    run(async () => {
        const data = await request(payload);
        news.unshift(data.item);
        render();
        form.reset();
        message.textContent = 'Новость добавлена.';
    });
});

reload.addEventListener('click', loadNews);
loadNews();