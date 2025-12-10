<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:43 AM
 */

namespace backend\controllers;

use common\components\ApiClient;
use common\models\Province;
use common\models\District;
use yii\web\Controller;
use yii\filters\AccessControl;
use common\repositories\ProvinceRepository;
use common\repositories\DistrictRepository;
use common\repositories\WardRepository;

class ProvinceController extends Controller
{
    protected $provinceRepository;
    protected $wardRepository;
    protected $districtRepository;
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

    public function __construct($id, $module,
        ProvinceRepository $provinceRepository,
        DistrictRepository $districtRepository,
        WardRepository $wardRepository,
        $config = [])
    {
        $this->provinceRepository = $provinceRepository;
        $this->districtRepository = $districtRepository;
        $this->wardRepository = $wardRepository;
        parent::__construct($id, $module, $config = []);
    }

    public function actionIndex()
    {
//        $provinces = Province::fetchAll(['depth' => 2]);
        $provinces = $this->provinceRepository->getDistrictsOfAllProvinces(['depth' => ApiClient::SHOW_DISTRICTS_DEPTH]);
        return $this->render('index', ['provinces' => $provinces]);
    }

    public function actionView($code)
    {
//        $province = Province::fetchOne($code, ['depth' => 2]);
        $province = $this->provinceRepository->getOne($code, ['depth' => ApiClient::SHOW_WARDS_DEPTH]);
        return $this->render('view', ['province' => $province]);
    }

    public function actionDistricts($provinceCode)
    {
        $districts = District::fetchAll(['province_code' => $provinceCode, 'depth' => 2]);
        return $this->render('districts', ['districts' => $districts]);
    }
}