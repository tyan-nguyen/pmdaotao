<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;
use cangak\ajaxcrud\CrudAsset;
use yii\widgets\Pjax;
use kartik\date\DatePicker;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\xang\models\search\XacNhanDoXangSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Xác nhận nhật ký đổ xăng';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);
?>

<div class="xac-nhan-index">

    <!-- Bộ lọc nhanh trạng thái & thời gian -->
    <div class="card border-default mb-3">
        <div class="card-body py-2">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => [
                    'data-pjax' => 1,
                    'class' => 'myFilterForm',
                    'id' => 'form-filter-xac-nhan'
                ],
            ]); ?>

            <div class="row g-2 align-items-center">
                <div class="col-lg-3 col-md-4">
                    <label class="form-label small mb-1 fw-bold">Trạng thái xác nhận</label>
                    <?= Html::activeDropDownList($searchModel, 'trang_thai_xac_nhan', [
                        '' => '-- Tất cả trạng thái --',
                        'MOI' => '⏳ Chờ xác nhận (Mới)',
                        'DA_XAC_NHAN' => '✅ Đã xác nhận',
                        'KHONG_XAC_NHAN' => '❌ Không xác nhận',
                    ], ['class' => 'form-select form-select-sm', 'onchange' => '$(this).closest("form").submit()']) ?>
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="form-label small mb-1">Từ ngày</label>
                    <?= DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'tu_ngay',
                        'options' => ['placeholder' => 'dd/mm/yyyy', 'autocomplete' => 'off', 'class' => 'form-control-sm'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd/mm/yyyy',
                            'todayHighlight' => true,
                        ]
                    ]) ?>
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="form-label small mb-1">Đến ngày</label>
                    <?= DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'den_ngay',
                        'options' => ['placeholder' => 'dd/mm/yyyy', 'autocomplete' => 'off', 'class' => 'form-control-sm'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd/mm/yyyy',
                            'todayHighlight' => true,
                        ]
                    ]) ?>
                </div>

                <div class="col-lg-3 col-md-2 mt-auto">
                    <?= Html::submitButton('<i class="fa fa-search me-1"></i> Tìm kiếm', ['class' => 'btn btn-primary btn-sm me-1']) ?>
                    <?= Html::a('<i class="fa fa-refresh"></i>', ['index'], ['class' => 'btn btn-outline-secondary btn-sm', 'title' => 'Xóa lọc']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <?php Pjax::begin([
        'id' => 'myGrid',
        'timeout' => 10000,
        'formSelector' => '.myFilterForm'
    ]); ?>

    <div id="ajaxCrudDatatable">
        <?= GridView::widget([
            'id' => 'crud-datatable',
            'dataProvider' => $dataProvider,
            'pjax' => true,
            'showPageSummary' => true,
            'columns' => require(__DIR__ . '/_columns.php'),
            'toolbar' => [
                [
                    'content' =>
                    '
                    <div class="dropdown">
						<button aria-expanded="false" aria-haspopup="true" class="btn dropdown-toggle" data-bs-toggle="dropdown" type="button"><i class="fa fa-navicon"></i></button>
						<div class="dropdown-menu tx-13" style="">
							<h6 class="dropdown-header tx-uppercase tx-11 tx-bold bg-info tx-spacing-1">
								Chọn chức năng</h6>'

                        .
                        Html::a(
                            '<i class="fas fa fa-sync" aria-hidden="true"></i> Tải lại',
                            [''],
                            ['data-pjax' => 1, 'class' => 'dropdown-item', 'title' => 'Tải lại']
                        )

                        .
                        '
						</div>
					</div>
                    ' .
                        '{export}'
                ],
            ],
            'striped' => false,
            'condensed' => true,
            'responsive' => false,
            'panelHeadingTemplate' => '<div style="width:100%;"><div class="float-start mt-2 text-primary">{title}</div> <div class="float-end">{toolbar}</div></div>',
            'panelFooterTemplate' => '<div style="width:100%;"><div class="float-start">{summary}</div><div class="float-end">{pager}</div></div>',
            'summary' => 'Tổng: {totalCount} dòng dữ liệu',
            'panel' => [
                'headingOptions' => ['class' => 'card-header rounded-bottom-0 card-header text-dark'],
                'heading' => '<i class="typcn typcn-folder-open"></i> DANH SÁCH ĐỔ XĂNG HÀNG NGÀY',
                'before' => false,
            ],
            'export' => [
                'options' => [
                    'class' => 'btn'
                ]
            ]
        ]) ?>
    </div>

    <?php Pjax::end(); ?>

</div>

<?php Modal::begin([
    'id' => 'ajaxCrudModal',
    'options' => ['tabindex' => false],
    'dialogOptions' => ['class' => 'modal-lg'],
    'closeButton' => ['label' => '<span aria-hidden=\'true\'>×</span>'],
    'footer' => '',
]) ?>
<?php Modal::end(); ?>

<style>
    .fancybox__container {
        z-index: 99999 !important;
    }
</style>

<script>
    function initFancyboxXacNhan() {
        if (typeof Fancybox !== 'undefined') {
            Fancybox.bind('[data-fancybox="gallery"]', {});
            Fancybox.bind('[data-fancybox]', {});
        }
    }
    $(document).ready(function() {
        initFancyboxXacNhan();
    });
    $(document).on('pjax:success', function() {
        initFancyboxXacNhan();
    });
</script>