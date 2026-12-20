<?php

use app\custom\CustomFunc;
use app\modules\thuexe\models\LichThue;
use kartik\select2\Select2;
use yii\bootstrap5\Html;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\thuexe\models\LichThue */
/* @var $xeCu app\modules\thuexe\models\Xe|null */
/* @var $dsXeCungLoai array */
/* @var $selectedXeId int|null */

$tenLoaiXe = ($xeCu && $xeCu->loaiXe) ? $xeCu->loaiXe->ten_loai_xe : 'Chưa xác định';
?>

<div class="doi-xe-form">
    <?php $form = ActiveForm::begin([
        'action' => ['/thuexe/lich-thue/doi-xe', 'id' => $model->id],
    ]); ?>

    <div class="card border mb-3">
        <div class="card-header bg-light py-2">
            <h6 class="card-title mb-0 text-primary fw-bold">
                <i class="fa fa-calendar me-1"></i>Thông tin lịch thuê #<?= (int)$model->id ?>
            </h6>
        </div>
        <div class="card-body py-2 px-3 small">
            <div class="row g-2">
                <div class="col-md-6">
                    <strong>Xe hiện tại:</strong>
                    <span class="text-danger fw-bold"><?= $xeCu ? Html::encode($xeCu->tenXeLong) : '-' ?></span>
                </div>
                <div class="col-md-6">
                    <strong>Loại xe (hạng):</strong>
                    <span class="badge bg-info text-dark"><?= Html::encode($tenLoaiXe) ?></span>
                    &nbsp;|&nbsp;
                    <strong>Trạng thái:</strong>
                    <?= LichThue::getDmTrangThaiLabelWithBadge($model->trang_thai) ?>
                </div>
                <div class="col-md-6">
                    <strong>Thời gian thuê:</strong>
                    <?= CustomFunc::convertYMDHISToDMYHI($model->thoi_gian_bat_dau) ?>
                    →
                    <?= CustomFunc::convertYMDHISToDMYHI($model->thoi_gian_ket_thuc) ?>
                    (<strong><?= round((float)$model->so_gio, 2) ?> giờ</strong>)
                </div>
                <div class="col-md-3">
                    <strong>GV hướng dẫn:</strong>
                    <?= $model->giaoVien ? Html::encode($model->giaoVien->ho_ten) : '-' ?>
                </div>
                <div class="col-md-3">
                    <strong>Khách hàng:</strong>
                    <?= $model->khachHang ? Html::encode($model->khachHang->ho_ten) : '-' ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger py-2 px-3 mb-3 small">
            <i class="fa fa-exclamation-circle me-1"></i>
            <?= Html::errorSummary($model, ['header' => '']) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($dsXeCungLoai)): ?>
        <div class="alert alert-warning py-2 px-3 mb-3 small">
            <i class="fa fa-info-circle me-1"></i>
            Hiện không có xe khác cùng loại (<strong><?= Html::encode($tenLoaiXe) ?></strong>) để thay đổi.
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-md-12">
            <?php
            $select2PluginOptions = [
                'allowClear' => true,
                'width' => '100%',
            ];
            if (Yii::$app->request->isAjax) {
                $select2PluginOptions['dropdownParent'] = new JsExpression('$("#ajaxCrudModal")');
            }
            ?>
            <?= $form->field($model, 'id_xe')->widget(Select2::classname(), [
                'data' => $dsXeCungLoai,
                'language' => 'vi',
                'options' => [
                    'id' => 'doi-xe-id-xe',
                    'value' => $selectedXeId,
                    'placeholder' => '-- Chọn xe mới cùng loại (' . $tenLoaiXe . ') --',
                ],
                'pluginOptions' => $select2PluginOptions,
            ])->label('Xe mới cùng loại (<span class="text-info fw-semibold">' . Html::encode($tenLoaiXe) . '</span>) <span class="text-danger">*</span>') ?>
        </div>

        <div class="col-md-12">
            <?= $form->field($model, 'ly_do_doi_xe')->textarea([
                'rows' => 2,
                'maxlength' => 500,
                'placeholder' => 'Nhập lý do đổi xe (ví dụ: Xe cũ gặp sự cố kỹ thuật / lỗi cảm biến)...',
            ])->label('Lý do đổi xe <span class="text-muted small">(lưu vào lịch sử)</span>') ?>
        </div>
    </div>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group mt-3">
            <?= Html::submitButton('<i class="fa fa-exchange-alt me-1"></i> Xác nhận đổi xe', ['class' => 'btn btn-warning']) ?>
            <?= Html::a('Quay lại', ['index-public'], ['class' => 'btn btn-secondary']) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>
</div>
