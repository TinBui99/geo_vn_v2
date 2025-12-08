<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:42 AM
 */

namespace common\models;

class District extends BaseGeoModel
{
    public $province_code;
    public $wards;

    public function rules()
    {
        return array_merge(parent::rules(), [
            [['province_code'], 'integer'],
            [['ward'], 'safe'],
        ]);
    }

    public static function fetchAll($params = [])
    {
        $apiClient = \Yii::$app->provinceApiClient;
        $provinceCode = $params['province_code'] ?? null;
        $depth = $params['depth'] ?? 1;
        if (!$provinceCode) {
            throw new \yii\base\InvalidArgumentException('Province code is required.');
        }
        $data = $apiClient->getDistricts($provinceCode, $depth);
        return array_map(function ($item) {
            $district = new self();
            $district->setAttributes($item);
            return $district;
        }, $data);
    }

    public static function fetchOne($code, $params = [])
    {
        // API không hỗ trợ lấy chi tiết district riêng, lấy qua province
        $provinceCode = $params['province_code'] ?? null;
        if (!$provinceCode) {
            throw new \yii\base\InvalidArgumentException('Province code is required.');
        }
        $districts = self::fetchAll(['province_code' => $provinceCode, 'depth' => $params['depth'] ?? 1]);
        foreach ($districts as $district) {
            if ($district->code == $code) {
                return $district;
            }
        }
        return null;
    }
}