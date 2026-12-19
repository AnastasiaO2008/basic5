<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var array $bikes */
/** @var array $statuses */
/** @var array $users */

$toDateTimeLocal = static function ($value) {
    if (!$value) {
        return '';
    }
    return str_replace(' ', 'T', substr($value, 0, 16));
};
?>

<div class="rental-form">
    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'rental-form-inner'],
    ]); ?>

    <?php if (empty($users)): ?>
        <div class="alert alert-warning">
            В базе пока нет пользователей. Сначала добавьте пользователя в разделе «Пользователи».
        </div>
    <?php endif; ?>

    <?php if (empty($bikes)): ?>
        <div class="alert alert-warning">
            В базе пока нет электровелосипедов. Сначала добавьте велосипед в разделе «Электровелосипеды».
        </div>
    <?php endif; ?>

    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()): ?>
        <?= $form->field($model, 'user_id')->dropDownList(
            $users,
            ['prompt' => 'Выберите пользователя', 'class' => 'form-control']
        )->label('Пользователь') ?>
    <?php else: ?>
        <div class="alert alert-info">Заявка будет оформлена на вашу учётную запись.</div>
    <?php endif; ?>

    <?= $form->field($model, 'bike_id')->dropDownList(
        $bikes,
        ['prompt' => 'Выберите электровелосипед', 'class' => 'form-control']
    ) ?>

    <?= $form->field($model, 'status_id')->dropDownList(
        $statuses,
        ['prompt' => 'Выберите статус аренды', 'class' => 'form-control']
    ) ?>

    <?= $form->field($model, 'start_time')->input('datetime-local', [
        'value' => $toDateTimeLocal($model->start_time),
        'class' => 'form-control',
    ]) ?>

    <?= $form->field($model, 'end_time')->input('datetime-local', [
        'value' => $toDateTimeLocal($model->end_time),
        'class' => 'form-control',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
