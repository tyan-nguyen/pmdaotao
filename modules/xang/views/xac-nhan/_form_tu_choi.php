<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\DoXang */
?>

<div class="tu-choi-form">

    <div class="alert alert-warning py-2 mb-3">
        <i class="fa fa-exclamation-circle me-1"></i>
        Bạn đang thực hiện <strong>Từ chối xác nhận</strong> cho lượt đổ xăng xe
        <strong><?= $model->xe ? Html::encode($model->xe->bien_so_xe) : '' ?></strong>
        vào lúc <strong><?= $model->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($model->thoi_gian_thuc_hien)) : '' ?></strong>.
    </div>

    <?php $form = ActiveForm::begin([
        'id' => 'form-tu-choi',
        'options' => ['data-pjax' => true]
    ]); ?>

    <div class="form-group mb-3">
        <label class="form-label fw-bold text-danger">Lý do từ chối xác nhận <span class="text-danger">*</span></label>
        <?= Html::textarea('noi_dung_xac_nhan', '', [
            'class' => 'form-control',
            'rows' => 4,
            'required' => true,
            'placeholder' => 'Nhập rõ lý do từ chối (VD: Không phải xe tôi lái, sai thời gian đổ xăng, không có đổ xăng...)...'
        ]) ?>
        <div class="form-text text-muted">
            Lý do này sẽ được lưu lại vào hệ thống để bộ phận quản lý xe kiểm tra và đối chiếu.
        </div>
    </div>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group mt-3 text-end">
            <?= Html::submitButton('<i class="fa fa-paper-plane me-1"></i> Gửi từ chối', ['class' => 'btn btn-danger']) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>

</div>

