<?php

use app\widgets\CardWidget;
use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\ChiTiet */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="chi-tiet-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php CardWidget::begin(['title' => 'THÔNG TIN DANH MỤC CHI TIẾT CỦA TÀI SẢN']) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'loai_chi_tiet_id')->dropDownList(app\modules\taisan\models\LoaiChiTiet::getList(), ['prompt' => '-Chọn-']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'nhom_chi_tiet_id')->dropDownList(app\modules\taisan\models\NhomChiTiet::getList(), ['prompt' => '-Chọn-']) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'ten_chi_tiet')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'ghi_chu')->textarea(['rows' => 3]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'default_in_parent')->checkbox() ?>
        </div>

    </div>
    <?php if (!Yii::$app->request->isAjax) { ?>
        <div class="form-group">
            <?= Html::submitButton($model->isNewRecord ? 'Thêm mới' : 'Cập nhật', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        </div>
    <?php } ?>

    <?php CardWidget::end(); ?>

    <?php ActiveForm::end(); ?>

</div>