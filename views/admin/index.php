<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
$this->title = 'Панель управления';
$this->params['breadcrumbs'][] = $this->title;

$sections = [
    ['title' => 'Заявки на аренду', 'description' => 'Просмотр и обработка бронирований', 'url' => ['/rental/index'], 'icon' => '↗', 'tone' => 'sage'],
    ['title' => 'Пользователи', 'description' => 'Учётные записи и роли клиентов', 'url' => ['/user/index'], 'icon' => '♙', 'tone' => 'cream'],
    ['title' => 'Электровелосипеды', 'description' => 'Каталог, типы и доступность', 'url' => ['/bike/index'], 'icon' => '⚡', 'tone' => 'sage'],
    ['title' => 'Типы велосипедов', 'description' => 'Справочник типов', 'url' => ['/bike-type/index'], 'icon' => '⌁', 'tone' => 'cream'],
    ['title' => 'Статусы велосипедов', 'description' => 'Состояние и доступность', 'url' => ['/bike-status/index'], 'icon' => '●', 'tone' => 'cream'],
    ['title' => 'Статусы аренды', 'description' => 'Этапы обработки заявок', 'url' => ['/rental-status/index'], 'icon' => '◷', 'tone' => 'cream'],
    ['title' => 'Роли', 'description' => 'Права доступа пользователей', 'url' => ['/role/index'], 'icon' => '◇', 'tone' => 'cream'],
];
?>
<section class="admin-dashboard">
    <div class="admin-welcome">
        <div>
            <div class="admin-eyebrow">ECORIDE · УПРАВЛЕНИЕ</div>
            <h1>Всё под контролем<span>.</span></h1>
            <p>Управляйте прокатом, пользователями и парком электровелосипедов в одном месте.</p>
        </div>
        <div class="admin-welcome-mark" aria-hidden="true">e</div>
    </div>

    <div class="admin-section-heading">
        <div>
            <span class="admin-eyebrow">РАБОЧЕЕ ПРОСТРАНСТВО</span>
            <h2>Разделы панели</h2>
        </div>
        <span class="admin-section-count"><?= count($sections) ?> разделов</span>
    </div>

    <div class="admin-card-grid">
        <?php foreach ($sections as $section): ?>
            <?= Html::a(
                '<span class="admin-card-icon">' . Html::encode($section['icon']) . '</span>' .
                '<span class="admin-card-copy"><strong>' . Html::encode($section['title']) . '</strong>' .
                '<small>' . Html::encode($section['description']) . '</small></span>' .
                '<span class="admin-card-arrow">↗</span>',
                $section['url'],
                ['class' => 'admin-section-card ' . $section['tone']]
            ) ?>
        <?php endforeach; ?>
    </div>

    <div class="admin-dashboard-footer">
        <span>Готовы вернуться к сайту?</span>
        <?= Html::a('Открыть главную страницу сайта ↗', ['/site/index'], ['class' => 'admin-public-link']) ?>
    </div>
</section>
