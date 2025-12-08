<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:43 AM
 */

namespace backend\controllers;

use common\models\Province;
use common\models\District;
use yii\web\Controller;
use yii\filters\AccessControl;

class ProvinceController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
//                        'roles' => ['@']
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $provinces = Province::fetchAll(['depth' => 2]);
        return $this->render('index', ['provinces' => $provinces]);
    }

    public function actionView($code)
    {
        $province = Province::fetchOne($code, ['depth' => 2]);
        return $this->render('view', ['province' => $province]);
    }

    public function actionDistricts($provinceCode)
    {
        $districts = District::fetchAll(['province_code' => $provinceCode, 'depth' => 2]);
        return $this->render('districts', ['districts' => $districts]);
    }
}