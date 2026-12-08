<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\ChiTiet */
?>
<div class="chi-tiet-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'loai_chi_tiet_id',
            'nhom_chi_tiet_id',
            'ten_chi_tiet',
            'ghi_chu:ntext',
            'default_in_parent',
            'nguoi_tao',
            'thoi_gian_tao',
        ],
    ]) ?>

</div>
