<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;
use app\models\Role;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /** Каталог электровелосипедов. */
    public function actionBikes()
    {
        return $this->render('bikes');
    }

    /** Каталог маршрутов. */
    public function actionRoutes()
    {
        return $this->render('routes');
    }

    /** Информация об аренде. */
    public function actionRent()
    {
        return $this->render('rent');
    }

    /** Информация о проекте EcoRide. */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', ['model' => $model]);
    }

    /** Регистрация нового клиента. */
    public function actionRegister()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new User();

        if ($model->load(Yii::$app->request->post())) {
            // Роль клиента определяется по названию в существующем справочнике.
            // Это сохраняет текущие ID ролей и не требует пересоздания базы.
            $clientRole = null;
            foreach (Role::find()->all() as $role) {
                $name = mb_strtolower(trim((string) $role->name), 'UTF-8');
                if ($name === 'клиент' || $name === 'client') {
                    $clientRole = $role;
                    break;
                }
            }

            if ($clientRole === null) {
                $model->addError('email', 'В справочнике ролей не найдена роль «Клиент».');
            } else {
                $plainPassword = $model->password_hash;
                $model->role_id = $clientRole->id;
                $model->password_hash = Yii::$app->security->generatePasswordHash($plainPassword);

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Регистрация прошла успешно. Теперь войдите в аккаунт.');
                    return $this->redirect(['site/login']);
                }
            }
        }

        return $this->render('register', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

}
