<?php
namespace common\components;

use yii\base\Component;

abstract class ApiClient extends Component
{
    public $baseUrl;
    const DEFAULT_DEPTH = 1;
    const SHOW_DISTRICTS_DEPTH = 2;
    const SHOW_WARDS_DEPTH = 3;

    public function init()
    {
        parent::init();
        if (empty($this->baseUrl)) {
            throw new \yii\base\InvalidConfigException('baseUrl must be set.');
        }
    }

    protected function get($endpoint, $params = [])
    {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/') . ($params ? '?' . http_build_query($params) : '');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new \yii\base\Exception('API request failed: ' . $error);
        }

        return json_decode($response, true);
    }

    protected function post($endpoint, $data)
    {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new \yii\base\Exception('API request failed: ' . $error);
        }

        return json_decode($response, true);
    }
}