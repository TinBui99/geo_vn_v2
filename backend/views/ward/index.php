<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:44 AM
 */
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var $ward_arr array */
/** @var $cities array */

$this->title = 'Danh sách xã/phường thuộc Việt Nam';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile('@web/css/province.css', ['depends' => [\backend\assets\AppAsset::className()]]);

// Register Select2 CSS and JS from CDN
//$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js', ['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJs("
    $(document).ready(function() {
        $('.select2-city').select2({
            placeholder: 'Chọn tỉnh/thành phố',
            allowClear: true,
            width: '100%'
        }).on('change', function() {
            $('#city-form').submit();
        });
    });
");
?>
<style>
    .select2-container {
        width: 33.33% !important; /* 1/3 chiều ngang */
        max-width: 100%;
    }

</style>

<div class="container">
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
        </div>
        <div class="panel-body">
            <?php $form = ActiveForm::begin([
                'method' => 'post',
                'action' => ['get-as-city'],
                'options' => ['class' => 'search-form', 'id' => 'city-form'],
            ]); ?>
            <select name="city_name" class="select2-city">
                <option value="">Chọn tỉnh/thành phố</option>
                <?php foreach ($cities as $city): ?>
                    <option value="<?= Html::encode($city['name']) ?>" <?= Yii::$app->request->post('city_name') == $city['name'] ? 'selected' : '' ?>>
                        <?= Html::encode($city['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php ActiveForm::end(); ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                    <tr>
                        <th style="width: 5%;">ID</th>
                        <th style="width: 25%;">Tỉnh/thành phố</th>
                        <th style="width: 30%;">Xã/phường/đặc khu mới</th>
                        <th style="width: 30%;">Địa giới cũ</th>
                        <th style="width: 10%;">Thao tác</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1; ?>
                    <?php foreach ($ward_arr as $ward): ?>
                        <?php foreach ($ward->wards as $wardItem): ?>
                            <tr>
                                <td><?= $count++ ?></td>
                                <td><?= Html::encode($ward->province) ?></td>
                                <td><?= isset($wardItem['name']) ? Html::encode($wardItem['name']) : '' ?></td>
                                <td>
                                    <?= isset($wardItem['mergedFrom']) && is_array($wardItem['mergedFrom'])
                                        ? Html::encode(implode(', ', $wardItem['mergedFrom']))
                                        : '' ?>
                                </td>
                                <td>
                                    <a href="#" class="btn btn-xs btn-info">Xem</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>