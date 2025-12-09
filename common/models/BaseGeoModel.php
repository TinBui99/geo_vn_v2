<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:42 AM
 */

namespace common\models;

use yii\base\Model;
class BaseGeoModel extends Model
{
    public $name;
    public $code;
    public $codename;
    public $division_type;

    public function rules()
    {
        return [
            [['name', 'code', 'codename', 'division_type'], 'safe'],
        ];
    }
}