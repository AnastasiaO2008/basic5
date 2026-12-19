<?php

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-register">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>Создайте аккаунт EcoRide, чтобы оформлять и отслеживать заявки на аренду.</p>

    <?php $form = ActiveForm::begin(['id' => 'register-form']); ?>

    <?= $form->field($model, 'email')->textInput([
        'maxlength' => true,
        'autofocus' => true,
        'placeholder' => 'name@example.com',
    ]) ?>

    <?= $form->field($model, 'password_hash')->passwordInput([
        'maxlength' => true,
        'autocomplete' => 'new-password',
        'placeholder' => 'Не менее 6 символов',
    ])->label('Пароль') ?>

    <?= $form->field($model, 'phone')->textInput([
        'maxlength' => true,
        'placeholder' => '+7 ...',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Зарегистрироваться', [
            'class' => 'btn btn-success',
            'name' => 'register-button',
        ]) ?>
        <?= Html::a('Уже есть аккаунт? Войти', ['/site/login'], ['class' => 'ml-3']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
