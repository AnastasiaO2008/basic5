<?php

namespace app\controllers;

use Yii;
use app\models\Bike;
use app\models\Rental;
use app\models\RentalSearch;
use app\models\RentalStatus;
use app\models\User;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class RentalController extends Controller
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ]);
    }

    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->checkOwner($model);
        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new Rental();

        if ($model->load(Yii::$app->request->post())) {
            // Нельзя подменить владельца заявки через POST.
            if (!Yii::$app->user->identity->isAdmin()) {
                $model->user_id = Yii::$app->user->id;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Заявка на аренду успешно создана.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', $this->formData($model));
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkOwner($model);
        $originalUserId = $model->user_id;

        if ($model->load(Yii::$app->request->post())) {
            if (!Yii::$app->user->identity->isAdmin()) {
                $model->user_id = $originalUserId;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Заявка успешно обновлена.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', $this->formData($model));
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkOwner($model);
        $model->delete();
        Yii::$app->session->setFlash('success', 'Заявка удалена.');
        return $this->redirect(['index']);
    }

    private function checkOwner(Rental $model)
    {
        $user = Yii::$app->user->identity;
        if (!$user->isAdmin() && (int)$model->user_id !== (int)$user->id) {
            throw new ForbiddenHttpException('Вы не можете просматривать или изменять чужую заявку.');
        }
    }

    private function formData($model)
    {
        return [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->orderBy(['id' => SORT_ASC])->all(), 'id', 'status'),
            'users' => ArrayHelper::map(User::find()->orderBy(['email' => SORT_ASC])->all(), 'id', 'email'),
        ];
    }

    protected function findModel($id)
    {
        if (($model = Rental::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Запрошенная аренда не найдена.');
    }
}
