<?php
$this->title = 'Аренда электровелосипедов';
?>
<div class="site-index">
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-line"></span> ПУТЕШЕСТВУЙТЕ ЧУТЬ ДАЛЬШЕ</div>
                <h1>Свобода движения.<br><em>Ближе к природе.</em></h1>
                <p class="hero-lead">Откройте тихие лесные тропы, озёрные берега и новые места. Электровелосипед поможет наслаждаться дорогой в своём ритме.</p>
                <div class="hero-actions"><a class="btn btn-eco" href="#bikes">Выбрать велосипед <span>↗</span></a><a class="hero-secondary" href="#routes"><span class="play-icon">▶</span> Найти свой маршрут</a></div>
                <div class="hero-note"><span class="note-stars">★★★★★</span><span>Новые впечатления начинаются здесь</span></div>
            </div>
            <div class="hero-visual">
            <img class="hero-photo" src="<?= Yii::$app->request->baseUrl ?>/images/photo1.jpg" alt="Электровелосипед на природе">
    <div class="photo-tag">
        Время на свежем воздухе
    </div>
    <div class="hero-stamp">
        <strong>100%</strong>
        <span>удовольствия<br>от маршрута</span>
    </div>
</div>
        </div>
        <div class="container hero-bottom"><span>ПРИРОДА ЗОВЁТ — ОТВЕЧАЙТЕ НА ЕЁ ЗОВ</span><span class="scroll-cue">Листайте, чтобы вдохновиться <b>↓</b></span></div>
    </section>
    <section class="section-block" id="bikes"><div class="container">
        <div class="section-heading"><div><div class="eyebrow">ВАШ ВЕРНЫЙ СПУТНИК</div><h2>Выберите свой <em>электровелосипед</em></h2></div><p>Подобрали модели для неспешных прогулок, лесных троп и долгих путешествий.</p></div>
        <div class="row bike-row">
            <div class="col-md-4"><a class="bike-card-link" href="<?= Yii::$app->urlManager->createUrl(['/site/bikes']) ?>"><article class="bike-card"><div class="bike-image"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo2.jpg" alt="Urban Leaf" loading="lazy"><span class="bike-type">ГОРОД И ПАРК</span></div><div class="bike-info"><div class="bike-title"><h3>Urban Leaf</h3><span class="bike-range">до 60 км</span></div><p>Комфортная посадка для парков, набережных и ровных дорожек.</p><div class="bike-bottom"><strong>15 € <small>/ 2 часа</small></strong><span class="bike-more">Подробнее <b>↗</b></span></div></div></article></a></div>
            <div class="col-md-4"><a class="bike-card-link" href="<?= Yii::$app->urlManager->createUrl(['/site/bikes']) ?>"><article class="bike-card featured-bike"><div class="bike-image"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo3.jpg" alt="Urban Leaf" loading="lazy"><span class="bike-type">ЛЕСНЫЕ ТРОПЫ</span><span class="popular-label">ПОПУЛЯРНЫЙ</span></div><div class="bike-info"><div class="bike-title"><h3>Forest Pro</h3><span class="bike-range">до 80 км</span></div><p>Уверенно чувствует себя на грунтовых дорогах и подъёмах.</p><div class="bike-bottom"><strong>22 € <small>/ 2 часа</small></strong><span class="bike-more">Подробнее <b>↗</b></span></div></div></article></a></div>
            <div class="col-md-4"><a class="bike-card-link" href="<?= Yii::$app->urlManager->createUrl(['/site/bikes']) ?>"><article class="bike-card"><div class="bike-image"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo4.jpg" alt="Urban Leaf" loading="lazy"><span class="bike-type">ДОЛГИЕ ПОЕЗДКИ</span></div><div class="bike-info"><div class="bike-title"><h3>Wayfarer</h3><span class="bike-range">до 75 км</span></div><p>Для тех, кто хочет уехать подальше и увидеть больше.</p><div class="bike-bottom"><strong>19 € <small>/ 2 часа</small></strong><span class="bike-more">Подробнее <b>↗</b></span></div></div></article></a></div>
        </div>
    </div></section>
    <section class="routes-section" id="routes"><div class="container">
        <div class="section-heading routes-heading"><div><div class="eyebrow">МАРШРУТЫ ДЛЯ ВДОХНОВЕНИЯ</div><h2>Куда приведёт <em>дорога?</em></h2></div><p>Выбирайте настроение, а мы поможем подготовиться к прогулке.</p></div>
        <div class="row route-row">
            <div class="col-md-4"><a class="route-card" href="<?= Yii::$app->urlManager->createUrl(['/site/routes']) ?>"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo5.jpg" alt="Живописная тропа у озера" loading="lazy"><div class="route-overlay"><span>12 КМ · ЛЁГКИЙ</span><h3>Тропа у озера</h3><p>Тихая вода, свежий воздух и остановки для красивых кадров.</p></div><b class="route-arrow">↗</b></a></div>
            <div class="col-md-4"><a class="route-card" href="<?= Yii::$app->urlManager->createUrl(['/site/routes']) ?>"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo6.jpg" alt="Дорога среди сосен" loading="lazy"><div class="route-overlay"><span>24 КМ · СРЕДНИЙ</span><h3>Сосновый круг</h3><p>Тенистые дорожки и приятная прохлада даже в тёплый день.</p></div><b class="route-arrow">↗</b></a></div>
            <div class="col-md-4"><a class="route-card" href="<?= Yii::$app->urlManager->createUrl(['/site/routes']) ?>"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo7.jpg" alt="Зелёный лесной маршрут" loading="lazy"><div class="route-overlay"><span>18 КМ · ЛЁГКИЙ</span><h3>Зелёные луга</h3><p>Открытые пейзажи, мягкие подъёмы и простор вокруг.</p></div><b class="route-arrow">↗</b></a></div>
        </div>
    </div></section>
    <section class="how-section" id="how-it-works"><div class="container how-layout">
        <div class="how-copy"><div class="eyebrow">ВСЁ ПРОСТО</div><h2>Три шага —<br><em>и вы в пути</em></h2><p>Мы позаботились о простом старте, чтобы вы могли сосредоточиться на самом приятном — прогулке.</p><a class="btn btn-eco" href="<?= Yii::$app->urlManager->createUrl(['/site/contact']) ?>">Забронировать прогулку <span>↗</span></a></div>
        <div class="steps">
            <div class="step"><span>01</span><div><h3>Выберите велосипед</h3><p>Подберите модель под маршрут и желаемую продолжительность поездки.</p></div><b>↗</b></div>
            <div class="step"><span>02</span><div><h3>Свяжитесь с нами</h3><p>Уточним свободное время, детали аренды и ответим на вопросы.</p></div><b>↗</b></div>
            <div class="step"><span>03</span><div><h3>Отправляйтесь навстречу природе</h3><p>Получите заряженный велосипед и наслаждайтесь дорогой.</p></div><b>↗</b></div>
        </div>
    </div></section>
</div>
