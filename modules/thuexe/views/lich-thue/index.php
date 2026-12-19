<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;
use cangak\ajaxcrud\CrudAsset;
use cangak\ajaxcrud\BulkButtonWidget;
use yii\widgets\Pjax;
use app\modules\thuexe\models\LichThue;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\thuexe\models\search\LichThueSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Lịch thuê xe';
$this->params['breadcrumbs'][] = $this->title;
Yii::$app->params['showSearch'] = true;
Yii::$app->params['showView'] = true;
//CrudAsset::register($this);

?>

<style>
    #crud-datatable-togdata-page {
        border: 0px !important;
    }

    /*an add xử lý 2 select bị đè lên nhau khi open*/
    /* .select2-container {
    z-index: 9999 !important;
}
.select2-dropdown {
    z-index: 9999 !important;
}*/
    /*end -- an add xử lý 2 select bị đè lên nhau khi open*/
    .trang-thai-khachle {
        color: blue !important;
    }

    .tien-thua {
        color: red !important;
    }

    .tien-du {
        color: blue !important;
    }

    tr.lich-huy-row>td:not(.no-strike),
    tr.lich-huy-row>td:not(.no-strike) span:not(.badge),
    tr.lich-huy-row>td:not(.no-strike) a:not(.dropdown-item) {
        text-decoration: line-through !important;
        color: #8c959f !important;
    }

    /* 1. Thiết lập chiều cao cố định cho cả 2 trạng thái */
    .double-scroll-wrapper::-webkit-scrollbar,
    .kv-grid-container::-webkit-scrollbar {
        height: 14px;
    }

    /* 2. Phần nền (Track) */
    .double-scroll-wrapper::-webkit-scrollbar-track,
    .kv-grid-container::-webkit-scrollbar-track {
        background: transparent;
    }

    /* 3. Cục kéo (Thumb) */
    .double-scroll-wrapper::-webkit-scrollbar-thumb,
    .kv-grid-container::-webkit-scrollbar-thumb {
        background-color: #eae9f1;
        border-radius: 20px;
        border: 4px solid #ffffff;
        transition: all 0.4s ease-in-out;
    }

    /* 4. Khi Hover vào vùng chứa (Container) */
    .double-scroll-wrapper:hover::-webkit-scrollbar-thumb,
    .kv-grid-container:hover::-webkit-scrollbar-thumb {
        background-color: #b3b1b1;
        border: 1px solid #ffffff;
    }
</style>

<?php if (Yii::$app->params['showSearch']): ?><div class="card border-default" id="divFilterExtend">
        <div class="card-header rounded-bottom-0 card-header text-dark" id="simple">
            <h5 class="mt-2"><i class="fe fe-search"></i> Tìm kiếm</h5>
        </div>
        <div class="card-body">
            <div class="expanel expanel-default">
                <div class="expanel-body">
                    <?php
                    echo $this->render("_search", ["model" => $searchModel]);
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php Pjax::begin([
    'id' => 'myGrid',
    'timeout' => 10000,
    'formSelector' => '.myFilterForm'
]); ?>

