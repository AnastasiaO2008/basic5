<?php
$this->title = 'Электровелосипеды';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="inner-hero">
    <div class="eyebrow">ПОДБЕРИТЕ СВОЙ ТЕМП</div>
    <h1>Электровелосипеды<br><em>для ваших маршрутов</em></h1>
    <p>В линейке EcoRide есть комфортные модели для городских прогулок, лесных дорожек и поездок на целый день.</p>
    <div class="inner-hero-photo"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo8.jpg" alt="Фото страницы bikes" class="inner-page-photo"></div>
</section>
<section class="inner-section">
    <div class="section-heading"><div><div class="eyebrow">КОЛЛЕКЦИЯ ECORIDE</div><h2>Выберите своего <em>спутника</em></h2></div><p>У каждой модели свой характер — выберите ту, которая подходит вашему плану.</p></div>
    <div class="row inner-card-row">
        <div class="col-md-4"><article class="detail-card"><div class="photo-placeholder"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo9.jpg" alt="Фото bikes 1" class="detail-photo"></div><div class="detail-card-body"><span class="detail-kicker">ГОРОД И ПАРК</span><h3>Urban Leaf</h3><p>Комфортная посадка и плавная поддержка для парков, набережных и ровных дорожек.</p><div class="detail-meta"><strong>15 € <small>/ 2 часа</small></strong><span>Запас хода до 60 км</span></div></div></article></div>
        <div class="col-md-4"><article class="detail-card"><div class="photo-placeholder"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo10.jpg" alt="Фото bikes 2" class="detail-photo"></div><div class="detail-card-body"><span class="detail-kicker">ЛЕСНЫЕ ТРОПЫ · ПОПУЛЯРНЫЙ</span><h3>Forest Pro</h3><p>Уверенно чувствует себя на грунтовых дорогах и помогает преодолевать подъёмы.</p><div class="detail-meta"><strong>22 € <small>/ 2 часа</small></strong><span>Запас хода до 80 км</span></div></div></article></div>
        <div class="col-md-4"><article class="detail-card"><div class="photo-placeholder"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo11.jpg" alt="Фото bikes 3" class="detail-photo"></div><div class="detail-card-body"><span class="detail-kicker">ДОЛГИЕ ПОЕЗДКИ</span><h3>Wayfarer</h3><p>Для тех, кто хочет уехать подальше, увидеть больше и провести день на природе.</p><div class="detail-meta"><strong>19 € <small>/ 2 часа</small></strong><span>Запас хода до 75 км</span></div></div></article></div>
    </div>
    <div class="inner-callout"><div><h3>Не знаете, какую модель выбрать?</h3><p>Расскажите, куда хотите отправиться, и мы поможем определиться.</p></div><a class="btn btn-eco" href="<?= Yii::$app->urlManager->createUrl(['/site/contact']) ?>">Задать вопрос <span>↗</span></a></div>
</section>
