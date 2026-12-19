<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model app\models\ContactForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\captcha\Captcha;

$this->title = 'Связаться с EcoRide';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-contact">
    <div class="eyebrow">МЫ НА СВЯЗИ</div>
    <h1>Планируете прогулку?</h1>
    <p class="contact-intro">Напишите нам — поможем выбрать электровелосипед, подскажем маршрут и ответим на вопросы об аренде.</p>

    <?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?>
        <div class="alert alert-success">Спасибо за сообщение! Мы получили вашу заявку и скоро свяжемся с вами.</div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-7">
                <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>
                    <?= $form->field($model, 'name')->textInput(['autofocus' => true, 'placeholder' => 'Как к вам обращаться'])->label('Ваше имя') ?>
                    <?= $form->field($model, 'email')->textInput(['placeholder' => 'name@example.com'])->label('Электронная почта') ?>
                    <?= $form->field($model, 'subject')->textInput(['placeholder' => 'Например, аренда на выходные'])->label('Тема сообщения') ?>
                    <?= $form->field($model, 'body')->textarea(['rows' => 6, 'placeholder' => 'Расскажите, какая прогулка вас интересует...'])->label('Сообщение') ?>
                    <?= $form->field($model, 'verifyCode')->widget(Captcha::className(), [
                        'template' => '<div class="row"><div class="col-lg-3">{image}</div><div class="col-lg-6">{input}</div></div>',
                    ])->label('Проверочный код') ?>
                    <div class="form-group"><?= Html::submitButton('Отправить сообщение ↗', ['class' => 'btn btn-primary', 'name' => 'contact-button']) ?></div>
                <?php ActiveForm::end(); ?>
            </div>
            <div class="col-lg-4 offset-lg-1 contact-aside">
                <h3>EcoRide</h3>
                <p>Ближе к природе. Легче в пути.</p>
                <div class="contact-detail"><strong>Аренда</strong><span>Поможем подобрать велосипед и время прогулки.</span></div>
                <div class="contact-detail"><strong>Маршруты</strong><span>Подскажем идеи для поездки на свежем воздухе.</span></div>
                <div class="contact-detail"><strong>Ответим на вопросы</strong><span>Оставьте сообщение в форме — мы свяжемся с вами.</span></div>
            </div>
        </div>
    <?php endif; ?>
</div>
