<?php
namespace common\components;

use yii\base\InvalidArgumentException;

class ProvinceApiClient extends ApiClient
{
    public $baseUrl = 'https://provinces.open-api.vn/api/';

    public function getDistrictsOfAllProvinces($depth = 1)
    {
        $this->restrictDepth($depth);
        return $this->get('/', ['depth' => $depth]);
    }

    public function getOneProvince($code, $depth = 1)
    {
        $this->restrictDepth($depth);
        return $this->get("/p/{$code}", ['depth' => $depth]);
    }

    public function getDistricts($provinceCode, $depth = 1)
    {
        $this->restrictDepth($depth);
        return $this->get("/p/{$provinceCode}", ['depth' => $depth])['districts'];
    }

    protected function restrictDepth($depth)
    {
        if ($depth === 3) {
            throw new InvalidArgumentException('Depth value of 3 is not allowed.');
        }
    }
}