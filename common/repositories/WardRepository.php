<?php
/**
 * Created by: TinBT
 * Date: 09/12/2025
 * Time: 11:12 AM
 */
namespace common\repositories;

use common\models\Province;
use Yii;

class WardRepository
{
    protected $api;

    public function __construct()
    {
        $this->api = Yii::$app->wardApiClient;
    }



}
