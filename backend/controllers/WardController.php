<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:43 AM
 */

namespace backend\controllers;

use common\helpers\FixedData;
use common\models\Ward;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class WardController extends Controller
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

    /**
     * Danh sách tất cả phường/xã/đặc khu tại VN
     */
    public function actionIndex()
    {
        $cities = FixedData::CITIES_AFTER_MERGED;
        $ward_arr = Ward::fetchAll();
        return $this->render('index', [
            'ward_arr' => $ward_arr,
            'cities' => $cities
        ]);
    }

    public function actionGetAsCity()
    {
        // Kiểm tra CSRF token
//        var_dump(Yii::$app->request->validateCsrfToken());die();
        if (!Yii::$app->request->isPost || !Yii::$app->request->validateCsrfToken()) {
//        if (true) {
            throw new NotFoundHttpException('Invalid CSRF token.');
        }

        if(!empty(Yii::$app->request->post('city_name'))){
            $city_name = Yii::$app->request->post('city_name');
            $cities = FixedData::CITIES_AFTER_MERGED;

            $ward_arr = Ward::fetchOne($city_name);
            return $this->render('index', [
                'ward_arr' => $ward_arr,
                'cities' => $cities
            ]);
        }




    }

    public function actionView($code)
    {
        $ward = Ward::fetchOne($code);
        return $this->render('view', ['ward' => $ward]);
    }
}