<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;
use app\custom\CustomFunc;

/* @var $this yii\web\View */
/* @var $model app\modules\thuexe\models\LichThue */
?>

<div class="huy-lich-form">
    <?php $form = ActiveForm::begin([
        'action' => ['/thuexe/lich-thue/huy-lich', 'id' => $model->id],
    ]); ?>

    <div class="alert alert-warning py-2 px-3 mb-3">
        <div class="fw-bold mb-1">
            <i class="fa fa-exclamation-triangle me-1"></i>
            Xác nhận hủy lịch thuê #<?= (int)$model->id ?>
        </div>
        <div class="small">
            <strong>Xe:</strong> <?= $model->xe ? Html::encode($model->xe->tenXeShort2) : '' ?>
            &nbsp;|&nbsp;
            <strong>Thời gian:</strong>
            <?= CustomFunc::convertYMDHISToDMY($model->thoi_gian_bat_dau) ?>
            (<?= CustomFunc::convertYMDHISToHI($model->thoi_gian_bat_dau) ?> - <?= CustomFunc::convertYMDHISToHI($model->thoi_gian_ket_thuc) ?>)
            <?php if ($model->khachHang): ?>
                &nbsp;|&nbsp;
                <strong>Khách hàng:</strong> <?= Html::encode($model->khachHang->ho_ten) ?>
            <?php endif; ?>
        </div>
        <?php if ($model->isLichTachCon()): ?>
            <div class="small text-primary mt-1">
                <i class="fa fa-info-circle me-1"></i>
                Đây là lịch tách con: quỹ giờ sẽ được hoàn trả lại cho lịch gốc #<?= (int)$model->id_lich_goc ?>.
            </div>
        <?php endif; ?>
    </div>

    <?= $form->field($model, 'ly_do_huy')->textarea([
        'rows' => 3,
        'placeholder' => 'Nhập lý do hủy lịch thuê xe...',
        'required' => true,
        'autofocus' => true,
    ])->label('Lý do hủy lịch <span class="text-danger">*</span>') ?>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group mt-3">
            <?= Html::submitButton('<i class="fa fa-ban me-1"></i> Xác nhận hủy lịch', ['class' => 'btn btn-danger']) ?>
            <?= Html::a('Quay lại', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>
</div>
