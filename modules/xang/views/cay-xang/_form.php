<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\CayXang */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cay-xang-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'ma_cay_xang')->textInput(['maxlength' => true, 'placeholder' => 'VD: CX01']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'ten_cay_xang')->textInput(['maxlength' => true, 'placeholder' => 'Nhập tên cây xăng...']) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'loai_nhien_lieu')->dropDownList(
                $model::getDmLoaiNhienLieu(),
                ['class' => 'form-select']
            ) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'dung_tich_chua')->textInput([
                'type' => 'number',
                'step' => '0.01',
                'placeholder' => 'VD: 5000 (lít) - Dung tích tối đa của bồn chứa'
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'link_api_capture')->textInput([
                'maxlength' => true,
                'placeholder' => 'VD: http://192.168.1.100:8000/api/external/v1/capture'
            ])->hint('URL API camera 1 (gọi đồng thời với camera 2).') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'link_api_capture_2')->textInput([
                'maxlength' => true,
                'placeholder' => 'VD: http://192.168.1.101:8000/api/external/v1/capture'
            ])->hint('URL API camera 2 (gọi đồng thời với camera 1).') ?>
        </div>
    </div>

    <?= $form->field($model, 'ghi_chu')->textarea(['rows' => 3, 'placeholder' => 'Ghi chú thêm...']) ?>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group mt-3">
            <?= Html::submitButton($model->isNewRecord ? 'Thêm mới' : 'Cập nhật', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>

</div>

