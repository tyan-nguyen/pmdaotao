<?php

use kartik\select2\Select2;
use yii\bootstrap5\Html;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\TaiSanChiTiet */
/* @var $dropdownByNhom array */
?>

<style>
    .tai-san-chi-tiet-form .select2-container {
        width: 100% !important;
    }
</style>

<div class="tai-san-chi-tiet-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'chi_tiet_id')->widget(Select2::class, [
                'data' => $dropdownByNhom,
                'language' => 'vi',
                'options' => [
                    'placeholder' => '-- Chọn chi tiết --',
                    'id' => 'tsct-chi-tiet-id',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal2")'),
                ],
            ]) ?>
        </div>

        <div class="col-md-12">
            <?= $form->field($model, 'gia_tri')->textarea([
                'rows' => 2,
                'placeholder' => 'Nhập giá trị / thông số chi tiết...',
            ]) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'so_luong')->textInput([
                'type' => 'number',
                'step' => 'any',
                'min' => 0,
                'placeholder' => '1',
            ]) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'don_vi_tinh')->textInput([
                'maxlength' => true,
                'placeholder' => 'Cái, Thanh, Ổ, Bộ...',
            ]) ?>
        </div>

        <div class="col-md-12">
            <?= $form->field($model, 'ghi_chu')->textarea([
                'rows' => 2,
                'placeholder' => 'Ghi chú thêm (nếu có)...',
            ]) ?>
        </div>
    </div>

    <?php if (!Yii::$app->request->isAjax): ?>
        <div class="form-group mt-2">
            <?= Html::submitButton($model->isNewRecord ? 'Thêm mới' : 'Cập nhật', [
                'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary',
            ]) ?>
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>

</div>
