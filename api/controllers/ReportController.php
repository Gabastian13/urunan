<?php
namespace api\controllers;

use Yii;
use yii\rest\Controller;
use api\components\JwtHttpBearerAuth;
use yii\filters\AccessControl;

class ReportController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => JwtHttpBearerAuth::class,
        ];
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                ['allow' => true, 'roles' => ['@']],
            ],
        ];
        return $behaviors;
    }

    // GET /report/summary?month=1&year=2025
    public function actionSummary($month = null, $year = null)
    {
        $query = \common\models\Payment::find();
        if ($month) { $query->andWhere(['month' => (int)$month]); }
        if ($year) { $query->andWhere(['year' => (int)$year]); }

        $totalCollected = (float) $query->andWhere(['status' => 'approved'])->sum('amount');
        $unpaidCount = (int) \common\models\Payment::find()->andWhere(['status' => 'pending'])->count();

        return $this->asJson(['totalCollected' => $totalCollected, 'unpaidCount' => $unpaidCount]);
    }
}

