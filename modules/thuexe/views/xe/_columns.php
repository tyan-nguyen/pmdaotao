<?php

use yii\helpers\Url;
use app\modules\thuexe\models\LoaiXe;
use yii\bootstrap5\Html;
use app\modules\thuexe\models\Xe;
use app\custom\CustomFunc;

return [
    [
        'class' => 'kartik\grid\CheckboxColumn',
        'width' => '20px',
    ],

    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => '',
        /*  'template' => '{view} {lichSoSanh} {image} {update} {capNhapGiaoVien}<li><hr class="dropdown-divider"></li>  {lichXeGv} {lichXeThue} {lichXeLive} {lichTrongSan} <li><hr class="dropdown-divider"></li>{delete}', */
        'template' => '{view} {lichSoSanh} {image} {update}<li><hr class="dropdown-divider"></li>  {lichXeGv} {lichXeThue} {lichXeLive} {lichTrongSan} <li><hr class="dropdown-divider"></li>{delete}',
        'dropdown' => true,
        'dropdownOptions' => ['class' => 'float-right'],
        'dropdownButton' => [
            'label' => '<i class="fe fe-settings floating"></i>',
            'class' => 'btn dropdown-toggle p-0'
        ],
        'vAlign' => 'middle',
        'width' => '20px',
        'urlCreator' => function ($action, $model, $key, $index) {
            /* if ($action === 'xemViTriGps') {
                return Url::to(['xem-vi-tri-gps', 'id' => $key]);
            } */
            if ($action === 'lichXeGv') {
                return Url::to(['lich-xe/lich-xe-gv', 'idxe' => $key, 'menu' => 'dt3']);
            }
            if ($action === 'lichXeThue') {
                return Url::to(['lich-thue/xe-schedule', 'id' => $key, 'menu' => 'dt3']);
            }
            if ($action === 'lichXeLive') {
                return Url::to(['lich-xe/xe-live', 'idxe' => $key, 'menu' => 'dt3']);
            }
            if ($action === 'lichTrongSan') {
                return Url::to(['lich-xe/xe-live-trong-san', 'idxe' => $key, 'menu' => 'dt3']);
            }
            if ($action === 'lichSoSanh') {
                return Url::to(['lich-xe2/lich-xe-gv-so-sanh', 'idxe' => $key, 'menu' => 'dt3']);
            }
            if ($action === 'capNhapGiaoVien') {
                return Url::to(['phan-cong-giao-vien', 'id' => $key]);
            }
            if ($action === 'image') {
                return Url::to(['add-image', 'id' => $key]);
            }
            return Url::to([$action, 'id' => $key]);
        },
        'buttons' => [
            'view' => function ($url, $model, $key) {
                return Html::a('<i class="fa-solid fa-eye"></i> Xem chi tiết', $url, [
                    'title' => 'Xem chi tiết',
                    'role' => 'modal-remote',
                    'class' => 'btn ripple btn-primary dropdown-item',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
            },
            /* 'xemViTriGps' => function ($url, $model, $key) {
                return Html::a('<i class="fa-solid fa-map-location-dot text-primary"></i> Xem vị trí GPS', $url, [
                    'title' => 'Xem vị trí GPS trên bản đồ',
                    'role' => 'modal-remote',
                    'class' => 'btn ripple btn-primary dropdown-item',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
            }, */
            'lichXeGv' => function ($url, $model, $key) {
                return Html::a('<i class="fa-solid fa-list-check"></i> Xem lịch dạy', $url, [
                    'title' => 'Lịch dạy của xe',
                    'target' => '_blank',
                    'data-pjax' => '0',
                    'class' => 'btn ripple btn-warning dropdown-item',
                ]);
            },
            'lichXeThue' => function ($url, $model, $key) {
                return Html::a('<i class="fa-solid fa-list-check"></i> Xem lịch thuê', $url, [
                    'title' => 'Lịch thuê của xe',
                    'target' => '_blank',
                    'data-pjax' => '0',
                    'class' => 'btn ripple btn-warning dropdown-item',
                ]);
            },
            'lichXeLive' => function ($url, $model, $key) {
                return Html::a('<i class="fa-solid fa-list-check"></i> Xem hoạt động<br/> đường trường', $url, [
                    'title' => 'Lịch live đường trường',
                    'target' => '_blank',
                    'data-pjax' => '0',
                    'class' => 'btn ripple btn-warning dropdown-item',
                ]);
            },
            'lichTrongSan' => function ($url, $model, $key) {
                return Html::a('<i class="fa-solid fa-list-check"></i> Xem hoạt động<br/> trong sân', $url, [
                    'title' => 'Lịch live trong sân',
                    'target' => '_blank',
                    'data-pjax' => '0',
                    'class' => 'btn ripple btn-warning dropdown-item',
                ]);
            },
            'lichSoSanh' => function ($url, $model, $key) {
                return Html::a('<i class="fa-solid fa-list-check"></i> So sánh hoạt<br/> động xe', $url, [
                    'title' => 'So sánh lịch xe',
                    'target' => '_blank',
                    'data-pjax' => '0',
                    'class' => 'btn ripple btn-warning dropdown-item',
                ]);
            },
            'capNhapGiaoVien' => function ($url, $model, $key) {
                return Html::a('<i class="fa-solid fa-pencil"></i> Phân công giáo viên', $url, [
                    'title' => 'Phân công giáo viên giảng dạy',
                    'role' => 'modal-remote',
                    'class' => 'btn ripple btn-warning dropdown-item',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
            },
            'image' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-image"></i> Thêm hình ảnh', $url, [
                    'title' => 'Thêm hình ảnh',
                    'role' => 'modal-remote-2',
                    'class' => 'btn ripple btn-success dropdown-item',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip-success',
                ]);
            },
        ],
        'viewOptions' => [
            'role' => 'modal-remote',
            'title' => 'Xem chi tiết',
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
            'class' => 'btn ripple btn-secondary btn-sm text-danger',
            'data-bs-placement' => 'top',
            'data-bs-toggle' => 'tooltip-secondary'
        ],
    ],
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
        'header' => '',
        'value' => function ($model) {
            $rtButton = '';
            $info = $model->getTrangThaiGiayToXe(true);
            if (!empty($info['missing'])) {
                $names = array_map(function ($loai) {
                    return $loai->ten_loai_giay_to;
                }, $info['missing']);
                $title = 'Chưa đủ giấy tờ bắt buộc' . (!empty($names) ? (': ' . implode(', ', $names)) : '');
                $rtButton = Html::a(
                    '<i class="fa fa-exclamation-triangle text-danger" style="font-size: 16px;"></i>',
                    ['/thuexe/xe/view', 'id' => $model->id],
                    ['role' => 'modal-remote', 'title' => $title, 'data-bs-toggle' => 'tooltip', 'style' => 'text-decoration:none;']
                );
            }
            $status = $info['status'];
            if ($status === \app\modules\thuexe\models\base\XeGiayToBase::HAN_SAP_HET || $status === \app\modules\thuexe\models\base\XeGiayToBase::HAN_DA_HET) {
                return $rtButton . Html::a(
                    '<i class="fa fa-exclamation-triangle text-warning" style="font-size: 16px;"></i>',
                    ['/thuexe/xe/view', 'id' => $model->id],
                    ['role' => 'modal-remote', 'title' => 'Có giấy tờ hết hạn', 'data-bs-toggle' => 'tooltip', 'style' => 'text-decoration:none;']
                );
            }
            $count = count($model->xeGiayTos);
            if ($count > 0) {
                return $rtButton . Html::a(
                    '<i class="fa fa-paperclip text-info" style="font-size: 16px;"></i>',
                    ['/thuexe/xe/view', 'id' => $model->id],
                    ['role' => 'modal-remote', 'title' => 'Có ' . $count . ' giấy tờ xe', 'data-bs-toggle' => 'tooltip', 'style' => 'text-decoration:none;']
                );
            }
            return '';
        },
        'format' => 'raw',
        'width' => '30px',
        'headerOptions' => ['style' => 'width:30px;text-align:center;'],
        'contentOptions' => ['style' => 'width:30px;text-align:center;vertical-align:middle;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'label' => 'Hình ảnh',
        'value' => function ($model) {
            return $model->anhDaiDien ? Html::img(Yii::getAlias('@web/images/hinh-xe/' . $model->anhDaiDien->hinh_anh), [
                'alt' => $model->bien_so_xe,
                'class' => 'img-fluid rounded uniform-img',
                'data-fancybox' => 'gallery',
                'data-caption' => $model->anhDaiDien->hinh_anh,
                'style' => 'max-height:50px'
            ]) : '<span class="badge bg-warning">Chưa có hình</span>';
        },
        'format' => 'raw',
        //'contentOptions' => [ 'style' => 'text-align:center' ],
        // 'width' => '100px',
        'headerOptions' => ['style' => 'width:100px;'],
        'contentOptions' => ['style' => 'min-width:100px;text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'bien_so_xe',
        //'contentOptions' => [ 'style' => 'text-align:center' ],
        //'width' => '100px',
        'headerOptions' => ['style' => 'width:100px;'],
        'contentOptions' => ['style' => 'min-width:100px;text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ma_bien_so',
        //'contentOptions' => [ 'style' => 'text-align:center' ],
        // 'width' => '100px',
        'headerOptions' => ['style' => 'width:100px;'],
        'contentOptions' => ['style' => 'min-width:100px;text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'imei_gps',
        'label' => 'IMEI GPS',
        'value' => function ($model) {
            if (empty($model->imei_gps)) {
                return '<span class="text-muted">-</span>';
            }
            $vt = $model->viTriGpsMoiNhat;
            $statusDot = '';
            $zoneBadge = '';
            if ($vt) {
                $color = $vt->isDangChay() ? '#10b981' : '#ef4444';
                $title = $vt->isDangChay() ? 'Vị trí mới / Đang chạy (' . $vt->speed . ' km/h)' : 'Vị trí cũ / Đã dừng (' . $vt->getTimeAgo() . ')';
                $statusDot = '<span class="rounded-circle d-inline-block me-1" style="width:9px;height:9px;background-color:' . $color . ';vertical-align:middle;" title="' . $title . '"></span> ';
                $zoneBadge = '<div class="mt-1">' . $model->getTrangThaiVungBadge() . '</div>';
            }
            return Html::a($statusDot . '<code>' . Html::encode($model->imei_gps) . '</code>', Url::to(['xem-vi-tri-gps', 'id' => $model->id]), [
                'role' => 'modal-remote',
                'title' => 'Xem vị trí GPS xe ' . $model->bien_so_xe . ' trên bản đồ',
                'data-bs-toggle' => 'tooltip',
            ]) . $zoneBadge;
        },
        'format' => 'raw',
        'headerOptions' => ['style' => 'width:150px;'],
        'contentOptions' => ['style' => 'min-width:150px;text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'hieu_xe',
        'headerOptions' => ['style' => 'width:200px;'],
        'contentOptions' => ['style' => 'min-width:200px;'],
    ],
    /* [
        'class'=>'\kartik\grid\DataColumn',
        'attribute'=>'mau_sac',
    ], */
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ma_mau',
        'label' => 'Màu',
        'value' => function ($model) {
            return $model->renderBadgeMauSac(22);
        },
        'format' => 'raw',
        'headerOptions' => ['style' => 'width:50px; text-align:center;'],
        'contentOptions' => ['style' => 'min-width:50px; text-align:center; vertical-align:middle;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'label' => 'Số Km đã đi',
        'value' => function ($model) {
            return number_format($model->getKMHienTai());
        },
        'headerOptions' => ['style' => 'width:100px;'],
        'contentOptions' => ['style' => 'min-width:100px;text-align:center;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'id_loai_xe',
        'value' => function ($model) {
            $loaiXe = LoaiXe::findOne($model->id_loai_xe);
            return $loaiXe ? $loaiXe->ten_loai_xe : '<span style="color: red;">Trống </span>';
        },
        'contentOptions' => ['style' => 'text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'loai_nhien_lieu',
        'format' => 'raw',
        'value' => function ($model) {
            return $model::getLoaiNhienLieuBadge($model->loai_nhien_lieu);
        },
        'filter' => \app\modules\thuexe\models\Xe::getDmLoaiNhienLieu(),
        'contentOptions' => ['style' => 'text-align:center'],
        'headerOptions' => ['style' => 'width:120px;text-align:center;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'id_don_vi_so_huu',
        'label' => 'Đơn vị sở hữu',
        'value' => function ($model) {
            return $model->donViSoHuu ? Html::encode($model->donViSoHuu->ten_don_vi) : '<span class="text-muted">-</span>';
        },
        'format' => 'raw',
        'filter' => \app\modules\thuexe\models\DonViSoHuu::getList(),
        'contentOptions' => ['style' => 'text-align:center'],
        'headerOptions' => ['style' => 'width:150px;text-align:center;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'label' => 'GV đang sử dụng',
        'value' => function ($model) {
            $text = '';
            foreach ($model->getListGiaoVienSuDung() as $iGv => $gv) {
                if ($iGv > 0) {
                    $text .= '<br/>';
                }
                $text .= '- ' . $gv->giaoVien->ho_ten;
            }
            return $text;
        },
        'format' => 'raw',
        'headerOptions' => ['style' => 'width:175px;'],
        'contentOptions' => ['style' => 'min-width:175px;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ma_so',
        'label' => 'Mã số (SH)',
        'contentOptions' => ['style' => 'text-align:center'],
    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'phan_loai',
        'value' => function ($model) {
            return $model->getLabelPhanLoaiXe();
        },
        'contentOptions' => ['style' => 'text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'tinh_trang_xe',
        'value' => function ($model) {
            return Xe::getLabelTinhTrangXeBadge($model->tinh_trang_xe);
        },
        'format' => 'raw',
        'contentOptions' => ['style' => 'text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'nam_san_xuat',
        'label' => 'Năm SX',
        'contentOptions' => ['style' => 'text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'nam_mua',
        'contentOptions' => ['style' => 'text-align:center'],
    ],

    /* [
        'class'=>'\kartik\grid\DataColumn',
        'attribute'=>'ngay_dang_kiem',
        'value'=>function($model){
            return CustomFunc::convertYMDToDMY($model->ngay_dang_kiem);
        },
        'contentOptions' => [ 'style' => 'text-align:center' ],
    ], */
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'so_hop_dong',
        'headerOptions' => ['style' => 'width:200px;'],
        'contentOptions' => ['style' => 'min-width:200px;text-align:center;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'so_hoa_don',
        'headerOptions' => ['style' => 'width:100px;'],
        'contentOptions' => ['style' => 'min-width:100px;text-align:center;'],
    ],
    /*  [
        'class'=>'\kartik\grid\DataColumn',
        'attribute'=>'id_giao_vien',
        'label' => 'Người phụ trách',
        'value'=>function($model){
            return $model->giaoVien?$model->giaoVien->ho_ten:'';
        },
        //'width' => '150px',
    ], */


    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'stt',
        'width' => '50px',
        'contentOptions' => ['style' => 'text-align:center'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ghi_chu',
        'headerOptions' => ['style' => 'width:250px;'],
        'contentOptions' => ['style' => 'min-width:250px;'],
    ],

    /*  [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'trang_thai',
        'value' => function ($model) {
            return $model->trang_thai === 'Khả dụng' ? 'Khả dụng' : 'Không khả dụng';
        },
        'contentOptions' => function ($model) {
            return [
                'class' => $model->trang_thai === 'Khả dụng' ? 'text-success' : 'text-danger',
                'style' => 'font-weight: bold;', 
            ];
        },
    ], */

    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'nguoi_tao',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'thoi_gian_tao',
    // ],

];
