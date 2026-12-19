<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Аренда №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Аренды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="rental-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы действительно хотите удалить эту аренду?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id:integer:Номер аренды',
            [
                'label' => 'Пользователь',
                'value' => $model->user ? $model->user->email : '—',
            ],
            [
                'label' => 'Электровелосипед',
                'value' => $model->bike ? $model->bike->name : '—',
            ],
            'start_time:datetime:Начало аренды',
            'end_time:datetime:Окончание аренды',
            [
                'label' => 'Статус аренды',
                'value' => $model->status ? $model->status->status : '—',
            ],
        ],
    ]) ?>
</div>
