<?php
$this->title = 'Маршруты';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="inner-hero">
    <div class="eyebrow">МАРШРУТЫ ДЛЯ ВДОХНОВЕНИЯ</div>
    <h1>Найдите дорогу<br><em>к новым впечатлениям</em></h1>
    <p>Тихие озёра, сосновые леса и открытые луга. Выберите маршрут по настроению и наслаждайтесь дорогой.</p>
    <div class="inner-hero-photo"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo12.jpg" alt="Фото страницы routes" class="inner-page-photo"></div>
</section>
<section class="inner-section">
    <div class="section-heading"><div><div class="eyebrow">ТРИ ИДЕИ ДЛЯ ПРОГУЛКИ</div><h2>Куда приведёт <em>дорога?</em></h2></div><p>Расстояние и сложность помогут выбрать комфортный темп поездки.</p></div>
    <div class="row inner-card-row">
        <div class="col-md-4"><article class="detail-card"><div class="photo-placeholder"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo13.jpg" alt="Фото routes 1" class="detail-photo"></div><div class="detail-card-body"><span class="detail-kicker">12 КМ · ЛЁГКИЙ</span><h3>Тропа у озера</h3><p>Тихая вода, свежий воздух и остановки для красивых кадров. Подойдёт для спокойной прогулки.</p><div class="detail-meta"><strong>≈ 1,5 часа</strong><span>Для начинающих</span></div></div></article></div>
        <div class="col-md-4"><article class="detail-card"><div class="photo-placeholder"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo14.jpg" alt="Фото routes 2" class="detail-photo"></div><div class="detail-card-body"><span class="detail-kicker">24 КМ · СРЕДНИЙ</span><h3>Сосновый круг</h3><p>Тенистые дорожки, аромат хвои и приятная прохлада даже в тёплый день.</p><div class="detail-meta"><strong>≈ 2,5 часа</strong><span>Для любителей леса</span></div></div></article></div>
        <div class="col-md-4"><article class="detail-card"><div class="photo-placeholder"><img src="<?= Yii::$app->request->baseUrl ?>/images/photo15.jpg" alt="Фото routes 3" class="detail-photo"></div><div class="detail-card-body"><span class="detail-kicker">18 КМ · ЛЁГКИЙ</span><h3>Зелёные луга</h3><p>Открытые пейзажи, мягкие подъёмы и простор вокруг — маршрут для перезагрузки.</p><div class="detail-meta"><strong>≈ 2 часа</strong><span>Для неспешной поездки</span></div></div></article></div>
    </div>
    <div class="inner-callout"><div><h3>Хотите подобрать маршрут под себя?</h3><p>Напишите нам — подскажем, с чего лучше начать.</p></div><a class="btn btn-eco" href="<?= Yii::$app->urlManager->createUrl(['/site/contact']) ?>">Обсудить поездку <span>↗</span></a></div>
</section>