<div class="lich-thue-index">
    <div id="ajaxCrudDatatable">
        <?= GridView::widget([
            'id' => 'crud-datatable',
            'dataProvider' => $dataProvider,
            //'filterModel' => $searchModel,
            'containerOptions' => [
                'style' => 'min-height:500px;',
                'class' => 'kv-grid-container'
            ],
            'pjax' => true,
            'showPageSummary' => true,
            'rowOptions' => function ($model) {
                if ($model->trang_thai === LichThue::TT_HUYLICH) {
                    return ['class' => 'lich-huy-row'];
                }
                return [];
            },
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
                            '<i class="fas fa fa-plus" aria-hiddi="true"></i> Thêm (Học viên trường)',
                            ['create?type=hocvien'],
                            ['role' => 'modal-remote', 'title' => 'Thêm mới (Học viên trường)', 'class' => 'dropdown-item']
                        )
                        .
                        Html::a(
                            '<i class="fas fa fa-plus" aria-hiddi="true"></i> Thêm (Khách ngoài)',
                            ['create?type=khachngoai'],
                            ['role' => 'modal-remote', 'title' => 'Thêm mới (Khách ngoài)', 'class' => 'dropdown-item']
                        )
                        .
                        Html::a(
                            '<i class="fas fa fa-plus" aria-hiddi="true"></i> Thêm (Liên kết)',
                            ['create?type=lienket'],
                            ['role' => 'modal-remote', 'title' => 'Thêm mới (Liên kết)', 'class' => 'dropdown-item']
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

                        . '<li><hr class="dropdown-divider"></li>'
                        . Html::a(
                            '<i class="fas fa-clipboard-list"></i> In DS theo ca',
                            ['report/rp-theo-ca'],
                            ['role' => 'modal-remote', 'title' => 'In DS theo ca', 'class' => 'dropdown-item']
                        )
                        . '<li><hr class="dropdown-divider"></li>'
                        . Html::a(
                            '<i class="fas fa-clipboard-list"></i> In Doanh thu theo xe',
                            ['report/rp-theo-xe'],
                            ['role' => 'modal-remote', 'title' => 'In Doanh thu theo xe', 'class' => 'dropdown-item']
                        )
                        . '<li><hr class="dropdown-divider"></li>'
                        . Html::a(
                            '<i class="fas fa-clock"></i> Thống kê giờ xe chạy',
                            ['report/rp-gio-xe-chay'],
                            ['role' => 'modal-remote', 'title' => 'Thống kê giờ xe chạy', 'class' => 'dropdown-item']
                        )
                        .
                        '
						</div>
					</div>
                    ' .
                        '{toggleData}' .
                        '{export}'
                ],
            ],
            'striped' => false,
            'condensed' => true,
            'responsive' => true,
            'perfectScrollbar' => true,
            'panelHeadingTemplate' => '<div style="width:100%;"><div class="float-start mt-2 text-primary">{title}</div> <div class="float-end">{toolbar}</div></div>',
            'panelFooterTemplate' => '<div style="width:100%;"><div class="float-start">{summary}</div><div class="float-end">{pager}</div></div>',
            'summary' => 'Tổng: {totalCount} dòng dữ liệu',
            'panel' => [
                'headingOptions' => ['class' => 'card-header rounded-bottom-0 card-header text-dark'],
                'heading' => '<i class="typcn typcn-folder-open"></i> LỊCH THUÊ XE',
                'before' => false,
            ],
            'export' => [
                'fontAwesome' => true,
                'showConfirmAlert' => false,
                'target' => GridView::TARGET_BLANK, // xuất ra tab mới
                'filename' => 'ds_hoc_vien' . date('Y-m-d'), // tên file export mặc định
                'options' => [
                    'class' => 'btn'
                ]
            ],
            'exportConfig' => [
                GridView::EXCEL => [
                    'label' => 'Xuất Excel',
                    'filename' => 'ds_thue_xe_cam_bien_' . date('Y-m-d'),
                    'options' => ['title' => 'Danh sách thuê xe cảm biến'],
                    'config' => [
                        'worksheet' => 'Danh sách',
                        'cssFile' => '', // nếu cần
                    ],
                ],
                GridView::PDF => [
                    'label' => 'Xuất PDF',
                    'filename' => 'ds_thue_xe_cam_bien_' . date('Y-m-d'),
                    'options' => ['title' => 'Danh sách thuê xe cảm biến'],
                    'config' => [
                        'methods' => [
                            'SetHeader' => ['DANH SÁCH THUÊ XE|DANH SÁCH|Xuất ngày: ' . date("d/m/Y")],
                            'SetFooter' => ['|Trang {PAGENO}|'],
                        ],
                        'options' => [
                            'title' => 'Danh sách thuê xe cảm biến',
                            'subject' => 'Xuất file PDF',
                            'keywords' => 'export, pdf,',
                        ],
                    ],
                ],
            ],
        ]) ?>
    </div>
</div>

<?php Pjax::end(); ?>

<?php Modal::begin([
    'options' => [
        'id' => 'ajaxCrudModal',
        'tabindex' => false // important for Select2 to work properly
    ],
    'dialogOptions' => ['class' => 'modal-xl modal-xxl'],
    'closeButton' => ['label' => '<span aria-hidden=\'true\'>×</span>'],
    'id' => 'ajaxCrudModal',
    'footer' => '', // always need it for jquery plugin
]) ?>

<?php Modal::end(); ?>

<?php Modal::begin([
    'options' => [
        'id' => 'ajaxCrudModal2',
        'tabindex' => false // important for Select2 to work properly
    ],
    'dialogOptions' => ['class' => 'modal-xs modal-dialog-centered'],
    'closeButton' => ['label' => '<span aria-hidden=\'true\'>×</span>'],
    'id' => 'ajaxCrudModal2',
    'footer' => '', // always need it for jquery plugin
]) ?>

<?php Modal::end(); ?>

<?php
$js = <<<JS
    function addDoubleScroll() {
        var container = $('.kv-grid-container');
        if (!container.length) return;
        $('.double-scroll-wrapper').remove();

        var tableWidth = container.find('table').outerWidth();
        var topScroll = $('<div class="double-scroll-wrapper" style="overflow-x:auto; overflow-y:hidden; height:20px; width:100%;">' +
                          '<div style="width:' + tableWidth + 'px; height:20px;"></div></div>');

        container.before(topScroll);

        topScroll.on('scroll', function() {
            container.scrollLeft(topScroll.scrollLeft());
        });
        container.off('scroll.doubleScroll').on('scroll.doubleScroll', function() {
            topScroll.scrollLeft(container.scrollLeft());
        });
    }

    addDoubleScroll();

    $(document).off('pjax:complete.doubleScroll').on('pjax:complete.doubleScroll', function() {
        addDoubleScroll();
    });
    $(window).off('resize.doubleScroll').on('resize.doubleScroll', function() {
        addDoubleScroll();
    });
JS;
$this->registerJs($js);
?>