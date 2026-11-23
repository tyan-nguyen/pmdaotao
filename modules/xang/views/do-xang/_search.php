<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\date\DatePicker;
use app\modules\xang\models\CayXang;
use app\models\PtxXe;
use app\modules\user\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\xang\models\search\DoXangSearch */
/* @var $form yii\widgets\ActiveForm */

$listCayXang = CayXang::getListCayXang();
$listXe = ArrayHelper::map(
    PtxXe::find()->orderBy(['bien_so_xe' => SORT_ASC])->all(),
    'id',
    function ($item) {
        return $item->bien_so_xe . ($item->hieu_xe ? ' (' . $item->hieu_xe . ')' : '');
    }
);
$listUser = User::getList();
?>

<style>
    .do-xang-search .select2-container {
        width: 100% !important;
    }
</style>

<div class="do-xang-search mb-3">

    <div class="card border-default">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 text-primary"><i class="fa fa-filter me-1"></i> Bộ lọc tìm kiếm & Xuất dữ liệu</h6>
        </div>
        <div class="card-body py-3">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => [
                    'data-pjax' => 1,
                    'class' => 'myFilterForm',
                    'id' => 'form-filter-do-xang'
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

                <div class="col-lg-2 col-md-3">
                    <label class="form-label small mb-1">Cây xăng</label>
                    <?= Select2::widget([
                        'model' => $model,
                        'attribute' => 'id_cay_xang',
                        'data' => $listCayXang,
                        'options' => ['placeholder' => '-- Tất cả cây xăng --', 'class' => 'form-control dropdown-with-arrow'],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'width' => '100%',
                        ],
                    ]) ?>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label small mb-1">Xe đổ xăng</label>
                    <?= Select2::widget([
                        'model' => $model,
                        'attribute' => 'id_xe',
                        'data' => $listXe,
                        'options' => ['placeholder' => '-- Tất cả xe --', 'class' => 'form-control dropdown-with-arrow'],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'width' => '100%',
                        ],
                    ]) ?>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label small mb-1">Nhân viên lái xe</label>
                    <?= Select2::widget([
                        'model' => $model,
                        'attribute' => 'id_nhan_vien',
                        'data' => $listUser,
                        'options' => ['placeholder' => '-- Tất cả nhân viên --', 'class' => 'form-control dropdown-with-arrow'],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'width' => '100%',
                        ],
                    ]) ?>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label small mb-1">Trạng thái xác nhận</label>
                    <?= Html::activeDropDownList($model, 'trang_thai_xac_nhan', [
                        '' => '-- Tất cả --',
                        'MOI' => 'Chờ xác nhận (Mới)',
                        'DA_XAC_NHAN' => 'Đã xác nhận',
                        'KHONG_XAC_NHAN' => 'Không xác nhận',
                    ], ['class' => 'form-select']) ?>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                <div>
                    <?= Html::submitButton('<i class="fa fa-search me-1"></i> Tìm kiếm', ['class' => 'btn btn-primary btn-sm me-1']) ?>
                    <?= Html::a('<i class="fa fa-refresh me-1"></i> Xóa lọc', ['index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                </div>

                <div>
                    <!--<?= Html::button('<i class="fa fa-file-excel-o me-1"></i> Xuất Excel', [
                            'class' => 'btn btn-success btn-sm me-1',
                            'id' => 'btn-export-doxang',
                            'title' => 'Xuất dữ liệu theo bộ lọc hiện tại ra Excel'
                        ]) ?>-->
                    <?= Html::button('<i class="fa fa-print me-1"></i> In danh sách', [
                        'class' => 'btn btn-info btn-sm text-white',
                        'id' => 'btn-print-doxang',
                        'title' => 'Mở giao diện in danh sách theo khổ giấy A4'
                    ]) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>

<script>
    $(document).ready(function() {
        $('#btn-export-doxang').off('click').on('click', function(e) {
            e.preventDefault();
            var form = $('#form-filter-do-xang');
            var params = form.serialize();
            window.location.href = '<?= Url::to(['/xang/do-xang/export']) ?>?' + params;
        });

        $('#btn-print-doxang').off('click').on('click', function(e) {
            e.preventDefault();
            var form = $('#form-filter-do-xang');
            var params = form.serialize();
            window.open('<?= Url::to(['/xang/do-xang/print']) ?>?' + params, '_blank');
        });
    });
</script>