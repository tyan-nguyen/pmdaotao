<?php

use app\custom\CustomFunc;
use app\modules\taisan\models\TaiSan;
use yii\helpers\Html;
use yii\helpers\Url;

return [
    [
        'class' => 'kartik\grid\CheckboxColumn',
        'width' => '20px',
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => '',
        'template' => '{view} {update} {copy} {printQr} {delete}',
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
        'visibleButtons' => [
            'view' => function ($model, $key, $index) {
                return Yii::$app->params['showView'];
            },
            'delete' => function ($model, $key, $index) {
                return !$model->isFromXe();
            },
        ],
        'buttons' => [
            'copy' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-copy text-info me-2"></i>Copy tài sản', $url, [
                    'class' => 'dropdown-item',
                    'role' => 'modal-remote',
                    'title' => 'Copy tài sản',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
            },
            'printQr' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-qrcode text-primary me-2"></i>In tem QR', ['print-qr-config', 'id' => $key], [
                    'class' => 'dropdown-item',
                    'role' => 'modal-remote',
                    'title' => 'In tem nhãn QR',
                    'data-bs-placement' => 'top',
                    'data-bs-toggle' => 'tooltip',
                ]);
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
        'format' => 'raw',
        'hiddenFromExport' => true,
        'value' => function ($model) {
            $images = $model->getListHinhAnhItems();
            if (empty($images)) {
                return '<span class="badge bg-light text-muted border">Chưa có ảnh</span>';
            }

            $first = $images[0];
            $galleryGroup = 'taisan-gallery-' . $model->id;
            $assetPrefix = ($model->ma_tai_san ? "[{$model->ma_tai_san}] " : '') . $model->ten_tai_san;
            $firstCaption = trim($assetPrefix . ($first['caption'] ? ' - ' . $first['caption'] : ''));

            $html = Html::a(
                Html::img($first['thumbUrl'] ?: $first['url'], [
                    'alt' => $model->ten_tai_san,
                    'class' => 'img-fluid rounded border shadow-sm',
                    'style' => 'width:55px;height:42px;object-fit:cover;cursor:pointer;',
                    'loading' => 'lazy',
                    'decoding' => 'async',
                    'width' => 55,
                    'height' => 42,
                ]),
                $first['url'],
                [
                    'data-fancybox' => $galleryGroup,
                    'data-caption' => $firstCaption,
                    'data-pjax' => '0',
                    'title' => 'Bấm để phóng to hình ảnh',
                ]
            );

            /*  $total = count($images);
            if ($total > 1) {
                $html .= '<div class="mt-1"><span class="badge bg-light text-dark border" style="font-size:10px;">' . $total . ' ảnh</span></div>';
                for ($i = 1; $i < $total; $i++) {
                    $img = $images[$i];
                    $cap = trim($assetPrefix . ($img['caption'] ? ' - ' . $img['caption'] : ''));
                    $html .= Html::a('', $img['url'], [
                        'data-fancybox' => $galleryGroup,
                        'data-caption' => $cap,
                        'data-pjax' => '0',
                        'class' => 'd-none',
                    ]);
                }
            } */

            return $html;
        },
        'headerOptions' => ['style' => 'width:90px;text-align:center'],
        'contentOptions' => ['style' => 'min-width:90px;text-align:center'],
    ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'id',
    // ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'trang_thai',
        'format' => 'raw',
        'value' => function ($model) {
            return TaiSan::getTrangThaiBadge($model->trang_thai);
        },
        'headerOptions' => ['style' => 'width:120px;'],
        'contentOptions' => ['style' => 'min-width:120px;text-align:center'],
    ],
    /* [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'autoid',
        'headerOptions' => ['style' => 'width:50px;'],
        'contentOptions' => ['style' => 'min-width:50px;'],
    ], */
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ma_tai_san',
        'headerOptions' => ['style' => 'width:75px;'],
        'contentOptions' => ['style' => 'min-width:75px;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ten_tai_san',
        'format' => 'raw',
        'value' => function ($model) {
            $html = /* '<span class="fw-semibold">' .  */ Html::encode($model->ten_tai_san) /* . '</span>' */;
            /* if ($model->isFromXe()) {
                $html .= ' <span class="badge bg-primary ms-1"><i class="fa fa-car me-1"></i>QL Xe</span>';
            } */
            $childCount = count($model->children);
            if ($childCount > 0) {
                $html .= ' <span class="badge bg-info text-dark ms-1"><i class="fa fa-sitemap me-1"></i>' . $childCount . ' thành phần</span>';
            }
            if ($model->parent) {
                $parentLabel = ($model->parent->ma_tai_san ? "[{$model->parent->ma_tai_san}] " : '') . $model->parent->ten_tai_san;
                $html .= '<div class="small text-muted mt-1"><i class="fa fa-level-up-alt me-1"></i>Thuộc: <strong>' . Html::encode($parentLabel) . '</strong></div>';
            }
            return $html;
        },
        'headerOptions' => ['style' => 'width:240px;'],
        'contentOptions' => ['style' => 'min-width:240px;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'loai_tai_san_id',
        'value' => function ($model) {
            return $model->loaiTaiSan ? $model->loaiTaiSan->ten : '';
        },
        'headerOptions' => ['style' => 'width:200px;'],
        'contentOptions' => ['style' => 'min-width:200px;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'danh_muc_id',
        'value' => function ($model) {
            return $model->danhMuc ? $model->danhMuc->ten : '';
        },
        'headerOptions' => ['style' => 'width:200px;'],
        'contentOptions' => ['style' => 'min-width:200px;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'phong_ban_id',
        'value' => function ($model) {
            return $model->phongBan ? $model->phongBan->ten_phong_ban : '';
        },
        'headerOptions' => ['style' => 'width:150px;'],
        'contentOptions' => ['style' => 'min-width:150px;'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'nguoi_chiu_trach_nhiem_id',
        'value' => function ($model) {
            return $model->nguoiChiuTrachNhiem ? $model->nguoiChiuTrachNhiem->ho_ten : '';
        },
        'headerOptions' => ['style' => 'width:150px;'],
        'contentOptions' => ['style' => 'min-width:150px;'],
    ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'model',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'serial',
    // ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'so_tien',
        'format' => ['decimal', 0],
        'headerOptions' => ['style' => 'width:150px;'],
        'contentOptions' => ['style' => 'min-width:150px;text-align:right'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'nha_cung_cap_id',
        'value' => function ($model) {
            return $model->nhaCungCap ? $model->nhaCungCap->ten : '';
        },
        'headerOptions' => ['style' => 'width:200px;'],
        'contentOptions' => ['style' => 'min-width:200px;'],
    ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'so_hoa_don',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'so_hop_dong',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'ngay_mua',
    // ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'thoi_han_bao_hanh',
        'value' => function ($model) {
            return CustomFunc::convertYMDToDMY($model->thoi_han_bao_hanh);
        },
        'headerOptions' => ['style' => 'width:100px;'],
        'contentOptions' => ['style' => 'min-width:100px;text-align:center'],
    ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'ghi_chu_bao_hanh',
    // ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'vi_tri_id',
        'format' => 'raw',
        'value' => function ($model) {
            $tenViTri = $model->getTenViTriHienThiView();
            /* if ($tenViTri === '') {
                return '';
            } */
            $html = Html::encode($tenViTri);
            if ($tenViTri === '') {
                $coords = $model->getToaDoCoords();
                if ($coords !== null) {
                    $html .= ' ' . Html::a(
                        '<i class="fa fa-map-marked-alt text-danger"></i>',
                        ['/taisan/tai-san/xem-ban-do-vi-tri', 'id' => $model->id],
                        [
                            'role' => 'modal-remote-2',
                            'class' => 'btn btn-xs btn-outline-danger py-0 px-1 ms-1',
                            'title' => 'Xem tọa độ (' . $coords['raw'] . ') trên bản đồ Google',
                            'data-bs-toggle' => 'tooltip',
                        ]
                    );
                }
            }
            return $html;
        },
        'headerOptions' => ['style' => 'width:180px;text-align:center'],
        'contentOptions' => ['style' => 'min-width:180px;text-align:center'],
    ],

    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'muc_dich_su_dung',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'ngay_dua_vao_su_dung',
    // ],

    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ghi_chu',
        'headerOptions' => ['style' => 'width:400px;'],
        'contentOptions' => ['style' => 'min-width:400px;'],
    ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'thoi_gian_tao',
    // ],
    // [
    // 'class'=>'\kartik\grid\DataColumn',
    // 'attribute'=>'nguoi_tao',
    // ],
];
