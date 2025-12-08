<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:42 AM
 */

namespace common\models;

use yii\base\Model;

abstract class BaseGeoModel extends Model
{
    public $name;
    public $code;
    public $codename;
    public $division_type;

    public function rules()
    {
        return [
            [['name', 'code', 'codename', 'division_type'], 'safe'],
//            [['code'], 'integer'],
//            [['name', 'codename', 'division_type'], 'string'],
        ];
    }

    abstract public static function fetchAll($params = []);

    abstract public static function fetchOne($code, $params = []);
}