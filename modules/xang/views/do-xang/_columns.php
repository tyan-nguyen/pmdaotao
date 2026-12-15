<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;
use app\modules\xang\models\DoXang;

return [
    [
        'class' => 'kartik\grid\CheckboxColumn',
        'width' => '20px',
        'checkboxOptions' => function ($model) {
            return !$model->canDelete()
                ? ['disabled' => true, 'title' => 'Phiếu đã xác nhận - Chỉ Superadmin mới được xóa']
                : [];
        },
    ],
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
        'header' => 'STT',
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => '',
        'template' => '{view} {update} {delete}',
        'dropdown' => true,
        'dropdownOptions' => ['class' => 'float-right'],
        'dropdownButton' => [
            'label' => '<i class="fe fe-settings floating"></i>',
            'class' => 'btn dropdown-toggle p-0'
        ],
        'vAlign' => 'middle',
        'width' => '20px',
        'visibleButtons' => [
            'delete' => function ($model) {
                return $model->canDelete();
            },
        ],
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
                $galleryId = 'gallery-xang-' . $model->id;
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
        'pageSummaryOptions' => ['class' => 'text-right text-end'],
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
        'attribute' => 'id_nhan_vien',
        'label' => 'Giáo viên/nhân viên',
        'value' => function ($model) {
            return $model->nhanVien ? $model->nhanVien->ho_ten : '';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'nguoi_truc',
        'value' => function ($model) {
            return $model->nguoiTruc ? $model->nguoiTruc->ho_ten : '';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'ghi_chu',
    ],
    /* [
        'class' => 'kartik\grid\DataColumn',
        'header' => 'Chi tiết xác nhận',
        'format' => 'raw',
        'value' => function ($model) {
            if ($model->trang_thai_xac_nhan) {
                $html = '<small class="text-primary fw-bold">' . ($model->nhanVienXacNhan ? Html::encode($model->nhanVienXacNhan->ho_ten) : '') . '</small>';
                if ($model->thoi_gian_xac_nhan) {
                    $html .= '<br><small class="text-muted">' . date('d/m/Y H:i', strtotime($model->thoi_gian_xac_nhan)) . '</small>';
                }
                if (!empty($model->noi_dung_xac_nhan)) {
                    $html .= '<br><span class="badge bg-danger-subtle text-danger" title="' . Html::encode($model->noi_dung_xac_nhan) . '">Lý do: ' . Html::encode(mb_strimwidth($model->noi_dung_xac_nhan, 0, 30, '...')) . '</span>';
                }
                return $html;
            }
            return '<small class="text-muted fst-italic">Chưa xử lý</small>';
        }
    ], */
    /* [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'vAlign' => 'middle',
        'width' => '120px',
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'viewOptions' => [
            'role' => 'modal-remote',
            'title' => 'Xem chi tiết',
            'class' => 'btn btn-sm btn-outline-info',
            'data-bs-toggle' => 'tooltip',
        ],
        'updateOptions' => [
            'role' => 'modal-remote',
            'title' => 'Cập nhật',
            'class' => 'btn btn-sm btn-outline-primary',
            'data-bs-toggle' => 'tooltip',
        ],
        'deleteOptions' => [
            'role' => 'modal-remote',
            'title' => 'Xóa',
            'class' => 'btn btn-sm btn-outline-danger',
            'data-confirm' => false,
            'data-method' => false,
            'data-request-method' => 'post',
            'data-toggle' => 'tooltip',
            'data-confirm-title' => 'Xác nhận xóa?',
            'data-confirm-message' => 'Bạn có chắc chắn muốn xóa lượt đổ xăng này?',
        ],
    ], */
];
