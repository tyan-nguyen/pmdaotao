<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\datetime\DateTimePicker;
use app\modules\user\models\User;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\CayXang */
/* @var $nhatKy app\modules\xang\models\NhatKyKhoXang */

$listUser = User::getList();
$tonHienTai = (float)$model->so_luong_ton;
?>

<div class="nhap-kho-form">

    <div class="alert alert-info py-2 px-3 mb-3">
        <div class="row align-items-center">
            <div class="col-md-7">
                <strong>Cây xăng:</strong> <span class="fs-6 text-primary fw-bold"><?= Html::encode($model->ten_cay_xang) ?></span>
                <span class="ms-2">(<?= Html::encode($model->ma_cay_xang) ?> - <?= $model::getLoaiNhienLieuLabel($model->loai_nhien_lieu) ?>)</span>
            </div>
            <div class="col-md-5 text-md-end">
                <span>Tồn kho hiện tại:</span>
                <strong class="fs-6 text-success ms-1"><?= number_format($tonHienTai, 2) ?> lít</strong>
            </div>
        </div>
    </div>

    <?php $form = ActiveForm::begin([
        'id' => 'form-nhap-kho',
    ]); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($nhatKy, 'thoi_gian_thuc_hien')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Chọn ngày giờ nhập...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss',
                    'todayHighlight' => true,
                ],
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($nhatKy, 'so_lit_thay_doi')->textInput([
                'type' => 'number',
                'step' => '0.01',
                'min' => '0.01',
                'id' => 'input-so-lit-nhap',
                'placeholder' => 'Nhập số lít cần bổ sung...',
                'class' => 'form-control form-control-lg fw-bold text-success'
            ])->label('Số lít nhập kho (+)') ?>
        </div>
    </div>

    <!-- Hộp tính toán tồn sau dự kiến -->
    <div class="alert alert-light border py-2 px-3 mb-3 d-flex justify-content-between align-items-center">
        <span>Tồn kho dự kiến sau khi nhập:</span>
        <span class="fs-6 fw-bold text-primary" id="preview-ton-sau"><?= number_format($tonHienTai, 2) ?> lít</span>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($nhatKy, 'ma_chung_tu')->textInput([
                'maxlength' => true,
                'placeholder' => 'VD: HĐ-01928, PNK-2026/01...'
            ])->label('Số hóa đơn / Phiếu nhập kho') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($nhatKy, 'nguoi_thuc_hien')->widget(Select2::classname(), [
                'data' => $listUser,
                'options' => ['placeholder' => '-- Chọn nhân viên nhận xăng --'],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal")'),
                ],
            ])->label('Người thực hiện / nhận xăng') ?>
        </div>
    </div>

    <?= $form->field($nhatKy, 'ghi_chu')->textarea([
        'rows' => 2,
        'placeholder' => 'Tên nhà cung cấp, thông tin xe bồn, diễn giải thêm...'
    ]) ?>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group mt-3">
            <?= Html::submitButton('<i class="fa fa-save me-1"></i>Xác nhận Nhập kho', ['class' => 'btn btn-success']) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>

</div>

<script>
$(document).ready(function() {
    var tonHienTai = <?= (float)$tonHienTai ?>;
    $('#input-so-lit-nhap').on('input change', function() {
        var litNhap = parseFloat($(this).val()) || 0;
        var tonMoi = tonHienTai + litNhap;
        $('#preview-ton-sau').text(tonMoi.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' lít');
    });
});
</script>

