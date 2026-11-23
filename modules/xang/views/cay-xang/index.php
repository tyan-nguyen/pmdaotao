<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;
use cangak\ajaxcrud\CrudAsset;
use cangak\ajaxcrud\BulkButtonWidget;
use yii\widgets\Pjax;

Yii::$app->params['showSearch'] = false;
Yii::$app->params['showExport'] = false;
Yii::$app->params['showView'] = true;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\xang\models\search\CayXangSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Danh sách cây xăng';
$this->params['breadcrumbs'][] = $this->title;

//CrudAsset::register($this);
?>

<?php Pjax::begin([
    'id' => 'myGrid',
    'timeout' => 10000,
    'formSelector' => '.myFilterForm'
]);  ?>

<div class="cay-xang-index">
    <div id="ajaxCrudDatatable">
        <?= GridView::widget([
            'id' => 'crud-datatable',
            'dataProvider' => $dataProvider,
            //'filterModel' => $searchModel,
            'pjax' => true,
            'columns' => require(__DIR__ . '/_columns.php'),
            /* 'toolbar' => [
                [
                    'content' =>
                    Html::a('<i class="fa fa-plus"></i> Thêm mới cây xăng', ['create'], [
                        'role' => 'modal-remote',
                        'title' => 'Thêm mới cây xăng',
                        'class' => 'btn btn-primary'
                    ]) . ' ' .
                        Html::a('<i class="fa fa-sync"></i> Tải lại', [''], [
                            'data-pjax' => 1,
                            'class' => 'btn btn-outline-secondary',
                            'title' => 'Tải lại'
                        ]) . ' ' .
                        '{toggleData}' . ' ' .
                        '{export}'
                ],
            ], */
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
                'heading' => '<i class="typcn typcn-folder-open"></i> DANH SÁCH CÂY XĂNG',
                'before' => false,
            ],
            'export' => [
                'options' => [
                    'class' => 'btn'
                ]
            ]
        ]) ?>
    </div>
</div>

<?php Pjax::end();  ?>

<?php Modal::begin([
    'id' => 'ajaxCrudModal',
    'options' => ['tabindex' => false],
    'dialogOptions' => ['class' => 'modal-lg'],
    'closeButton' => ['label' => '<span aria-hidden=\'true\'>×</span>'],
    'footer' => '',
]) ?>
<?php Modal::end(); ?>