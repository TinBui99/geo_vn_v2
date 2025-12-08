<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:42 AM
 */

namespace common\models;

use yii\helpers\VarDumper;

class Ward extends BaseGeoModel
{
    public $province;
    public $id;
    public $wards; // các xã phường tương ứng với province

    public function rules()
    {
        return array_merge(parent::rules(), [
            [['province', 'id', 'wards'], 'safe'],
        ]);
    }

    public static function fetchAll($params = [])
    {
        $apiClient = \Yii::$app->wardApiClient;
        $data = $apiClient->getWards();
        return array_map(function ($item) {
            $ward = new self();
            $ward->setAttributes([
                'province' => $item['province'],
                'id' => $item['id'],
                'wards' => $item['wards'],
            ]);
            return $ward;
        }, $data['data']);
    }

    public static function fetchOne($city_name, $params = [])
    {
        $apiClient = \Yii::$app->wardApiClient;
        $data = $apiClient->getAsCity($city_name);

        try{
            $result = array_map(function ($item) {
                $ward = new self();
                $ward->setAttributes([
//                'province' => $item['province'],
                    'id' => $item['id'],
                    'wards' => $item['wards'],
                ]);
                return $ward;
            }, $data['data']);


        } catch (\Exception $e) {
//            var_dump(1);die();
//            VarDumper::dump($e->getMessage(),10,true);
        }

//        VarDumper::dump($result,10,true);die();
        return array_map(function ($item) {
            $ward = new self();
            $ward->setAttributes([
//                'province' => $item['province'],
                'id' => $item['id'],
                'wards' => $item['wards'],
            ]);
            return $ward;
        }, $data['data']);
    }
}