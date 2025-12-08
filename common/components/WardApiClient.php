<?php
namespace common\components;

use yii\base\InvalidArgumentException;

class WardApiClient extends ApiClient
{
    public $baseUrl = 'https://vietnamlabs.com/api/vietnamprovince';

    public function getWards()
    {
        return $this->get('/');
    }

    public function getAsCity($city_name, $depth = 1)
    {
        return $this->get("/", ['province' => $city_name]);
    }

    public function getDistricts($provinceCode, $depth = 1)
    {
        $this->restrictDepth($depth);
        return $this->get("/p/{$provinceCode}", ['depth' => $depth])['districts'];
    }
}