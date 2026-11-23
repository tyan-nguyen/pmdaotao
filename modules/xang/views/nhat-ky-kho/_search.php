<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\date\DatePicker;
use app\modules\xang\models\CayXang;
use app\modules\xang\models\NhatKyKhoXang;
use app\modules\user\models\User;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\search\NhatKyKhoXangSearch */
/* @var $form yii\widgets\ActiveForm */

$listCayXang = CayXang::getListCayXang();
$listUser = User::getList();
?>

<style>
    .nhat-ky-kho-search .select2-container {
        width: 100% !important;
    }
</style>

<div class="nhat-ky-kho-search mb-3">

    <div class="card border-default">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 text-primary"><i class="fa fa-filter me-1"></i> Bộ lọc lịch sử biến động kho & Báo cáo</h6>
        </div>
        <div class="card-body py-3">
            <?php $form = ActiveForm::begin([
                'action' => ['/xang/nhat-ky-kho/index'],
                'method' => 'get',
                'options' => [
                    'data-pjax' => 1,
                    'class' => 'myFilterForm',
                    'id' => 'form-filter-kho-xang'
                ],
            ]); ?>

            <div class="row g-2">
                <div class="col-lg-2 col-md-3">
                    <label class="form-label small mb-1">Từ ngày</label>
                    <?= DatePicker::widget([
                        'model' => $model,
                        'attribute' => 'tu_ngay',
                        'options' => ['placeholder' => 'dd/mm/yyyy', 'autocomplete' => 'off'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd/mm/yyyy',
                            'todayHighlight' => true,
                        ]
                    ]) ?>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label small mb-1">Đến ngày</label>
                    <?= DatePicker::widget([
                        'model' => $model,
                        'attribute' => 'den_ngay',
                        'options' => ['placeholder' => 'dd/mm/yyyy', 'autocomplete' => 'off'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd/mm/yyyy',
                            'todayHighlight' => true,
                        ]
                    ]) ?>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label small mb-1">Cây xăng</label>
                    <?= Select2::widget([
                        'model' => $model,
                        'attribute' => 'id_cay_xang',
                        'data' => $listCayXang,
                        'options' => ['placeholder' => '-- Tất cả cây xăng --'],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'width' => '100%',
                        ]
                    ]) ?>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label small mb-1">Loại thao tác</label>
                    <?= Html::activeDropDownList($model, 'loai_thao_tac', [
                        '' => '-- Tất cả thao tác --',
                        NhatKyKhoXang::THAO_TAC_NHAP_KHO => 'Nhập kho',
                        NhatKyKhoXang::THAO_TAC_KIEM_KE => 'Kiểm kê kho',
                        NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG => 'Xuất đổ xăng',
                    ], ['class' => 'form-select']) ?>
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="form-label small mb-1">Mã chứng từ / Hóa đơn</label>
                    <?= Html::activeTextInput($model, 'ma_chung_tu', [
                        'class' => 'form-control',
                        'placeholder' => 'Tìm theo số HĐ, biên bản...'
                    ]) ?>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                <div>
                    <?= Html::submitButton('<i class="fa fa-search me-1"></i> Tìm kiếm', ['class' => 'btn btn-primary btn-sm me-1']) ?>
                    <?= Html::a('<i class="fa fa-refresh me-1"></i> Xóa lọc', ['/xang/nhat-ky-kho/index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                </div>

                <div>
                    <!--  <?= Html::button('<i class="fa fa-file-excel-o me-1"></i> Xuất Excel', [
                                'class' => 'btn btn-success btn-sm me-1',
                                'id' => 'btn-export-khoxang',
                                'title' => 'Xuất dữ liệu theo bộ lọc ra Excel'
                            ]) ?> -->
                    <?= Html::button('<i class="fa fa-print me-1"></i> In danh sách', [
                        'class' => 'btn btn-info btn-sm text-white',
                        'id' => 'btn-print-khoxang',
                        'title' => 'Mở giao diện in báo cáo'
                    ]) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>

<script>
    $(document).ready(function() {
        $('#btn-export-khoxang').off('click').on('click', function(e) {
            e.preventDefault();
            var form = $('#form-filter-kho-xang');
            var params = form.serialize();
            window.location.href = '<?= Url::to(['/xang/nhat-ky-kho/export']) ?>?' + params;
        });

        $('#btn-print-khoxang').off('click').on('click', function(e) {
            e.preventDefault();
            var form = $('#form-filter-kho-xang');
            var params = form.serialize();
            window.open('<?= Url::to(['/xang/nhat-ky-kho/print']) ?>?' + params, '_blank');
        });
    });
</script>