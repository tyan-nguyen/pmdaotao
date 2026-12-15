<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;
use app\modules\xang\models\DoXang;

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
        'attribute' => 'ma_phieu',
        'header' => 'Mã phiếu',
        'format' => 'raw',
        'width' => '115px',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            return $model->ma_phieu ? '<span class="badge bg-primary-transparent text-primary border border-primary font-monospace fw-bold">' . Html::encode($model->ma_phieu) . '</span>' : '';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'link_capture',
        'format' => 'raw',
        'header' => 'Ảnh camera',
        'width' => '130px',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            $images = $model->getImageUrls();
            if (!empty($images)) {
                $baseCaption = 'Lượt đổ xăng #' . $model->id . ' - Xe ' . ($model->xe ? $model->xe->bien_so_xe : '') . ' (' . ($model->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($model->thoi_gian_thuc_hien)) : '') . ')';
                $galleryId = 'gallery-xacnhan-' . $model->id;
                $thumbs = [];
                foreach ($images as $img) {
                    $thumbs[] = Html::a(
                        Html::img($img['url'], [
                            'alt' => $img['label'],
                            'class' => 'rounded border shadow-sm',
                            'style' => 'width: 48px; height: 35px; object-fit: cover; cursor: pointer;',
                        ]),
                        $img['url'],
                        [
                            'data-fancybox' => $galleryId,
                            'data-caption' => $img['label'] . ' - ' . $baseCaption,
                            'data-pjax' => '0',
                            'title' => $img['label'] . ' - Bấm để phóng to toàn màn hình',
                        ]
                    );
                }
                return '<div class="d-flex justify-content-center align-items-center gap-1">' . implode('', $thumbs) . '</div>';
            }
            return '<span class="badge bg-light text-muted border">Chưa có ảnh</span>';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'trang_thai_xac_nhan',
        'label' => 'Trạng thái',
        'format' => 'raw',
        'width' => '130px',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            return DoXang::getTrangThaiBadge($model->trang_thai_xac_nhan);
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'thoi_gian_thuc_hien',
        'width' => '130px',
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
        'attribute' => 'id_xe',
        'format' => 'raw',
        'value' => function ($model) {
            if ($model->xe) {
                return '<span class="fw-bold text-dark">' . Html::encode($model->xe->bien_so_xe) . '</span>' /* .
                    ($model->xe->hieu_xe ? '<br><small class="text-muted">' . Html::encode($model->xe->hieu_xe) . '</small>' : '') */;
            }
            return '';
        },
        'pageSummary' => 'Tổng cộng',

        'hAlign' => 'center',
        'vAlign' => 'middle',
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'so_lit',
        'label' => 'Số lượng (Lít)',
        'width' => '110px',
        'contentOptions' => ['class' => 'text-end fw-bold'],
        'headerOptions' => ['class' => 'text-end'],
        'value' => function ($model) {
            return $model->so_lit;
        },
        'hAlign' => 'right',
        'vAlign' => 'middle',
        'format' => ['decimal', 2],
        'pageSummary' => true,
        'pageSummaryOptions' => ['class' => 'text-right text-end'],
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'nguoi_truc',
        'label' => 'Người trực ghi nhận',
        'value' => function ($model) {
            return $model->nguoiTruc ? $model->nguoiTruc->ho_ten : '';
        },
        'hAlign' => 'center',
        'vAlign' => 'middle',
    ],


    [
        'class' => 'kartik\grid\DataColumn',
        'header' => 'Thao tác',
        'format' => 'raw',
        'width' => '230px',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            $buttons = [];

            // Nếu trạng thái đang là null (chưa xử lý): hiển thị 2 nút Xác nhận và Từ chối
            if ($model->trang_thai_xac_nhan === null) {
                $thongTinXe = ($model->xe ? $model->xe->bien_so_xe : '') . ' lúc ' . ($model->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($model->thoi_gian_thuc_hien)) : '');

                $buttons[] = Html::a('<i class="fa fa-check me-1"></i> Xác nhận', ['xac-nhan', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-success me-1',
                    'role' => 'modal-remote',
                    'data-confirm' => false,
                    'data-method' => false,
                    'data-request-method' => 'post',
                    'data-confirm-title' => 'Xác nhận đổ xăng?',
                    'data-confirm-message' => 'Bạn có chắc chắn xác nhận đã đổ xăng cho xe <strong>' . Html::encode($thongTinXe) . '</strong>?',
                    'title' => 'Xác nhận thông tin đổ xăng là chính xác'
                ]);

                $buttons[] = Html::a('<i class="fa fa-times me-1"></i> Từ chối', ['tu-choi', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger me-1',
                    'role' => 'modal-remote',
                    'title' => 'Từ chối xác nhận lượt đổ xăng này'
                ]);
            } /* else {
                // Đã xử lý rồi: hiển thị thông tin thời gian xử lý
                $buttons[] = '<span class="text-muted small me-2"><i class="fa fa-calendar-check-o me-1"></i>' .
                    ($model->thoi_gian_xac_nhan ? date('d/m/Y H:i', strtotime($model->thoi_gian_xac_nhan)) : '') . '</span>';
            } */

            // Nút xem chi tiết
            /*  $buttons[] = Html::a('<i class="fa fa-eye"></i>', ['view', 'id' => $model->id], [
                'class' => 'btn btn-sm btn-outline-info',
                'role' => 'modal-remote',
                'title' => 'Xem chi tiết'
            ]); */

            return implode('', $buttons);
        }
    ],
];
