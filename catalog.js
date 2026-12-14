// catalog.js — счётчик карточек и кнопка показа/скрытия описаний

(function () {
    'use strict';

    // Находим элементы
    const grid = document.querySelector('#news-grid');
    const countElement = document.querySelector('#card-count');
    const toggleButton = document.querySelector('#toggle-descriptions');

    if (!grid || !countElement || !toggleButton) {
        console.warn('catalog.js: не найдены нужные элементы на странице');
        return;
    }

    // Находим все карточки
    const cards = grid.querySelectorAll('.card');

    // Состояние: показаны ли описания
    let descriptionsVisible = true;

    // Подсчёт видимых карточек (учитываем display: none)
    function updateCount() {
        let visible = 0;
        for (const card of cards) {
            const style = window.getComputedStyle(card);
            if (style.display !== 'none') {
                visible++;
            }
        }
        // Выводим через textContent — защита от XSS
        countElement.textContent = String(visible);
    }

    // Переключение видимости описаний во всех карточках
    function toggleAllDescriptions() {
        descriptionsVisible = !descriptionsVisible;
        for (const card of cards) {
            const content = card.querySelector('.card-content');
            if (content) {
                content.style.display = descriptionsVisible ? '' : 'none';
            }
        }
        // Меняем подпись кнопки
        toggleButton.textContent = descriptionsVisible ? 'Скрыть описания' : 'Показать описания';
    }

    // Самостоятельная особенность: скрыть описание только у выбранной карточки
    function toggleSingleDescription(card) {
        const content = card.querySelector('.card-content');
        if (!content) return;

        const isHidden = content.style.display === 'none';
        content.style.display = isHidden ? '' : 'none';

        // Меняем подпись кнопки на карточке (если есть)
        const btn = card.querySelector('.toggle-single');
        if (btn) {
            btn.textContent = isHidden ? 'Скрыть описание' : 'Показать описание';
        }
    }

    // Добавляем кнопку "Показать/скрыть описание" на каждую карточку
    for (const card of cards) {
        const singleBtn = document.createElement('button');
        singleBtn.type = 'button';
        singleBtn.className = 'toggle-single';
        singleBtn.textContent = 'Скрыть описание';
        singleBtn.style.marginTop = '8px';
        singleBtn.style.marginRight = '8px';
        singleBtn.addEventListener('click', function (event) {
            event.preventDefault();
            toggleSingleDescription(card);
        });

        // Вставляем кнопку перед ссылкой "Подробнее"
        const link = card.querySelector('a.button');
        if (link) {
            link.parentNode.insertBefore(singleBtn, link);
        }
    }

    // Обновляем счётчик при загрузке
    updateCount();

    // Обработчик общей кнопки
    toggleButton.addEventListener('click', function (event) {
        event.preventDefault();
        toggleAllDescriptions();
    });

    // Пересчитываем счётчик при изменении размера окна
    window.addEventListener('resize', updateCount);
})();