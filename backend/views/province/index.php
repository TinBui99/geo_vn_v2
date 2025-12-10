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
                        <th style="width: 10%;">Cấp</th>
                        <th style="width: 25%;">Quận/huyện/thị xã</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1; ?>
                    <?php foreach ($provinces as $province):
                        /** @var $province common\models\Province */
                        ?>
                        <tr>
                            <td><?= Html::encode($count) ?></td>
                            <td><?= Html::encode($province->name) ?></td>
                            <td><?= Html::encode($province->division_type) ?></td>
                            <!--                            <td>-->
                            <?php //= Html::a('Xem quận/huyện', ['districts', 'provinceCode' => $province->code])
                            ?><!--</td>-->
                            <td class="text-left">
                                <?php
                                //                            \yii\helpers\VarDumper::dump($province->districts,10,true);
                                ?>
                                <?php
                                $collapseId = 'collapse-' . $province->code;
                                ?>
                                <div class="district-toggle" data-target="#<?= $collapseId ?>">
                                    <span class="toggle-text">Xem danh sách (<?= count($province->districts) ?>)</span>
                                </div>

                                <ul id="<?= $collapseId ?>" class="district-collapse" style="list-style: none">
                                    <?php foreach ($province->districts as $dis_index => $district):
//                                        \yii\helpers\VarDumper::dump($district,10,true);
                                        ?>
                                        <li><?= $dis_index + 1 ?>. <?= Html::encode($district['name']) ?></li>
                                    <?php endforeach;
//                                    die();
                                    ?>
                                </ul>

                            </td>
                        </tr>
                        <?php $count++; ?>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
$('.district-toggle').on('click', function () {
    var target = $($(this).data('target'));
    var isOpen = target.is(':visible');

    // Toggle collapse
    target.slideToggle(180);

    // Toggle arrow icon
    $(this).toggleClass('open', !isOpen);
});
JS;

$this->registerJs($js);
?>
