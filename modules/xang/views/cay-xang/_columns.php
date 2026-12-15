<?php

use yii\helpers\Url;
use yii\bootstrap5\Html;

return [
    [
        'class' => 'kartik\grid\CheckboxColumn',
        'width' => '20px',
    ],
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
        'header' => 'STT',
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => '',
        'template' => '{view} {nhapkho} {kiemke} {lichsu} {update} {delete}',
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
        'buttons' => [
            'nhapkho' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-arrow-down text-success me-2"></i>Nhập kho', ['nhap-kho', 'id' => $key], [
                    'class' => 'dropdown-item',
                    'role' => 'modal-remote',
                    'title' => 'Nhập kho xăng/dầu',
                ]);
            },
            'kiemke' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-balance-scale text-warning me-2"></i>Kiểm kê kho', ['kiem-ke', 'id' => $key], [
                    'class' => 'dropdown-item',
                    'role' => 'modal-remote',
                    'title' => 'Kiểm kê kho',
                ]);
            },
            'lichsu' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-history text-info me-2"></i>Lịch sử kho', ['/xang/nhat-ky-kho/index', 'NhatKyKhoXangSearch[id_cay_xang]' => $key], [
                    'class' => 'dropdown-item',
                    'title' => 'Lịch sử kho',
                    'data-pjax' => '0',
                ]);
            },
        ],
        'viewOptions' => [
            'role' => 'modal-remote',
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
        'attribute' => 'ma_cay_xang',
        'width' => '120px',
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'ten_cay_xang',
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'loai_nhien_lieu',
        'format' => 'raw',
        'width' => '130px',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            return $model::getLoaiNhienLieuBadge($model->loai_nhien_lieu);
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'so_luong_ton',
        'header' => 'Tồn kho hiện tại',
        'format' => 'raw',
        'width' => '200px',
        'contentOptions' => ['class' => 'text-end'],
        'headerOptions' => ['class' => 'text-end'],
        'value' => function ($model) {
            $ton = (float)$model->so_luong_ton;
            $color = $ton > 0 ? 'text-primary' : 'text-danger';
            $html = '<div>' . number_format($ton, 2) . ' lít</div>';
            if (!empty($model->dung_tich_chua) && (float)$model->dung_tich_chua > 0) {
                $pct = min(100, round(($ton / (float)$model->dung_tich_chua) * 100));
                $bgClass = $pct > 30 ? 'bg-success' : ($pct > 15 ? 'bg-warning' : 'bg-danger');
                $html .= '<div class="progress mt-1" style="height: 6px;" title="Dung tích: ' . number_format($model->dung_tich_chua, 2) . ' lít">';
                $html .= '<div class="progress-bar ' . $bgClass . '" style="width: ' . $pct . '%;"></div>';
                $html .= '</div>';
                $html .= '<small class="text-muted">' . $pct . '% bồn (' . number_format($model->dung_tich_chua, 0) . ' l)</small>';
            }

            /* $btnNhap = Html::a('<i class="fa fa-arrow-down"></i> Nhập', ['nhap-kho', 'id' => $model->id], [
                'role' => 'modal-remote',
                'class' => 'btn btn-sm btn-outline-success py-0 px-2 me-1 mt-1',
                'title' => 'Nhập kho xăng/dầu',
                'data-bs-toggle' => 'tooltip',
            ]);
            $btnKiemKe = Html::a('<i class="fa fa-balance-scale"></i> Kiểm kê', ['kiem-ke', 'id' => $model->id], [
                'role' => 'modal-remote',
                'class' => 'btn btn-sm btn-outline-warning py-0 px-2 mt-1',
                'title' => 'Kiểm kê kho',
                'data-bs-toggle' => 'tooltip',
            ]);
            $html .= '<div class="mt-1">' . $btnNhap . $btnKiemKe . '</div>'; */

            return $html;
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'link_api_capture',
        'header' => 'API Camera (1 & 2)',
        'format' => 'raw',
        'value' => function ($model) {
            $lines = [];
            if (!empty($model->link_api_capture)) {
                $lines[] = '<div><span class="badge bg-info text-dark me-1">Cam 1</span><span style="color:red">' . \yii\helpers\Html::encode($model->link_api_capture) . '</span></div>';
            }
            if (!empty($model->link_api_capture_2)) {
                $lines[] = '<div class="mt-1"><span class="badge bg-info text-dark me-1">Cam 2</span><span style="color:red">' . \yii\helpers\Html::encode($model->link_api_capture_2) . '</span></div>';
            }
            if (!empty($lines)) {
                return implode('', $lines);
            }
            return '<span class="text-muted">Chưa cấu hình</span>';
        }
    ],
    [
        'class' => 'kartik\grid\DataColumn',
        'attribute' => 'ghi_chu',
    ],
    /*     [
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
            'data-confirm-message' => 'Bạn có chắc chắn muốn xóa cây xăng này?',
        ],
    ], */
];
