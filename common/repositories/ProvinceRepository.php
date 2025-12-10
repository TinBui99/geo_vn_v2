<?php
/**
 * Created by: TinBT
 * Date: 09/12/2025
 * Time: 11:12 AM
 */
namespace common\repositories;

use common\components\ApiClient;
use common\models\Province;
use common\models\Ward;
use Yii;
use yii\helpers\VarDumper;

class ProvinceRepository
{
    protected $api;

    public function __construct()
    {
        $this->api = Yii::$app->provinceApiClient;
    }

    public function getDistrictsOfAllProvinces($params = []): array
    {
        $data = $this->api->getDistrictsOfAllProvinces($params['depth']);
        $depth = $params['depth'] ?? ApiClient::DEFAULT_DEPTH;
//        VarDumper::dump($data,10,true);die();
        return array_map(function ($item) {
            $province = new Province();
            $province->setAttributes($item);
            return $province;
        }, $data);
    }

    public function getOne($code, $depth = ApiClient::DEFAULT_DEPTH)
    {
        $data = $this->api->getOneProvince($code, $depth);
        return array_map(function ($item) {
            $province = new Ward();
            $province->setAttributes($item);
            return $province;
        }, $data);
    }
}
