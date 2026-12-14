<?php
require_once __DIR__ . '/../config.php';

$stmt = $pdo->query('SELECT id, title, content, created_at, sport FROM news ORDER BY id DESC');
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getNewsStats(array $news): array {
    $count = count($news);
    $totalLength = 0;
    foreach ($news as $item) {
        $totalLength += mb_strlen($item['title'], 'UTF-8');
    }
    $avgLength = $count > 0 ? round($totalLength / $count, 1) : 0;
    return [
        'count' => $count,
        'avgTitleLength' => $avgLength
    ];
}

function getSportStats(array $news): array {
    $allSports = ['Футбол', 'Волейбол', 'Шахматы'];
    $stats = [];
    foreach ($allSports as $sport) {
        $stats[$sport] = 0;
    }
    foreach ($news as $item) {
        if (isset($stats[$item['sport']])) {
            $stats[$item['sport']]++;
        }
    }
    return $stats;
}