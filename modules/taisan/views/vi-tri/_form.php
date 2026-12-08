<?php

use app\modules\taisan\models\ViTri;
use kartik\select2\Select2;
use yii\bootstrap5\Html;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\ViTri */
/* @var $form yii\widgets\ActiveForm */
?>

<style>
    #ajaxCrudModal .modal-body {
        position: relative;
    }

    .vi-tri-form .select2-container {
        width: 100% !important;
    }
</style>

<div class="vi-tri-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'ten_vi_tri')->textInput(['maxlength' => true, 'placeholder' => 'Nhập tên vị trí...']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'chi_nhanh_id')->widget(Select2::class, [
                'data' => ViTri::getListChiNhanh(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => '-- Chọn chi nhánh (không bắt buộc) --',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal .modal-body").length ? $("#ajaxCrudModal .modal-body") : $(document.body)'),
                ],
            ]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'toa_do')->textInput([
                'maxlength' => true,
                'id' => 'vitri-toa-do-input',
                'placeholder' => 'Ví dụ: 9.934682, 106.342656 (hoặc chấm điểm bên dưới)',
            ]) ?>
        </div>
        <div class="col-md-12 mb-3">
            <?= $this->render('_map_picker', [
                'mapId' => 'map-picker-vi-tri',
                'inputSelector' => '#vitri-toa-do-input',
                'initialCoords' => $model->toa_do,
                'height' => 280,
            ]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'ghi_chu')->textarea(['rows' => 2]) ?>
        </div>
    </div>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group">
            <?= Html::submitButton($model->isNewRecord ? 'Thêm mới' : 'Cập nhật', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>

</div>
