<?php
namespace api\controllers;

use Yii;
use yii\rest\ActiveController;
use api\components\JwtHttpBearerAuth;
use yii\filters\AccessControl;

class PaymentController extends ActiveController
{
    public $modelClass = 'common\\models\\Payment';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // JWT auth
        $behaviors['authenticator'] = [
            'class' => JwtHttpBearerAuth::class,
        ];

        // Simple access control: authenticated users only
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                ['allow' => true, 'roles' => ['@']],
            ],
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        // Customize index to show only own payments for residents
        $actions['index']['prepareDataProvider'] = function ($action) {
            $modelClass = $this->modelClass;
            $query = $modelClass::find();
            $user = Yii::$app->user->identity;
            if ($user && $user->role === 'resident') {
                $query->andWhere(['user_id' => $user->id]);
            }
            return new \yii\data\ActiveDataProvider(['query' => $query]);
        };
        return $actions;
    }
}

