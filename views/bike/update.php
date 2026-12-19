<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Bike */

$this->title = 'Редактировать: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Электровелосипеды', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="bike-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'types' => $types ?? [],
        'statuses' => $statuses ?? [],
    ]) ?>

</div>
