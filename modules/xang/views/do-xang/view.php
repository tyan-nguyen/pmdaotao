<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;
use app\modules\xang\models\DoXang;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\DoXang */

$imgUrl = $model->getImageUrl();
?>
<div class="do-xang-view">

    <div class="row">
        <div class="<?= $imgUrl ? 'col-md-7' : 'col-md-12' ?>">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    //'id',
                    [
                        'attribute' => 'ma_phieu',
                        'format' => 'raw',
                        'value' => $model->ma_phieu ? '<span class="badge bg-primary fs-6 font-monospace">' . Html::encode($model->ma_phieu) . '</span>' : '',
                    ],
                    [
                        'attribute' => 'so_phieu',
                        'value' => $model->so_phieu ? $model->so_phieu . ' (Năm ' . $model->nam . ')' : '',
                    ],
                    [
                        'attribute' => 'id_cay_xang',
                        'value' => $model->cayXang ? $model->cayXang->ten_cay_xang . ' (' . $model->cayXang->ma_cay_xang . ')' : '',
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
                        'attribute' => 'id_nhan_vien',
                        'label' => 'Nhân viên lái xe',
                        'value' => $model->nhanVien ? $model->nhanVien->ho_ten : '',
                    ],
                    [
                        'attribute' => 'thoi_gian_thuc_hien',
                        'value' => $model->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($model->thoi_gian_thuc_hien)) : '',
                    ],
                    [
                        'attribute' => 'nguoi_truc',
                        'value' => $model->nguoiTruc ? $model->nguoiTruc->ho_ten : '',
                    ],
                    'ghi_chu:ntext',
                    [
                        'attribute' => 'trang_thai_xac_nhan',
                        'format' => 'raw',
                        'value' => DoXang::getTrangThaiBadge($model->trang_thai_xac_nhan),
                    ],
                    [
                        'attribute' => 'id_nhan_vien_xac_nhan',
                        'value' => $model->nhanVienXacNhan ? $model->nhanVienXacNhan->ho_ten : '',
                        'visible' => !empty($model->trang_thai_xac_nhan),
                    ],
                    [
                        'attribute' => 'thoi_gian_xac_nhan',
                        'value' => $model->thoi_gian_xac_nhan ? date('d/m/Y H:i', strtotime($model->thoi_gian_xac_nhan)) : '',
                        'visible' => !empty($model->thoi_gian_xac_nhan),
                    ],
                    [
                        'attribute' => 'noi_dung_xac_nhan',
                        'label' => 'Lý do từ chối / Nội dung',
                        'format' => 'ntext',
                        'visible' => !empty($model->noi_dung_xac_nhan),
                    ],
                    [
                        'attribute' => 'thoi_gian_tao',
                        'value' => $model->thoi_gian_tao ? date('d/m/Y H:i', strtotime($model->thoi_gian_tao)) : '',
                    ],
                ],
            ]) ?>
        </div>

        <?php if ($imgUrl): ?>
            <div class="col-md-5 text-center">
                <div class="card border">
                    <div class="card-header bg-light py-2">
                        <small class="fw-bold text-dark"><i class="fa fa-camera me-1"></i> Ảnh chụp từ camera cây xăng</small>
                    </div>
                    <div class="card-body p-2">
                        <a href="<?= $imgUrl ?>" data-fancybox="gallery-view" data-caption="Ảnh chụp camera cây xăng - Lượt đổ #<?= $model->id ?> - Xe <?= $model->xe ? Html::encode($model->xe->bien_so_xe) : '' ?>" title="Bấm để phóng to toàn màn hình">
                            <?= Html::img($imgUrl, [
                                'class' => 'img-fluid rounded border shadow-sm',
                                'style' => 'max-height: 280px; width: auto; cursor: pointer;'
                            ]) ?>
                        </a>
                        <div class="mt-2 text-muted small">
                            Tên file: <code><?= Html::encode($model->link_capture) ?></code>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="col-md-12 text-center py-2">
                <div class="alert alert-warning py-2 mb-0 small">
                    <i class="fa fa-exclamation-triangle me-1"></i> Chưa có ảnh chụp camera cho lượt đổ xăng này.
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
        Fancybox.bind('[data-fancybox="gallery-view"]', {});
    }
</script>