<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;
use app\modules\xang\models\NhatKyKhoXang;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\NhatKyKhoXang */
?>
<div class="nhat-ky-kho-view">

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'id_cay_xang',
                'format' => 'raw',
                'value' => $model->cayXang ? Html::encode($model->cayXang->ten_cay_xang) . ' ' . $model->cayXang::getLoaiNhienLieuBadge($model->cayXang->loai_nhien_lieu) : '',
            ],
            [
                'attribute' => 'loai_thao_tac',
                'format' => 'raw',
                'value' => NhatKyKhoXang::getLoaiThaoTacBadge($model->loai_thao_tac),
            ],
            [
                'attribute' => 'thoi_gian_thuc_hien',
                'value' => $model->thoi_gian_thuc_hien ? date('d/m/Y H:i:s', strtotime($model->thoi_gian_thuc_hien)) : '',
            ],
            [
                'attribute' => 'so_ton_truoc',
                'value' => number_format((float)$model->so_ton_truoc, 2) . ' lít',
            ],
            [
                'attribute' => 'so_lit_thay_doi',
                'format' => 'raw',
                'value' => $model->getSoLitThayDoiFormat(),
            ],
            [
                'attribute' => 'so_ton_sau',
                'format' => 'raw',
                'value' => $model->getSoTonSauFormat(),
            ],
            [
                'attribute' => 'ma_chung_tu',
                'format' => 'raw',
                'value' => $model->ma_chung_tu ? '<span class="badge bg-light text-dark border font-monospace">' . Html::encode($model->ma_chung_tu) . '</span>' : '',
            ],
            [
                'attribute' => 'nguoi_thuc_hien',
                'value' => $model->nguoiThucHien ? $model->nguoiThucHien->ho_ten : '',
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

