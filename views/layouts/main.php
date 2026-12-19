
<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;

AppAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>

    <title><?= Html::encode($this->title) ?> | EcoRide</title>

    <meta name="description" content="EcoRide — аренда электровелосипедов для прогулок по красивым эко-тропам.">
    <link rel="preconnect" href="https://images.unsplash.com">

    <?php $this->head() ?>
</head>

<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header class="site-header">
    <?php
    NavBar::begin([
        'brandLabel' => Html::tag(
            'span',

            // Логотип-велосипед
            Html::tag(
                'span',
                Html::tag(
                    'svg',
                    Html::tag('circle', '', [
                        'cx' => 15,
                        'cy' => 45,
                        'r' => 11,
                        'stroke' => '#D7E6CB',
                        'stroke-width' => 3,
                    ]) .
                    Html::tag('circle', '', [
                        'cx' => 49,
                        'cy' => 45,
                        'r' => 11,
                        'stroke' => '#D7E6CB',
                        'stroke-width' => 3,
                    ]) .
                    Html::tag('path', '', [
                        'd' => 'M15 45L27 25L39 45H15L32 45L44 25L49 45',
                        'stroke' => '#D7E6CB',
                        'stroke-width' => 3,
                        'stroke-linecap' => 'round',
                        'stroke-linejoin' => 'round',
                    ]) .
                    Html::tag('path', '', [
                        'd' => 'M24 25H32M40 25H47',
                        'stroke' => '#D7E6CB',
                        'stroke-width' => 3,
                        'stroke-linecap' => 'round',
                    ]) .
                    Html::tag('path', '', [
                        'd' => 'M29 20L34 20',
                        'stroke' => '#D7E6CB',
                        'stroke-width' => 3,
                        'stroke-linecap' => 'round',
                    ]),
                    [
                        'viewBox' => '0 0 64 64',
                        'fill' => 'none',
                        'xmlns' => 'http://www.w3.org/2000/svg',
                    ]
                ),
                [
                    'class' => 'brand-symbol',
                    'aria-hidden' => 'true',
                ]
            ) .

            // Название EcoRide
            Html::tag(
                'span',
                'eco' . Html::tag('span', 'ride', [
                    'class' => 'brand-highlight',
                ]),
                [
                    'class' => 'brand-name',
                ]
            ),

            [
                'class' => 'brand-wrapper',
            ]
        ),

        'brandUrl' => Yii::$app->homeUrl,

        'brandOptions' => [
            'class' => 'navbar-brand d-flex align-items-center',
        ],

        'options' => [
            'class' => 'navbar navbar-expand-lg navbar-light fixed-top ecoride-navbar',
        ],

        'innerContainerOptions' => [
            'class' => 'container',
        ],
    ]);

    $menuItems = [
        ['label' => 'Главная', 'url' => ['/site/index']],
        ['label' => 'Велосипеды', 'url' => ['/site/bikes']],
        ['label' => 'Маршруты', 'url' => ['/site/routes']],
        ['label' => 'Как арендовать', 'url' => ['/site/rent']],
        ['label' => 'О нас', 'url' => ['/site/about']],
        [
            'label' => 'Контакты',
            'url' => ['/site/contact'],
            'linkOptions' => ['class' => 'nav-link nav-cta'],
        ],
    ];

    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Регистрация', 'url' => ['/site/register']];
        $menuItems[] = ['label' => 'Вход', 'url' => ['/site/login']];
    } else {
        $menuItems[] = ['label' => 'Мои заявки', 'url' => ['/rental/index']];

        if (Yii::$app->user->identity->isAdmin()) {
            $menuItems[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
        }

        $menuItems[] = [
            'label' => 'Выход (' . Html::encode(Yii::$app->user->identity->email) . ')',
            'url' => ['/site/logout'],
            'linkOptions' => ['data-method' => 'post'],
        ];
    }

    echo Nav::widget([
        'options' => [
            'class' => 'navbar-nav ml-auto align-items-lg-center',
        ],
        'encodeLabels' => false,
        'items' => $menuItems,
    ]);

    NavBar::end();
    ?>
</header>

<main role="main" class="flex-shrink-0 site-main">

    <?php if (
        Yii::$app->controller->id !== 'site' ||
        Yii::$app->controller->action->id !== 'index'
    ): ?>

        <div class="container inner-page">

            <?php
            $adminControllers = ['admin', 'user', 'bike', 'bike-type', 'bike-status', 'rental', 'rental-status', 'role'];
            $isAdminArea = !Yii::$app->user->isGuest
                && Yii::$app->user->identity->isAdmin()
                && in_array(Yii::$app->controller->id, $adminControllers, true);
            ?>
            <?php if ($isAdminArea): ?>
                <nav class="admin-return-bar" aria-label="Навигация администратора">
                    <span class="admin-return-label">АДМИНИСТРИРОВАНИЕ</span>
                    <?= Html::a('← Главная админ-панели', ['/admin/index'], ['class' => 'admin-return-link']) ?>
                    <span class="admin-return-separator">·</span>
                    <?= Html::a('На сайт ↗', ['/site/index'], ['class' => 'admin-return-link']) ?>
                </nav>
            <?php endif; ?>

            <?= Breadcrumbs::widget([
                'links' => isset($this->params['breadcrumbs'])
                    ? $this->params['breadcrumbs']
                    : [],
            ]) ?>

            <?= Alert::widget() ?>

            <?= $content ?>

        </div>

    <?php else: ?>

        <?= Alert::widget() ?>
        <?= $content ?>

    <?php endif; ?>

</main>

<footer class="site-footer mt-auto">
    <div class="container footer-inner">

        <div class="footer-brand">

            <a class="footer-logo" href="<?= Yii::$app->homeUrl ?>">

                <span class="brand-symbol" aria-hidden="true">
                    <svg viewBox="0 0 64 64"
                         fill="none"
                         xmlns="http://www.w3.org/2000/svg">

                        <circle cx="15" cy="45" r="11"
                                stroke="#D7E6CB"
                                stroke-width="3"/>

                        <circle cx="49" cy="45" r="11"
                                stroke="#D7E6CB"
                                stroke-width="3"/>

                        <path d="M15 45L27 25L39 45H15L32 45L44 25L49 45"
                              stroke="#D7E6CB"
                              stroke-width="3"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                        <path d="M24 25H32M40 25H47"
                              stroke="#D7E6CB"
                              stroke-width="3"
                              stroke-linecap="round"/>

                        <path d="M29 20L34 20"
                              stroke="#D7E6CB"
                              stroke-width="3"
                              stroke-linecap="round"/>

                    </svg>
                </span>

                <span class="brand-name">eco<span>ride</span></span>

            </a>

            <p>Ближе к природе. Легче в пути.</p>

        </div>

        <div class="footer-links">

            <a href="<?= Yii::$app->homeUrl ?>">Главная</a>

            <a href="<?= Yii::$app->urlManager->createUrl(['/site/bikes']) ?>">
                Велосипеды
            </a>

            <a href="<?= Yii::$app->urlManager->createUrl(['/site/routes']) ?>">
                Маршруты
            </a>

            <a href="<?= Yii::$app->urlManager->createUrl(['/site/rent']) ?>">
                Как арендовать
            </a>

            <a href="<?= Yii::$app->urlManager->createUrl(['/site/about']) ?>">
                О нас
            </a>

            <a href="<?= Yii::$app->urlManager->createUrl(['/site/contact']) ?>">
                Контакты
            </a>

        </div>

        <div class="footer-copy">
            &copy; EcoRide <?= date('Y') ?>
            <span>Энергия движения — без лишнего следа.</span>
        </div>

    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>

<?php $this->endPage() ?>
