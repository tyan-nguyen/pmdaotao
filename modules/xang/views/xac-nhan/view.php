<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;
use app\modules\xang\models\DoXang;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\DoXang */

$images = $model->getImageUrls();
?>
<div class="xac-nhan-view">

    <div class="row">
        <div class="<?= !empty($images) ? 'col-md-7' : 'col-md-12' ?>">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    [
                        'attribute' => 'ma_phieu',
                        'format' => 'raw',
                        'value' => $model->ma_phieu ? '<span class="badge bg-primary fs-6 font-monospace">' . Html::encode($model->ma_phieu) . '</span>' : '',
                    ],
                    [
                        'attribute' => 'id_cay_xang',
                        'value' => $model->cayXang ? $model->cayXang->ten_cay_xang : '',
                    ],
                    [
                        'attribute' => 'id_xe',
                        'value' => $model->xe ? $model->xe->bien_so_xe . ' - ' . $model->xe->hieu_xe : '',
                    ],
                    [
                        'attribute' => 'so_lit',
                        'format' => 'raw',
                        'value' => $model->so_lit !== null ? '<span class="fw-bold text-primary fs-6">' . number_format((float)$model->so_lit, 2) . ' lít</span>' : '',
                    ],
                    [
                        'attribute' => 'thoi_gian_thuc_hien',
                        'value' => $model->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($model->thoi_gian_thuc_hien)) : '',
                    ],
                    [
                        'attribute' => 'nguoi_truc',
                        'label' => 'Người trực ghi nhận',
                        'value' => $model->nguoiTruc ? $model->nguoiTruc->ho_ten : '',
                    ],
                    'ghi_chu:ntext',
                    [
                        'attribute' => 'trang_thai_xac_nhan',
                        'format' => 'raw',
                        'value' => DoXang::getTrangThaiBadge($model->trang_thai_xac_nhan),
                    ],
                    [
                        'attribute' => 'thoi_gian_xac_nhan',
                        'value' => $model->thoi_gian_xac_nhan ? date('d/m/Y H:i', strtotime($model->thoi_gian_xac_nhan)) : '',
                        'visible' => !empty($model->thoi_gian_xac_nhan),
                    ],
                    [
                        'attribute' => 'noi_dung_xac_nhan',
                        'label' => 'Lý do từ chối',
                        'format' => 'ntext',
                        'visible' => !empty($model->noi_dung_xac_nhan),
                    ],
                ],
            ]) ?>
        </div>

        <?php if (!empty($images)): ?>
            <div class="col-md-5 text-center">
                <div class="card border">
                    <div class="card-header bg-light py-2">
                        <small class="fw-bold text-dark"><i class="fa fa-camera me-1"></i> Ảnh camera tại cây xăng (<?= count($images) ?> ảnh)</small>
                    </div>
                    <div class="card-body p-2">
                        <div class="row g-2">
                            <?php $colClass = count($images) > 1 ? 'col-6' : 'col-12'; ?>
                            <?php foreach ($images as $img): ?>
                                <div class="<?= $colClass ?>">
                                    <div class="small fw-semibold text-primary mb-1"><?= Html::encode($img['label']) ?></div>
                                    <a href="<?= $img['url'] ?>" data-fancybox="gallery-view-xn" data-caption="<?= Html::encode($img['label']) ?> - Xe <?= $model->xe ? Html::encode($model->xe->bien_so_xe) : '' ?>" title="Bấm để xem toàn màn hình">
                                        <?= Html::img($img['url'], [
                                            'class' => 'img-fluid rounded border shadow-sm',
                                            'style' => 'max-height: 220px; width: 100%; object-fit: cover; cursor: pointer;'
                                        ]) ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<style>
    .fancybox__container {
        z-index: 99999 !important;
    }
</style>

<script>
    if (typeof Fancybox !== 'undefined') {
        Fancybox.bind('[data-fancybox="gallery-view-xn"]', {});
    }
</script>

