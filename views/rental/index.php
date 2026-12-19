<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Аренды';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Создать аренду', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'value' => static function ($model) {
                    return $model->user ? $model->user->email : '—';
                },
            ],
            [
                'attribute' => 'bike_id',
                'label' => 'Электровелосипед',
                'value' => static function ($model) {
                    return $model->bike ? $model->bike->name : '—';
                },
            ],
            'start_time',
            'end_time',
            [
                'attribute' => 'status_id',
                'label' => 'Статус',
                'value' => static function ($model) {
                    return $model->status ? $model->status->status : '—';
                },
            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]) ?>
</div>
