<?php

use yii\helpers\Html;

$this->title = 'Изменить аренду №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Аренды', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Аренда №' . $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Изменить';
?>
<div class="rental-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'bikes' => $bikes,
        'statuses' => $statuses,
        'users' => $users,
    ]) ?>
</div>
