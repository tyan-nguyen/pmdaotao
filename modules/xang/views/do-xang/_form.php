<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\datetime\DateTimePicker;
use app\modules\xang\models\CayXang;
use app\models\PtxXe;
use app\modules\user\models\User;
use yii\helpers\ArrayHelper;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\DoXang */
/* @var $form yii\widgets\ActiveForm */

// Danh sách cây xăng
$listCayXang = CayXang::getListCayXang();

// Danh sách xe (Biển số xe - Hiệu xe - Loại nhiên liệu nếu có)
$allXe = PtxXe::find()->orderBy(['bien_so_xe' => SORT_ASC])->all();
$listXe = ArrayHelper::map(
    $allXe,
    'id',
    function ($item) {
        $fuel = '';
        if (!empty($item->loai_nhien_lieu)) {
            $fuel = ' - ' . ($item->loai_nhien_lieu === 'DAU' ? 'Dầu' : 'Xăng');
        }
        return $item->bien_so_xe . ($item->hieu_xe ? ' (' . $item->hieu_xe . $fuel . ')' : ($fuel ? " ($fuel)" : ''));
    }
);

// Map loại nhiên liệu để kiểm tra trực tiếp phía client (JavaScript)
$mapNlCayXang = ArrayHelper::map(CayXang::find()->all(), 'id', function ($cx) {
    return $cx->loai_nhien_lieu ?: '';
});
$mapNlXe = ArrayHelper::map($allXe, 'id', function ($x) {
    return $x->loai_nhien_lieu ?: '';
});

// Danh sách nhân viên / người dùng từ bảng user
$listUser = User::getList();

$isDaXacNhan = !$model->isNewRecord && $model->isDaXacNhan();
$canEditKho = $model->canEditKhoFields();
?>

<style>
.do-xang-form .select2-container,
.do-xang-form .select2-container--krajee-bs5,
.do-xang-form .select2-container--default {
    width: 100% !important;
}
.do-xang-form .select2-selection {
    width: 100% !important;
}
</style>

