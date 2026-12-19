<?php
$this->title = 'О нас';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="inner-hero">
    <div class="eyebrow">БЛИЖЕ К ПРИРОДЕ. ЛЕГЧЕ В ПУТИ.</div>
    <h1>Мы — <em>EcoRide</em></h1>
    <p>Помогаем открывать новые места на электровелосипеде: свободно, комфортно и с заботой о природе.</p>
    <div class="inner-hero-photo"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo17.jpg" alt="Фото страницы about" class="inner-page-photo"></div>
</section>
<section class="inner-section about-content">
    <div class="section-heading"><div><div class="eyebrow">НАША ИДЕЯ</div><h2>Больше впечатлений.<br><em>Меньше спешки.</em></h2></div><p>EcoRide — пространство для тех, кто любит движение, свежий воздух и возможность увидеть привычные места по-новому.</p></div>
    <div class="about-columns">
        <article><span>01 / СВОБОДА</span><h3>Выбирайте свой темп</h3><p>Электроподдержка помогает легче преодолевать подъёмы и сохранять силы для впечатлений.</p></article>
        <article><span>02 / ПРИРОДА</span><h3>Открывайте новое</h3><p>Лесные дорожки, озёрные берега и зелёные маршруты становятся доступнее для прогулок.</p></article>
        <article><span>03 / ЗАБОТА</span><h3>Двигайтесь осознанно</h3><p>Мы поддерживаем формат отдыха, который помогает наслаждаться окружающим миром и бережнее относиться к нему.</p></article>
    </div>
    <div class="inner-callout"><div><h3>Давайте знакомиться ближе</h3><p>Мы поможем выбрать велосипед и маршрут для вашей следующей поездки.</p></div><a class="btn btn-eco" href="<?= Yii::$app->urlManager->createUrl(['/site/contact']) ?>">Связаться с нами <span>↗</span></a></div>
</section>
