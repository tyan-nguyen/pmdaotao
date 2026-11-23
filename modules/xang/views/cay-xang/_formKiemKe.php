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
$tonSoSach = (float)$model->so_luong_ton;
?>

<div class="kiem-ke-form">

    <div class="alert alert-warning py-2 px-3 mb-3">
        <div class="row align-items-center">
            <div class="col-md-7">
                <strong>Cây xăng:</strong> <span class="fs-6 text-dark fw-bold"><?= Html::encode($model->ten_cay_xang) ?></span>
                <span class="ms-2">(<?= Html::encode($model->ma_cay_xang) ?> - <?= $model::getLoaiNhienLieuLabel($model->loai_nhien_lieu) ?>)</span>
            </div>
            <div class="col-md-5 text-md-end">
                <span>Tồn sổ sách hiện tại:</span>
                <strong class="fs-6 text-primary ms-1" id="val-ton-so-sach"><?= number_format($tonSoSach, 2) ?> lít</strong>
            </div>
        </div>
    </div>

    <?php $form = ActiveForm::begin([
        'id' => 'form-kiem-ke',
    ]); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($nhatKy, 'thoi_gian_thuc_hien')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Chọn ngày giờ kiểm kê...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss',
                    'todayHighlight' => true,
                ],
            ]) ?>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label class="form-label fw-bold text-dark" for="input-so-ton-thuc-te">Số lít thực tế đo được (*)</label>
                <?= Html::input('number', 'so_ton_thuc_te', $tonSoSach, [
                    'class' => 'form-control form-control-lg fw-bold text-primary',
                    'id' => 'input-so-ton-thuc-te',
                    'step' => '0.01',
                    'min' => '0',
                    'required' => true,
                    'placeholder' => 'Nhập số đo bồn thực tế...'
                ]) ?>
                <div class="form-text text-muted">Số này sẽ được <strong>set lại làm tổng tồn kho mới</strong> của cây xăng.</div>
            </div>
        </div>
    </div>

    <!-- Hộp hiển thị chênh lệch thừa/thiếu tự động -->
    <div class="card bg-light border mb-3">
        <div class="card-body py-2 px-3">
            <div class="d-flex justify-content-between align-items-center">
                <span>Chênh lệch so với sổ sách:</span>
                <span id="preview-chenh-lech" class="fs-6 fw-bold text-secondary">0.00 lít (Khớp sổ sách)</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($nhatKy, 'ma_chung_tu')->textInput([
                'maxlength' => true,
                'placeholder' => 'VD: BBKK-' . date('Ymd') . ', ĐỢT-1...'
            ])->label('Số biên bản / Mã đợt kiểm kê') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($nhatKy, 'nguoi_thuc_hien')->widget(Select2::classname(), [
                'data' => $listUser,
                'options' => ['placeholder' => '-- Chọn người kiểm kê / thủ kho --'],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal")'),
                ],
            ])->label('Người thực hiện kiểm kê') ?>
        </div>
    </div>

    <?= $form->field($nhatKy, 'ghi_chu')->textarea([
        'rows' => 2,
        'placeholder' => 'Ghi chú lý do hao hụt, bay hơi hoặc chênh lệch đo đạc...'
    ]) ?>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group mt-3">
            <?= Html::submitButton('<i class="fa fa-save me-1"></i>Xác nhận Cập nhật Kiểm kê', ['class' => 'btn btn-warning text-dark']) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>

</div>

<script>
$(document).ready(function() {
    var tonSoSach = <?= (float)$tonSoSach ?>;
    
    function capNhatChenhLech() {
        var thucTe = parseFloat($('#input-so-ton-thuc-te').val());
        if (isNaN(thucTe)) {
            $('#preview-chenh-lech').html('<span class="text-muted">Chưa nhập số đo thực tế</span>');
            return;
        }
        var diff = thucTe - tonSoSach;
        var diffStr = Math.abs(diff).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        
        if (diff > 0.0001) {
            $('#preview-chenh-lech').html('<span class="badge bg-success fs-6"><i class="fa fa-arrow-up me-1"></i>+' + diffStr + ' lít (Thừa kho)</span>');
        } else if (diff < -0.0001) {
            $('#preview-chenh-lech').html('<span class="badge bg-danger fs-6"><i class="fa fa-arrow-down me-1"></i>-' + diffStr + ' lít (Hao hụt / Thiếu)</span>');
        } else {
            $('#preview-chenh-lech').html('<span class="badge bg-secondary fs-6"><i class="fa fa-check me-1"></i>Khớp 100% (0.00 lít)</span>');
        }
    }

    $('#input-so-ton-thuc-te').on('input change', capNhatChenhLech);
    capNhatChenhLech();
});
</script>

