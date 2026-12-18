<?php

use yii\helpers\Url;
use app\custom\CustomFunc;
use app\modules\thuexe\models\LichThue;
use yii\helpers\Html;
use app\modules\user\models\User;

return [
    /* [
        'class' => 'kartik\grid\CheckboxColumn',
        'width' => '20px',
    ], */
    /*[
        'class' => 'kartik\grid\ActionColumn',
        'header'=>'',
        'template' => '{chiTiet} {delete}',
        'dropdown' => true,
        'dropdownOptions' => ['class' => 'float-right'],
        'dropdownButton'=>[
            'label'=>'<i class="fe fe-settings floating"></i>',
            'class'=>'btn dropdown-toggle p-0'
        ],
        'vAlign'=>'middle',
        'width' => '20px',
        'urlCreator' => function($action, $model, $key, $index) {
            if ($action === 'chiTiet') {
                return Url::to(['update', 'id' => $key]);
            }
        	return Url::to([$action,'id'=>$key]);
        },
        'buttons' => [
            'chiTiet' => function ($url, $model, $key) {
            return Html::a('<i class="fa fa-folder-open"></i> Chi tiết', $url, [
                'title' => 'Xem chi tiết',
                'role' => 'modal-remote',
                'class' => 'btn ripple btn-warning dropdown-item',
                'data-bs-placement' => 'top',
                'data-bs-toggle' => 'tooltip',
            ]);
            },
        ],
        'visibleButtons' => [
            'view' => function ($model, $key, $index) {
                return Yii::$app->params['showView'];
            },
            'delete' => function ($model, $key, $index) {
                $user = User::getCurrentUser();
                // Only show delete button if user is admin
                return $user->superadmin;
            },
        ],
        'viewOptions'=>['role'=>'modal-remote','title'=>'View','title'=>'Xem',
               'class'=>'btn ripple btn-primary btn-sm',
              'data-bs-placement'=>'top',
              'data-bs-toggle'=>'tooltip-primary'],
        'updateOptions'=>['role'=>'modal-remote','title'=>'Sửa', 
            'class'=>'btn ripple btn-info btn-sm',
            'data-bs-placement'=>'top',
            'data-bs-toggle'=>'tooltip-info'],
        'deleteOptions'=>['role'=>'modal-remote','title'=>'Xóa', 
                      'data-confirm'=>false, 'data-method'=>false,// for overide yii data api
                      'data-request-method'=>'post',
                      'data-toggle'=>'tooltip',
                      'data-confirm-title'=>'Xác nhận xóa dữ liệu?',
                      'data-confirm-message'=>'Bạn có chắc chắn thực hiện hành động này?',
                       'class'=>'btn ripple btn-secondary btn-sm',
                       'data-bs-placement'=>'top',
                       'data-bs-toggle'=>'tooltip-secondary'], 

    ],*/
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
    ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'id',
    // ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'id_xe',
        'value' => function ($model) {
            return $model->xe ? $model->xe->tenXeShort2 : '';
        },
        'contentOptions' => function ($model) {
            return [
                'style' => 'width: 120px; min-width: 120px; max-width: 120px; white-space: normal;'
            ];
        },
        'headerOptions' => ['style' => 'width: 120px; min-width: 120px; max-width: 120px;'],
    ],
    /* [
        'class'=>'\kartik\grid\DataColumn',
        'attribute'=>'loai_giao_vien',
    ], */

    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'thoi_gian_bat_dau',
        'label' => 'ngày thuê',
        'value' => function ($model) {
            return CustomFunc::convertYMDHISToDMY($model->thoi_gian_bat_dau);
        },
        'contentOptions' => ['style' => 'text-align:center'],
        'width' => '100px',
        'pageSummary' => 'Tổng cộng',
        'pageSummaryOptions' => ['class' => 'text-right text-end'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'thoi_gian_bat_dau',
        'label' => 'Giờ BĐ',
        'value' => function ($model) {
            return CustomFunc::convertYMDHISToHI($model->thoi_gian_bat_dau);
        },
        'contentOptions' => ['style' => 'text-align:center'],

    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'thoi_gian_ket_thuc',
        'label' => 'Giờ KT',
        'value' => function ($model) {
            return CustomFunc::convertYMDHISToHI($model->thoi_gian_ket_thuc);
        },
        'contentOptions' => ['style' => 'text-align:center'],
        'width' => '50px',

    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'so_gio',
        'width' => '50px',
        'contentOptions' => ['style' => 'text-align:center'],
        'format' => ['decimal', 1],
        'pageSummary' => true,
        'pageSummaryOptions' => ['class' => 'text-center text-end'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'don_gia',
        'format' => ['decimal', 0],
        'contentOptions' => ['style' => 'text-align:right'],
        'value' => function ($model) {
            return $model->don_gia;
        },
        'width' => '70',

    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'label' => 'Thành tiền',
        'width' => '70',
        'value' => function ($model) {
            return $model->isLichTachCon() ? 0 : $model->tongTien;
        },
        'content' => function ($model) {
            if ($model->isLichTachCon()) {
                return '<span class="badge bg-light text-primary border">Theo lịch #' . (int)$model->id_lich_goc . '</span>';
            }
            return number_format((float)$model->tongTien, 0, ',', '.');
        },
        'contentOptions' => ['style' => 'text-align:right;font-weight:bold'],
        'format' => 'raw',
        'pageSummary' => true,
        'pageSummaryFormat' => ['decimal', 0],
        'pageSummaryOptions' => ['class' => 'text-right text-end'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'label' => 'Đã T.Toán',
        'width' => '70',
        'value' => function ($model) {
            return $model->isLichTachCon() ? 0 : $model->tienDaThanhToan;
        },
        'content' => function ($model) {
            if ($model->isLichTachCon()) {
                return '<span class="badge bg-light text-success border">Đã TT ở #' . (int)$model->id_lich_goc . '</span>';
            }
            return number_format((float)$model->tienDaThanhToan, 0, ',', '.');
        },
        'format' => 'raw',
        'pageSummary' => true,
        'pageSummaryFormat' => ['decimal', 0],
        'pageSummaryOptions' => ['class' => 'text-right text-end'],
        'contentOptions' => function ($model) {
            if ($model->isLichTachCon()) {
                return ['style' => 'text-align:right;'];
            }
            $cls = '';
            if ($model->tienDaThanhToan > $model->tongTien) {
                $cls = 'tien-thua';
            } else if ($model->tienDaThanhToan == $model->tongTien) {
                $cls = 'tien-du';
            }
            return ['class' => $cls, 'style' => 'text-align:right;font-weight:bold'];
        }
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'trang_thai',
        'value' => function ($model) {
            $html = LichThue::getDmTrangThaiLabelWithBadge($model->trang_thai);
            if ($model->isLichTachCon()) {
                $html .= '<div class="mt-1 small text-primary">Tách từ #' . (int)$model->id_lich_goc . '</div>';
            } elseif ($model->trang_thai === LichThue::TT_HUYLICH && !empty($model->ly_do_huy)) {
                $html .= '<div class="mt-1 small text-danger" title="' . Html::encode($model->ly_do_huy) . '">Lý do: ' . Html::encode(mb_strimwidth($model->ly_do_huy, 0, 40, '...')) . '</div>';
            }
            return $html;
        },
        'format' => 'raw',
        'contentOptions' => ['style' => 'text-align:center'],
    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'id_giao_vien',
        'value' => function ($model) {
            return $model->giaoVien ? $model->giaoVien->ho_ten : '';
        },
        'label' => 'Ng. hướng dẫn',
        'contentOptions' => function ($model) {
            return [
                'class' => 'trang-thai-' . strtolower($model->loai_giao_vien),
                'style' => 'width: 175px; min-width: 175px; max-width: 175px; white-space: normal;'
            ];
        },
        'headerOptions' => ['style' => 'width: 175px; min-width: 175px; max-width: 175px;'],
    ],
    /* [
        'class'=>'\kartik\grid\DataColumn',
        'attribute'=>'loai_khach_hang',
    ], */
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'id_khach_hang',
        'value' => function ($model) {
            return $model->khachHang ? $model->khachHang->ho_ten : '';
        },
        'contentOptions' => function ($model) {
            return [
                'class' => 'trang-thai-' . strtolower($model->loai_khach_hang),
                'style' => 'width: 175px; min-width: 175px; max-width: 175px; white-space: normal;'
            ];
        },
        'headerOptions' => ['style' => 'width: 175px; min-width: 175px; max-width: 175px;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'label' => 'SĐT',
        'value' => function ($model) {
            return $model->khachHang ? $model->khachHang->so_dien_thoai : '';
        },
        'contentOptions' => function ($model) {
            return ['class' => 'trang-thai-' . strtolower($model->loai_khach_hang), 'style' => 'text-align:center'];
        },
        'width' => '100px'
    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'thoi_gian_tao',
        'label' => 'Ngày tạo',
        'value' => function ($model) {
            return CustomFunc::convertYMDHISToDMY($model->thoi_gian_tao);
        },
        //'width' => '100px',
        'contentOptions' => function ($model) {
            return [
                'style' => 'text-align:center; width: 150px; min-width: 150px; max-width: 150px; white-space: normal;'
            ];
        },
        'headerOptions' => ['style' => 'width: 150px; min-width: 150px; max-width: 150px;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'nguoi_tao',
        'value' => function ($model) {
            return $model->nguoiTao ? $model->nguoiTao->shortName : '';
        },
        'width' => '80px',
        'contentOptions' => ['style' => 'text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ghi_chu',
        'contentOptions' => function ($model) {
            return [
                'style' => 'width: 200px; min-width: 200px; max-width: 200px; white-space: normal;'
            ];
        },
        'headerOptions' => ['style' => 'width: 200px; min-width: 200px; max-width: 200px;'],
    ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'nguoi_tao',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'thoi_gian_tao',
    // ],
];
