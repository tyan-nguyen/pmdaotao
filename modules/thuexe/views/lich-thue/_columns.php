<?php

use yii\helpers\Url;
use app\custom\CustomFunc;
use app\modules\thuexe\models\LichThue;
use yii\helpers\Html;
use app\modules\user\models\User;

return [
    [
        'class' => 'kartik\grid\CheckboxColumn',
        'width' => '20px',
        'contentOptions' => ['class' => 'no-strike'],
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => '',
        'contentOptions' => ['class' => 'no-strike'],
        'template' => '{chiTiet} {choDoiLich} {tachLich} {huyLich} {history} {delete}',
        'dropdown' => true,
        'dropdownOptions' => ['class' => 'float-right'],
        'dropdownButton' => [
            'label' => '<i class="fe fe-settings floating"></i>',
            'class' => 'btn dropdown-toggle p-0'
        ],
        'vAlign' => 'middle',
        'width' => '20px',
        'urlCreator' => function ($action, $model, $key, $index) {
            if ($action === 'chiTiet') {
                return Url::to(['update', 'id' => $key]);
            } else if ($action === 'choDoiLich') {
                return Url::to(['cho-doi-lich', 'id' => $key]);
            } else if ($action === 'tachLich') {
                return Url::to(['tach-lich', 'id' => $key]);
            } else if ($action === 'huyLich') {
                return Url::to(['huy-lich', 'id' => $key]);
            } else if ($action === 'history') {
                return Url::to(['history', 'id' => $key]);
            }
            return Url::to([$action, 'id' => $key]);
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
            'choDoiLich' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-clock-o text-info"></i> Chờ đổi lịch', $url, [
                    'title' => 'Chuyển sang trạng thái Chờ đổi lịch',
                    'role' => 'modal-remote',
                    'class' => 'btn ripple btn-info dropdown-item text-info',
                    'data-confirm' => false,
                    'data-method' => false,
                    'data-request-method' => 'post',
                    'data-confirm-title' => 'Xác nhận chuyển Chờ đổi lịch?',
                    'data-confirm-message' => 'Xác nhận chuyển lịch thuê #' . $model->id . ' sang trạng thái Chờ đổi lịch? (Lịch sẽ tạm gỡ khỏi calendar nhưng vẫn giữ doanh thu đã thanh toán)',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
            },
            'tachLich' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-code-branch text-primary"></i> Tách lịch', $url, [
                    'title' => 'Tách thành nhiều lịch mới',
                    'role' => 'modal-remote',
                    'class' => 'btn ripple btn-primary dropdown-item text-primary',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
            },
            'huyLich' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-ban text-danger"></i> Hủy lịch', $url, [
                    'title' => 'Hủy lịch thuê',
                    'role' => 'modal-remote',
                    'class' => 'btn ripple btn-danger dropdown-item text-danger',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
            },
            'history' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-history"></i> Lịch sử', $url, [
                    'title' => 'Xem lịch sử',
                    'role' => 'modal-remote',
                    'class' => 'btn ripple btn-info dropdown-item',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
            },
        ],
        'visibleButtons' => [
            'view' => function ($model, $key, $index) {
                return Yii::$app->params['showView'];
            },
            'choDoiLich' => function ($model, $key, $index) {
                return $model->canChoDoiLich();
            },
            'tachLich' => function ($model, $key, $index) {
                return $model->canTachLich();
            },
            'huyLich' => function ($model, $key, $index) {
                return $model->trang_thai != LichThue::TT_HUYLICH;
            },
            'history' => function ($model, $key, $index) {
                $user = User::getCurrentUser();
                return $user->superadmin;
            },
            'delete' => function ($model, $key, $index) {
                $user = User::getCurrentUser();
                // Only show delete button if user is admin
                return $user->superadmin;
            },
        ],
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
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'label' => 'Hình ảnh',
        'value' => function ($model) {
            return $model->xe->anhDaiDien ? Html::img(Yii::getAlias('@web/images/hinh-xe/' . $model->xe->anhDaiDien->hinh_anh), [
                'alt' => $model->xe->bien_so_xe,
                'class' => 'img-fluid rounded uniform-img',
                'data-fancybox' => 'gallery',
                'data-caption' => $model->xe->anhDaiDien->hinh_anh,
                'style' => 'max-height:50px'
            ]) : '<span class="badge bg-warning">Chưa có hình</span>';
        },
        'format' => 'raw',
        'contentOptions' => ['style' => 'text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'trang_thai',
        'value' => function ($model) {
            $html = LichThue::getDmTrangThaiLabelWithBadge($model->trang_thai);
            if ($model->isLichTachCon()) {
                $html .= '<div class="mt-1 small">' . Html::a(
                    '<i class="fa fa-level-up-alt me-1"></i>Tách từ #' . (int)$model->id_lich_goc,
                    ['/thuexe/lich-thue/update', 'id' => $model->id_lich_goc],
                    ['role' => 'modal-remote', 'class' => 'text-primary text-decoration-none']
                ) . '</div>';
            } elseif ($model->trang_thai === LichThue::TT_TACHLICH) {
                $childCount = count(array_filter($model->lichTachs, function ($c) {
                    return $c->trang_thai !== LichThue::TT_HUYLICH;
                }));
                $html .= '<div class="mt-1 small text-muted">' . $childCount . ' lịch (' . round($model->getTongGioDaTach(), 2) . '/' . round((float)$model->so_gio, 2) . 'h)</div>';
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
        'label' => 'Mã',
        'attribute' => 'id',
        'width' => '50px',
        'contentOptions' => ['style' => 'text-align:center'],
    ],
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
        'value' => function ($model) {
            return in_array($model->trang_thai, [LichThue::TT_TACHLICH, LichThue::TT_HUYLICH], true) ? 0 : $model->so_gio;
        },
        'content' => function ($model) {
            if ($model->trang_thai === LichThue::TT_TACHLICH) {
                return '<span class="text-muted text-decoration-line-through">' . number_format((float)$model->so_gio, 1) . '</span>';
            }
            if ($model->trang_thai === LichThue::TT_HUYLICH) {
                return '<span class="text-danger text-decoration-line-through">' . number_format((float)$model->so_gio, 1) . '</span>';
            }
            return number_format((float)$model->so_gio, 1);
        },
        'format' => 'raw',
        'pageSummary' => true,
        'pageSummaryFormat' => ['decimal', 1],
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
                return Html::a(
                    '<span class="badge bg-light text-primary border">Theo lịch #' . (int)$model->id_lich_goc . '</span>',
                    ['/thuexe/lich-thue/update', 'id' => $model->id_lich_goc],
                    ['role' => 'modal-remote', 'title' => 'Xem lịch gốc #' . (int)$model->id_lich_goc]
                );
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
                return Html::a(
                    '<span class="badge bg-light text-success border">Đã TT ở #' . (int)$model->id_lich_goc . '</span>',
                    ['/thuexe/lich-thue/update', 'id' => $model->id_lich_goc],
                    ['role' => 'modal-remote', 'title' => 'Xem lịch gốc #' . (int)$model->id_lich_goc]
                );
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
        'attribute' => 'thoi_gian_tao',
        'label' => 'Ngày tạo',
        'value' => function ($model) {
            return CustomFunc::convertYMDHISToDMYHI($model->thoi_gian_tao);
        },
        //'width' => '100px',
        'contentOptions' => function ($model) {
            return [
                'style' => 'text-align:center, width: 150px; min-width: 150px; max-width: 150px; white-space: normal;'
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
