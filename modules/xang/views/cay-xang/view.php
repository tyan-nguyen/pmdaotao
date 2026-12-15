<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\CayXang */
?>
<div class="cay-xang-view">

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'id',
            'ma_cay_xang',
            'ten_cay_xang',
            [
                'attribute' => 'loai_nhien_lieu',
                'format' => 'raw',
                'value' => $model::getLoaiNhienLieuBadge($model->loai_nhien_lieu),
            ],
            [
                'attribute' => 'so_luong_ton',
                'format' => 'raw',
                'value' => '<span class="fw-bold fs-6 text-primary">' . number_format((float)$model->so_luong_ton, 2) . ' lít</span>',
            ],
            [
                'attribute' => 'dung_tich_chua',
                'value' => !empty($model->dung_tich_chua) ? number_format((float)$model->dung_tich_chua, 2) . ' lít' : 'Chưa cấu hình',
            ],
            [
                'attribute' => 'link_api_capture',
                'format' => 'raw',
                'value' => !empty($model->link_api_capture) ? '<code>' . \yii\helpers\Html::encode($model->link_api_capture) . '</code>' : '<span class="text-muted">Chưa cấu hình</span>',
            ],
            [
                'attribute' => 'link_api_capture_2',
                'format' => 'raw',
                'value' => !empty($model->link_api_capture_2) ? '<code>' . \yii\helpers\Html::encode($model->link_api_capture_2) . '</code>' : '<span class="text-muted">Chưa cấu hình</span>',
            ],
            'ghi_chu:ntext',
            [
                'attribute' => 'thoi_gian_tao',
                'value' => $model->thoi_gian_tao ? date('d/m/Y H:i:s', strtotime($model->thoi_gian_tao)) : '',
            ],
            [
                'attribute' => 'nguoi_tao',
                'value' => $model->nguoiTao ? $model->nguoiTao->ho_ten : '',
            ],
        ],
    ]) ?>

</div>