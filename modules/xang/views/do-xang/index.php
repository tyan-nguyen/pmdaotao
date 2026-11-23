<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;
use cangak\ajaxcrud\CrudAsset;
use cangak\ajaxcrud\BulkButtonWidget;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\xang\models\search\DoXangSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sổ nhật ký đổ xăng';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);
?>

<div class="do-xang-index">

    <!-- Form tìm kiếm nâng cao -->
    <?= $this->render('_search', ['model' => $searchModel]) ?>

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
            /* 'toolbar' => [
                [
                    'content' =>
                    Html::a('<i class="fa fa-plus"></i> Thêm mới đổ xăng', ['create'], [
                        'role' => 'modal-remote',
                        'title' => 'Thêm mới lượt đổ xăng',
                        'class' => 'btn btn-primary'
                    ]) . ' ' .
                        Html::a('<i class="fa fa-sync"></i> Tải lại', [''], [
                            'data-pjax' => 1,
                            'class' => 'btn btn-outline-secondary',
                            'title' => 'Tải lại danh sách'
                        ]) . ' ' .
                        '{toggleData}'
                ],
            ], */
            'toolbar' => [
                [
                    'content' =>

                    Html::a(
                        '<i class="fas fa fa-plus" aria-hiddi="true"></i> Thêm lượt đổ xăng/dầu',
                        ['create'],
                        ['role' => 'modal-remote', 'title' => 'Thêm mới', 'class' => 'btn btn-primary']
                    ) .
                        '
                    <div class="dropdown">
						<button aria-expanded="false" aria-haspopup="true" class="btn dropdown-toggle" data-bs-toggle="dropdown" type="button"><i class="fa fa-navicon"></i></button>
						<div class="dropdown-menu tx-13" style="">
							<h6 class="dropdown-header tx-uppercase tx-11 tx-bold bg-info tx-spacing-1">
								Chọn chức năng</h6>'
                        .
                        Html::a(
                            '<i class="fas fa fa-plus" aria-hiddi="true"></i> Thêm mới',
                            ['create'],
                            ['role' => 'modal-remote', 'title' => 'Thêm mới', 'class' => 'dropdown-item']
                        )
                        .
                        Html::a(
                            '<i class="fas fa fa-sync" aria-hidden="true"></i> Tải lại',
                            [''],
                            ['data-pjax' => 1, 'class' => 'dropdown-item', 'title' => 'Tải lại']
                        )
                        .
                        Html::a(
                            '<i class="fas fa fa-trash" aria-hidden="true"></i>&nbsp; Xóa danh sách',
                            ["bulkdelete"],
                            [
                                'class' => 'dropdown-item text-secondary',
                                'role' => 'modal-remote-bulk',
                                'data-confirm' => false,
                                'data-method' => false, // for overide yii data api
                                'data-request-method' => 'post',
                                'data-confirm-title' => 'Xác nhận xóa?',
                                'data-confirm-message' => 'Bạn có chắc muốn xóa?'
                            ]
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
    'dialogOptions' => ['class' => 'modal-xl'],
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
    function initFancyboxDoXang() {
        if (typeof Fancybox !== 'undefined') {
            Fancybox.bind('[data-fancybox="gallery"]', {});
            Fancybox.bind('[data-fancybox]', {});
        }
    }
    $(document).ready(function() {
        initFancyboxDoXang();
    });
    $(document).on('pjax:success', function() {
        initFancyboxDoXang();
    });
</script>