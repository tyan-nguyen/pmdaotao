<?php

use app\modules\taisan\models\LoaiTaiSan;
use yii\helpers\Html;
use yii\helpers\Url;
use app\custom\CustomFunc;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\TaiSan */

$chiTiets = $model->taiSanChiTiets;
$hasDanhMucChiTiet = !empty($model->loai_tai_san_id) && !empty(LoaiTaiSan::getValidChiTietIdsByLoaiId($model->loai_tai_san_id));
$listUrl = Url::to(['/taisan/tai-san-chi-tiet/list', 'tai_san_id' => $model->id]);
?>

<div class="card custom-card mb-3" id="tai-san-chi-tiet-wrapper" data-list-url="<?= Html::encode($listUrl) ?>">

    <div class="card custom-card">
        <div class="card-header custom-card-header rounded-bottom-0">
            <div>
                <h6 class="card-title mb-0 " style="color: red;">Thông tin sử dụng: </h6>
            </div>
        </div>
        <div class="card-body">
            <div class="skill-tags">
                <?php
                $tenViTri = $model->getTenViTriHienThi();
                $coords = $model->getToaDoCoords();
                ?>
                <p>
                    <strong>Người quản lý:</strong> <?= $model->nguoiChiuTrachNhiem ? Html::encode($model->nguoiChiuTrachNhiem->ho_ten) : '' ?>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <strong>Phòng ban:</strong> <?= $model->phongBan ? Html::encode($model->phongBan->ten_phong_ban) : '' ?>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <strong>Vị trí:</strong>
                    <?php if ($tenViTri !== ''): ?>
                        <?= Html::encode($tenViTri) ?>
                        <?php if ($coords !== null): ?>
                            <?= Html::a(
                                '<i class="fa fa-map-marker-alt"></i>',
                                ['/taisan/tai-san/xem-ban-do-vi-tri', 'id' => $model->id],
                                [
                                    'role' => 'modal-remote-2',
                                    'class' => 'btn btn-xs btn-outline-danger',
                                    'style' => 'float: none !important; display: inline-flex !important; align-items: center; vertical-align: middle; margin: 0 0 0 6px !important; padding: 2px 6px !important; color: #dc3545; border-color: #dc3545;',
                                    'title' => 'Xem tọa độ (' . $coords['raw'] . ') trên bản đồ Google',
                                    'data-bs-toggle' => 'tooltip',
                                ]
                            ) ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </p>

                <p><strong>Mục đích sử dụng :</strong> <?= nl2br(Html::encode($model->muc_dich_su_dung)) ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <strong>Ngày đưa vào sử dụng: </strong><?= CustomFunc::convertYMDToDMY($model->ngay_dua_vao_su_dung) ?>
                </p>

            </div>
        </div>
    </div>

    <div class="card-header custom-card-header rounded-bottom-0 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="card-title mb-0" style="color: red;">
                <i class="fa fa-cogs me-1"></i> Thông số / Chi tiết tài sản
            </h6>
        </div>
        <div>
            <?php if ($hasDanhMucChiTiet): ?>
                <?= Html::a(
                    '<i class="fa fa-plus me-1"></i> Thêm chi tiết',
                    ['/taisan/tai-san-chi-tiet/create', 'tai_san_id' => $model->id],
                    [
                        'class' => 'btn btn-sm btn-primary',
                        'role' => 'modal-remote-2',
                        'title' => 'Thêm chi tiết mới cho tài sản',
                    ]
                ) ?>
            <?php else: ?>
                <span class="badge bg-secondary" title="Loại tài sản này chưa cấu hình loại chi tiết">
                    Chưa cấu hình loại chi tiết
                </span>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;" class="text-center">STT</th>
                        <th style="width: 16%;">Nhóm chi tiết</th>
                        <th style="width: 20%;">Tên chi tiết</th>
                        <th>Thông số</th>
                        <th style="width: 75px;" class="text-center">SL</th>
                        <th style="width: 85px;">ĐVT</th>
                        <th style="width: 18%;">Ghi chú</th>
                        <th style="width: 85px;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($chiTiets)): ?>
                        <?php foreach ($chiTiets as $index => $ct): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td>
                                    <?= Html::encode(
                                        ($ct->chiTiet && $ct->chiTiet->nhomChiTiet) ? $ct->chiTiet->nhomChiTiet->ten_nhom : ''
                                    ) ?>
                                </td>
                                <td class="fw-semibold">
                                    <?= Html::encode($ct->chiTiet ? $ct->chiTiet->ten_chi_tiet : '') ?>
                                </td>
                                <td><?= nl2br(Html::encode($ct->gia_tri)) ?></td>
                                <td class="text-center">
                                    <?= $ct->so_luong !== null ? rtrim(rtrim(number_format((float)$ct->so_luong, 2, '.', ''), '0'), '.') : '' ?>
                                </td>
                                <td><?= Html::encode($ct->don_vi_tinh) ?></td>
                                <td><?= nl2br(Html::encode($ct->ghi_chu)) ?></td>
                                <td class="text-center text-nowrap">
                                    <?= Html::a(
                                        '<i class="fa fa-edit"></i>',
                                        ['/taisan/tai-san-chi-tiet/update', 'id' => $ct->id],
                                        [
                                            'class' => 'btn btn-xs btn-outline-primary me-1',
                                            'role' => 'modal-remote-2',
                                            'title' => 'Sửa chi tiết',
                                        ]
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="fa fa-trash"></i>',
                                        ['/taisan/tai-san-chi-tiet/delete', 'id' => $ct->id],
                                        [
                                            'class' => 'btn btn-xs btn-outline-danger btn-delete-tsct-item',
                                            'title' => 'Xóa chi tiết',
                                            'data-url' => Url::to(['/taisan/tai-san-chi-tiet/delete', 'id' => $ct->id]),
                                        ]
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                Chưa có thông tin chi tiết nào cho tài sản này.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>