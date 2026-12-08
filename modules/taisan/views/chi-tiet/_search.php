<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\ChiTiet */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="chi-tiet-search">

  <?php $form = ActiveForm::begin([
    'id' => 'myFilterForm',
    'method' => 'post',
    'options' => [
      'class' => 'myFilterForm'
    ]
  ]); ?>
  <div class="row">
    <div class="col-md-2">
      <?= $form->field($model, 'loai_chi_tiet_id')->dropDownList(app\modules\taisan\models\LoaiChiTiet::getList(), ['prompt' => '-Tất cả-']) ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'nhom_chi_tiet_id')->dropDownList(app\modules\taisan\models\NhomChiTiet::getList(), ['prompt' => '-Tất cả-']) ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'ten_chi_tiet')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-md-3">
      <?= $form->field($model, 'ghi_chu')->textInput() ?>
    </div>
    <div class="col-md-3">
      <br />
      <?= Html::submitButton('Tìm kiếm', ['class' => 'btn btn-primary', 'style' => 'margin-top:5px']) ?>
      <?= Html::resetButton('Xóa tìm kiếm', ['class' => 'btn btn-outline-secondary', 'style' => 'margin-top:5px']) ?>
    </div>
  </div>

  <?php ActiveForm::end(); ?>

</div>