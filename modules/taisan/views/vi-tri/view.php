<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\ViTri */
?>
<div class="vi-tri-view">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ten_vi_tri',
            [
                'attribute' => 'chi_nhanh_id',
                'value' => $model->chiNhanh ? $model->chiNhanh->ten : '',
            ],
            'toa_do',
            'ghi_chu:ntext',
            'thoi_gian_tao',
        ],
    ]) ?>
</div>