<div class="do-xang-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if (!$model->isNewRecord && !empty($model->ma_phieu)): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-secondary py-2 px-3 mb-3 d-flex align-items-center justify-content-between">
                    <div>
                        <strong>Mã phiếu:</strong> <span class="badge bg-primary fs-6 font-monospace ms-2"><?= Html::encode($model->ma_phieu) ?></span>
                        <span class="text-muted ms-3">(Số phiếu: <strong><?= $model->so_phieu ?></strong> - Năm <strong><?= $model->nam ?></strong>)</span>
                    </div>
                    <small class="text-muted fst-italic">Mã phiếu tự động</small>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($isDaXacNhan): ?>
        <?php if (!$canEditKho): ?>
            <div class="alert alert-warning py-2 px-3 mb-3">
                <i class="fa fa-lock me-1"></i>
                <strong>Phiếu đã xác nhận:</strong> Bạn chỉ được phép chỉnh sửa các trường không ảnh hưởng tồn kho (Xe, Người đổ, Người trực, Thời gian, Ghi chú). Trường <strong>Trụ xăng/dầu</strong> và <strong>Số lít</strong> đã bị khóa (chỉ Superadmin mới có quyền thay đổi).
            </div>
        <?php else: ?>
            <div class="alert alert-info py-2 px-3 mb-3">
                <i class="fa fa-info-circle me-1"></i>
                <strong>Phiếu đã xác nhận (Quyền Superadmin):</strong> Bạn có thể chỉnh sửa toàn bộ thông tin. Nếu thay đổi <strong>Trụ xăng/dầu</strong> hoặc <strong>Số lít</strong>, hệ thống sẽ tự động bù trừ tồn kho và cập nhật nhật ký kho.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <label class="control-label" for="do-xang-id_cay_xang">Chọn trụ xăng/dầu <span class="text-danger">*</span></label>
            <?= $form->field($model, 'id_cay_xang')->widget(Select2::classname(), [
                'data' => $listCayXang,
                'disabled' => !$canEditKho,
                'options' => [
                    'placeholder' => '-- Chọn cây xăng --',
                    'id' => 'idcayxang'
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal")'),
                ],
            ])->label(false) ?>
        </div>

        <div class="col-md-6">
            <label class="control-label" for="do-xang-id_xe">Chọn xe <span class="text-danger">*</span></label>
            <?= $form->field($model, 'id_xe')->widget(Select2::classname(), [
                'data' => $listXe,
                'options' => ['placeholder' => '-- Chọn xe đổ xăng --'],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal")'),
                ],
            ])->label(false) ?>
        </div>
    </div>

    <!-- Hộp thông báo cảnh báo không khớp loại nhiên liệu giữa Xe và Cây xăng -->
    <div id="fuel-mismatch-alert" class="alert alert-danger py-2 px-3 mb-3 d-none">
        <i class="fa fa-exclamation-triangle me-1"></i>
        <span id="fuel-mismatch-msg"></span>
    </div>

    <div class="row">
        <div class="col-md-6">
            <label class="control-label" for="do-xang-id_nhan_vien">Người đổ xăng <span class="text-danger">*</span></label>
            <?= $form->field($model, 'id_nhan_vien')->widget(Select2::classname(), [
                'data' => $listUser,
                'options' => ['placeholder' => '-- Chọn nhân viên lái xe --'],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal")'),
                ],
            ])->label(false) ?>
        </div>

        <div class="col-md-6">
            <label class="control-label" for="do-xang-nguoi_truc">Người trực <span class="text-danger">*</span></label>
            <?= $form->field($model, 'nguoi_truc')->widget(Select2::classname(), [
                'data' => $listUser,
                'options' => ['placeholder' => '-- Chọn người trực --'],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal")'),
                ],
            ])->label(false) ?>
        </div>
    </div>

    <?php
    if ($model->so_lit !== null) {
        $model->so_lit = number_format((float)$model->so_lit, 2, '.', '');
    }
    ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'thoi_gian_thuc_hien')->textInput(['maxlength' => true]) ?>
            <?php /* $form->field($model, 'thoi_gian_thuc_hien')->widget(DateTimePicker::classname(), [
                'options' => ['placeholder' => 'Chọn thời gian đổ xăng...'],
                'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy hh:ii',
                    'todayHighlight' => true,
                ],
            ])*/ ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'so_lit', [
                'template' => "{label}\n<div class=\"input-group\">{input}<span class=\"input-group-text bg-light text-primary fw-bold\">lít</span></div>\n{hint}\n{error}"
            ])->input('number', [
                'step' => '0.01',
                'min' => '0.01',
                'placeholder' => 'VD: 45.50',
                'required' => true,
                'disabled' => !$canEditKho,
            ])->label('Số lít đổ <span class="text-danger">*</span>') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'ghi_chu')->textarea(['rows' => 2, 'placeholder' => 'Nhập ghi chú nếu có...']) ?>
        </div>
    </div>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group mt-3">
            <?= Html::submitButton($model->isNewRecord ? 'Thêm mới' : 'Cập nhật', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>

</div>

<script>
    (function() {
        var mapNlCayXang = <?= json_encode($mapNlCayXang) ?>;
        var mapNlXe = <?= json_encode($mapNlXe) ?>;
        var idCayXangElem = '#<?= Html::getInputId($model, 'id_cay_xang') ?>';
        var idXeElem = '#<?= Html::getInputId($model, 'id_xe') ?>';

        function checkFuelMatch() {
            var cxId = $(idCayXangElem).val();
            var xeId = $(idXeElem).val();

            var alertBox = $('#fuel-mismatch-alert');
            var alertMsg = $('#fuel-mismatch-msg');
            var submitButtons = $('#ajaxCrudModal button[type="submit"], .do-xang-form button[type="submit"]');

            if (cxId && xeId) {
                var nlCayXang = mapNlCayXang[cxId] || '';
                var nlXe = mapNlXe[xeId] || '';

                // Nếu xe có cấu hình nhiên liệu và khác loại nhiên liệu cây xăng
                if (nlXe && nlCayXang && nlXe !== nlCayXang) {
                    var tenXe = nlXe === 'DAU' ? 'Dầu (DO)' : 'Xăng';
                    var tenCx = nlCayXang === 'DAU' ? 'Dầu (DO)' : 'Xăng';
                    alertMsg.html('<strong>Không thể lưu:</strong> Xe này sử dụng <strong>' + tenXe + '</strong>, không khớp với cây xăng cung cấp <strong>' + tenCx + '</strong>! Vui lòng chọn cây xăng phù hợp.');
                    alertBox.removeClass('d-none');
                    submitButtons.prop('disabled', true);
                    return false;
                }
            }

            alertBox.addClass('d-none');
            submitButtons.prop('disabled', false);
            return true;
        }

        $(document).off('change.fuelCheck').on('change.fuelCheck', idCayXangElem + ', ' + idXeElem, function() {
            checkFuelMatch();
        });

        // Chặn submit form nếu chưa khớp nhiên liệu
        $(document).off('submit.fuelCheck', '.do-xang-form form').on('submit.fuelCheck', '.do-xang-form form', function(e) {
            if (!checkFuelMatch()) {
                e.preventDefault();
                return false;
            }
        });

        setTimeout(function() {
            checkFuelMatch();
        }, 200);
    })();
</script>