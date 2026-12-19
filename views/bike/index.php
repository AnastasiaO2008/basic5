<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\BikeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Электровелосипеды';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('+ Добавить электровелосипед', ['create'], ['class' => 'btn btn-eco']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            [
                'attribute' => 'type_id',
                'label' => 'Тип',
                'value' => function ($model) { return $model->type ? $model->type->type : $model->type_id; },
            ],
            [
                'attribute' => 'status_id',
                'label' => 'Статус',
                'value' => function ($model) { return $model->status ? $model->status->status : $model->status_id; },
            ],
            [
                'attribute' => 'image',
                'label' => 'Изображение',
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
