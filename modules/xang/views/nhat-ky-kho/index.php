<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;
use cangak\ajaxcrud\CrudAsset;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\xang\models\search\NhatKyKhoXangSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Nhật ký biến động kho xăng dầu';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);
?>

<div class="nhat-ky-kho-index">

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
                'heading' => '<i class="typcn typcn-folder-open"></i> LỊCH SỬ BIẾN ĐỘNG KHO',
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