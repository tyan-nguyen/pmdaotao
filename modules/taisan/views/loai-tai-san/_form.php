<?php

use app\modules\taisan\models\LoaiTaiSan;
use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\LoaiTaiSan */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="loai-tai-san-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'ghi_chu')->textarea(['rows' => 6]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'loaiChiTietIds')->checkboxList(
                LoaiTaiSan::getListLoaiChiTiet(),
                [
                    'item' => function ($index, $label, $name, $checked, $value) {
                        return Html::tag(
                            'div',
                            Html::checkbox(
                                $name,
                                $checked,
                                [
                                    'value' => $value,
                                    'label' => Html::encode($label),
                                    'class' => 'form-check-input',
                                ]
                            ),
                            ['class' => 'form-check mb-2']
                        );
                    },
                ]
            ) ?>
            <?php /* $form->field($model, 'loaiChiTietIds')->checkboxList(
                LoaiTaiSan::getListLoaiChiTiet()
            ) */ ?>
        </div>
    </div>
    <?php if (!Yii::$app->request->isAjax) { ?>
        <div class="form-group">
            <?= Html::submitButton($model->isNewRecord ? 'Thêm mới' : 'Cập nhật', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        </div>
    <?php } ?>

    <?php ActiveForm::end(); ?>

</div>