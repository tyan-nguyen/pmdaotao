<?php

use kartik\select2\Select2;
use yii\bootstrap5\Html;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $parent app\modules\taisan\models\TaiSan */
/* @var $candidates array */
?>

<style>
    #ajaxCrudModal2 .modal-body {
        position: relative;
    }

    .attach-children-form .select2-container {
        width: 100% !important;
    }
</style>

<div class="attach-children-form">
    <?php $form = ActiveForm::begin(); ?>

    <?php if (!empty($candidates)): ?>
        <div class="mb-2">
            <label class="form-label fw-bold">Chọn tài sản thành phần để gắn vào <span class="text-primary"><?= Html::encode($parent->ten_tai_san) ?></span></label>
            <?= Select2::widget([
                'name' => 'child_ids',
                'data' => $candidates,
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Tìm theo mã hoặc tên tài sản (chưa có tài sản cha)...',
                    'multiple' => true,
                    'id' => 'select2-attach-children',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => new JsExpression('$("#ajaxCrudModal2 .modal-body").length ? $("#ajaxCrudModal2 .modal-body") : $(document.body)'),
                ],
            ]) ?>
            <small class="text-muted d-block mt-1">
                <i class="fa fa-info-circle me-1"></i> Chỉ hiển thị các tài sản độc lập hiện chưa gắn vào tài sản cha nào khác.
            </small>
        </div>
    <?php else: ?>
        <div class="alert alert-warning mb-0">
            <i class="fa fa-exclamation-triangle me-1"></i>
            Hiện không có tài sản độc lập nào khả dụng để gắn (tất cả tài sản khác đã có tài sản cha hoặc chưa được tạo).
            Anh/chị có thể bấm nút <strong>+ Tạo mới tài sản con</strong> để thêm mới trực tiếp.
        </div>
    <?php endif; ?>

    <?php ActiveForm::end(); ?>
</div>
