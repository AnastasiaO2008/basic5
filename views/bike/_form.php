<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Bike */

$types = isset($types) && is_array($types) ? $types : [];
$statuses = isset($statuses) && is_array($statuses) ? $statuses : [];
?>

<div class="bike-form admin-form-card">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput([
        'maxlength' => true,
        'placeholder' => 'Например, Urban Leaf',
    ])->label('Название велосипеда') ?>

    <?= $form->field($model, 'type_id')->dropDownList(
        $types,
        ['prompt' => 'Выберите тип', 'class' => 'form-control']
    )->label('Тип электровелосипеда') ?>

    <?= $form->field($model, 'status_id')->dropDownList(
        $statuses,
        ['prompt' => 'Выберите статус', 'class' => 'form-control']
    )->label('Статус велосипеда') ?>

    <?= $form->field($model, 'image')->textInput([
        'maxlength' => true,
        'placeholder' => 'Например, images/bike.jpg',
    ])->label('Изображение (путь или имя файла)') ?>

    <div class="form-actions">
        <?= Html::submitButton('Сохранить велосипед', ['class' => 'btn btn-eco']) ?>
        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-light']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
