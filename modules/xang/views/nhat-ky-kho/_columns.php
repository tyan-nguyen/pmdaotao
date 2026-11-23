<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;
use app\modules\xang\models\NhatKyKhoXang;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '35px',
        'header' => 'STT',
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => '',
        'template' => '{view}',
        'dropdown' => true,
        'dropdownOptions' => ['class' => 'float-right'],
        'dropdownButton' => [
            'label' => '<i class="fe fe-settings floating"></i>',
            'class' => 'btn dropdown-toggle p-0'
        ],
        'vAlign' => 'middle',
        'width' => '20px',
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'viewOptions' => [
            'role' => 'modal-remote',
            'title' => 'View',
            'title' => 'Xem',
            'class' => 'btn ripple btn-primary btn-sm',
            'data-bs-placement' => 'top',
            'data-bs-toggle' => 'tooltip-primary'
        ],
        'updateOptions' => [
            'role' => 'modal-remote',
            'title' => 'Sửa',
            'class' => 'btn ripple btn-info btn-sm',
            'data-bs-placement' => 'top',
            'data-bs-toggle' => 'tooltip-info'
        ],
        'deleteOptions' => [
            'role' => 'modal-remote',
            'title' => 'Xóa',
            'data-confirm' => false,
            'data-method' => false, // for overide yii data api
            'data-request-method' => 'post',
            'data-toggle' => 'tooltip',
            'data-confirm-title' => 'Xác nhận xóa dữ liệu?',
            'data-confirm-message' => 'Bạn có chắc chắn thực hiện hành động này?',
            'class' => 'btn ripple btn-secondary btn-sm',
            'data-bs-placement' => 'top',
            'data-bs-toggle' => 'tooltip-secondary'
        ],
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'thoi_gian_thuc_hien',
        'width' => '135px',
        'value' => function ($model) {
            return $model->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($model->thoi_gian_thuc_hien)) : '';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'id_cay_xang',
        'value' => function ($model) {
            return $model->cayXang ? $model->cayXang->ten_cay_xang : '';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'header' => 'Loại nhiên liệu',
        'format' => 'raw',
        'width' => '130px',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            return $model->cayXang ? $model->cayXang::getLoaiNhienLieuBadge($model->cayXang->loai_nhien_lieu) : '';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'loai_thao_tac',
        'format' => 'raw',
        'width' => '130px',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            return NhatKyKhoXang::getLoaiThaoTacBadge($model->loai_thao_tac);
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'so_ton_truoc',
        'width' => '120px',
        'contentOptions' => ['class' => 'text-end'],
        'headerOptions' => ['class' => 'text-end'],
        'value' => function ($model) {
            return number_format((float)$model->so_ton_truoc, 2);
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'so_lit_thay_doi',
        'format' => 'raw',
        'width' => '130px',
        'contentOptions' => ['class' => 'text-end'],
        'headerOptions' => ['class' => 'text-end'],
        'value' => function ($model) {
            return $model->getSoLitThayDoiFormat();
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'so_ton_sau',
        'format' => 'raw',
        'width' => '130px',
        'contentOptions' => ['class' => 'text-end'],
        'headerOptions' => ['class' => 'text-end'],
        'value' => function ($model) {
            return $model->getSoTonSauFormat();
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'ma_chung_tu',
        'format' => 'raw',
        'width' => '130px',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            return $model->ma_chung_tu ? '<span class="">' . Html::encode($model->ma_chung_tu) . '</span>' : '';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'nguoi_thuc_hien',
        'value' => function ($model) {
            return $model->nguoiThucHien ? $model->nguoiThucHien->ho_ten : '';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'ghi_chu',
    ],
];
