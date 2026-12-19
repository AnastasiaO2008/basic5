<?php
$this->title = 'Как арендовать';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="inner-hero">
    <div class="eyebrow">ВСЁ ПРОСТО И ПОНЯТНО</div>
    <h1>Три шага —<br><em>и вы в пути</em></h1>
    <p>Мы сделали аренду простой, чтобы вы могли сосредоточиться на прогулке, природе и новых впечатлениях.</p>
    <div class="inner-hero-photo"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo16.jpg" alt="Фото страницы rent" class="inner-page-photo"></div>
</section>
<section class="inner-section">
    <div class="section-heading"><div><div class="eyebrow">КАК ЭТО РАБОТАЕТ</div><h2>Начать проще, <em>чем кажется</em></h2></div><p>Всё, что нужно для первой поездки, — выбрать велосипед и связаться с нами.</p></div>
    <div class="rent-steps">
        <article class="rent-step"><span>01</span><div><h3>Выберите велосипед</h3><p>Посмотрите модели в каталоге и подберите вариант под маршрут, расстояние и желаемую продолжительность прогулки.</p></div><b>↗</b></article>
        <article class="rent-step"><span>02</span><div><h3>Оставьте заявку</h3><p>Напишите нам через страницу контактов. Мы уточним свободное время, длительность аренды и детали поездки.</p></div><b>↗</b></article>
        <article class="rent-step"><span>03</span><div><h3>Получите велосипед и отправляйтесь в путь</h3><p>Встретьтесь с нами в согласованное время, получите подготовленный велосипед и наслаждайтесь маршрутом.</p></div><b>↗</b></article>
    </div>
    <div class="inner-callout"><div><h3>Готовы к своей следующей прогулке?</h3><p>Свяжитесь с нами, чтобы обсудить детали аренды.</p></div><a class="btn btn-eco" href="<?= Yii::$app->urlManager->createUrl(['/site/contact']) ?>">Оставить заявку <span>↗</span></a></div>
</section>
