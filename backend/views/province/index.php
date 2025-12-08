<?php
/**
 * Created by: TinBT
 * Date: 31/07/2025
 * Time: 9:44 AM
 */
use yii\helpers\Html;

/** @var $provinces array */

$this->title = 'Danh sách tỉnh/thành phố';
$this->params['breadcrumbs'][] = $this->title;

// Register CSS file
$this->registerCssFile('@web/css/province.css', ['depends' => [\backend\assets\AppAsset::className()]]);
?>
<div class="container">
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                    <tr>
                        <th style="width: 5%;">Mã</th>
                        <th style="width: 25%;">Tên</th>
                        <th style="width: 30%;">Cấp</th>
                        <th style="width: 10%;">Thao tác</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1; ?>
                    <?php foreach ($provinces as $province): ?>
                        <tr>
                            <td><?= Html::encode($count) ?></td>
                            <td><?= Html::encode($province->name) ?></td>
                            <td><?= Html::encode($province->division_type) ?></td>
                            <td><?= Html::a('Xem quận/huyện', ['districts', 'provinceCode' => $province->code]) ?></td>
                        </tr>
                    <?php $count++; ?>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>