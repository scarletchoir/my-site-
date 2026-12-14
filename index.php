<?php 
require __DIR__ . '/includes/header.php'; 
require __DIR__ . '/includes/news-data.php';

// Получаем статистику
$stats = getNewsStats($news);
$sportStats = getSportStats($news);

// Берём 3 последние новости (по id DESC)
$latestNews = array_slice(array_reverse($news), 0, 3);
?>

<section class="hero">
    <h1>Спортивные новости колледжа</h1>
    <p>Футбол, волейбол, шахматы и другие события из жизни нашего колледжа.</p>
    <a class="button" href="/catalog.php">Открыть каталог новостей</a>
</section>

<h2>Последние обновления</h2>

<div class="grid">
    <?php foreach ($latestNews as $item): ?>
        <article class="card">
            <h2><?= htmlspecialchars($item['title']) ?></h2>
            <p class="meta"><?= htmlspecialchars($item['created_at']) ?></p>
            <p><span class="tag"><?= htmlspecialchars($item['sport']) ?></span></p>
            <p><?= htmlspecialchars($item['content']) ?></p>
            <a class="button" href="/detail.php?id=<?= (int) $item['id'] ?>">Подробнее</a>
        </article>
    <?php endforeach; ?>
</div>

<h2>Статистика</h2>
<p>Всего новостей: <strong><?= $stats['count'] ?></strong></p>
<p>Средняя длина заголовка: <strong><?= $stats['avgTitleLength'] ?></strong> символов</p>

<h2>Новости по видам спорта</h2>
<ul>
    <?php foreach ($sportStats as $sport => $count): ?>
        <li><strong><?= htmlspecialchars($sport) ?></strong>: <?= $count ?> новостей</li>
    <?php endforeach; ?>
</ul>

<h2>О проекте</h2>
<p>«Пульс колледжа» — учебный сайт спортивных новостей. Все имена и записи вымышлены.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>