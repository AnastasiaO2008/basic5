<?php

use yii\helpers\Html;

$this->title = 'Создать аренду';
$this->params['breadcrumbs'][] = ['label' => 'Аренды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'bikes' => $bikes,
        'statuses' => $statuses,
        'users' => $users,
    ]) ?>
</div>
