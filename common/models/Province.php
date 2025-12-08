<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:42 AM
 */

namespace common\models;

use yii\helpers\VarDumper;

class Province extends BaseGeoModel
{
    public $phone_code;
    public $districts;

    public function rules()
    {
        return array_merge(parent::rules(), [
            [['phone_code'], 'integer'],
            [['districts'], 'safe'],
        ]);
    }

    public static function fetchAll($params = [])
    {
        $apiClient = \Yii::$app->provinceApiClient;
        $depth = $params['depth'] ?? 1;
        $data = $apiClient->getProvinces($depth);
//        VarDumper::dump($data,10,true);die();
        return array_map(function ($item) {
            $province = new self();
            $province->setAttributes($item);
            return $province;
        }, $data);
    }

    public static function fetchOne($code, $params = [])
    {
        $apiClient = \Yii::$app->provinceApiClient;
        $depth = $params['depth'] ?? 1;
        $data = $apiClient->getProvince($code, $depth);
        $province = new self();
        $province->setAttributes($data);
        return $province;
    }
}