<?php

use yii\bootstrap5\Html;
use app\custom\CustomFunc;
use app\modules\thuexe\models\LichThue;
use app\modules\thuexe\models\PhieuThu;

/* @var $this yii\web\View */
/* @var $model app\modules\thuexe\models\LichThue */

$phieuThus = $model->phieuThus;
$tongThu = (float)($model->tienDaNopDuong ?? 0);
$tongChi = (float)($model->tienDaNopAm ?? 0);
$tongChietKhau = (float)($model->tienChietKhau ?? 0);
$conLai = (float)$model->tienChuaThanhToan;
?>

<div class="view-lich-thue-readonly">
    <div class="card border mb-3">
        <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-primary">
                <i class="fa fa-calendar-alt me-1"></i> THÔNG TIN LỊCH THUÊ XE #<?= (int)$model->id ?>
            </span>
            <div>
                <?= LichThue::getDmTrangThaiLabelWithBadge($model->trang_thai) ?>
                <?php if ($model->isLichTachCon()): ?>
                    <span class="badge bg-light text-primary border ms-1">Tách từ #<?= (int)$model->id_lich_goc ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body py-2">
            <?php if ($model->trang_thai === LichThue::TT_HUYLICH && !empty($model->ly_do_huy)): ?>
                <div class="alert alert-danger py-2 px-3 mb-2">
                    <strong><i class="fa fa-ban me-1"></i> Lý do hủy lịch:</strong>
                    <?= Html::encode($model->ly_do_huy) ?>
                </div>
            <?php endif; ?>

            <div class="row g-2 small">
                <div class="col-md-4">
                    <span class="text-muted">Xe thuê:</span>
                    <div class="fw-bold"><?= $model->xe ? Html::encode($model->xe->tenXeShort2) : '-' ?></div>
                </div>
                <div class="col-md-4">
                    <span class="text-muted">Người hướng dẫn / Giáo viên:</span>
                    <div class="fw-bold"><?= $model->giaoVien ? Html::encode($model->giaoVien->ho_ten) : '-' ?></div>
                </div>
                <div class="col-md-4">
                    <span class="text-muted">Khách hàng:</span>
                    <div class="fw-bold">
                        <?= $model->khachHang ? Html::encode($model->khachHang->ho_ten) : '-' ?>
                        <?= ($model->khachHang && $model->khachHang->so_dien_thoai) ? ' (' . Html::encode($model->khachHang->so_dien_thoai) . ')' : '' ?>
                    </div>
                </div>

                <div class="col-md-3">
                    <span class="text-muted">Ngày thuê:</span>
                    <div class="fw-bold"><?= CustomFunc::convertYMDHISToDMY($model->thoi_gian_bat_dau) ?></div>
                </div>
                <div class="col-md-3">
                    <span class="text-muted">Khung giờ:</span>
                    <div class="fw-bold">
                        <?= CustomFunc::convertYMDHISToHI($model->thoi_gian_bat_dau) ?> - <?= CustomFunc::convertYMDHISToHI($model->thoi_gian_ket_thuc) ?>
                    </div>
                </div>
                <div class="col-md-2">
                    <span class="text-muted">Số giờ:</span>
                    <div class="fw-bold"><?= number_format((float)$model->so_gio, 1) ?> giờ</div>
                </div>
                <div class="col-md-2">
                    <span class="text-muted">Đơn giá:</span>
                    <div class="fw-bold"><?= number_format((float)$model->don_gia, 0, ',', '.') ?> đ</div>
                </div>
                <div class="col-md-2">
                    <span class="text-muted">Thành tiền:</span>
                    <div class="fw-bold text-primary"><?= number_format((float)$model->tongTien, 0, ',', '.') ?> đ</div>
                </div>

                <?php if (!empty($model->ghi_chu)): ?>
                    <div class="col-md-12">
                        <span class="text-muted">Ghi chú lịch thuê:</span>
                        <div class="fw-semibold"><?= nl2br(Html::encode($model->ghi_chu)) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card border mb-0">
        <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">
                <i class="fa fa-receipt me-1"></i> TÌNH HÌNH THANH TOÁN & PHIẾU THU/CHI
            </span>
            <div><?= $model->trangThaiThanhToanWithBadge ?></div>
        </div>
        <div class="card-body py-2">
            <div class="row g-2 text-center mb-2 small">
                <div class="col-md-3">
                    <div class="border rounded p-2 bg-light">
                        <div class="text-muted">Tổng thu</div>
                        <div class="fw-bold text-success"><?= number_format($tongThu, 0, ',', '.') ?> đ</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-2 bg-light">
                        <div class="text-muted">Tổng chi (hoàn)</div>
                        <div class="fw-bold text-danger"><?= number_format(abs($tongChi), 0, ',', '.') ?> đ</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-2 bg-light">
                        <div class="text-muted">Chiết khấu</div>
                        <div class="fw-bold text-info"><?= number_format($tongChietKhau, 0, ',', '.') ?> đ</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-2 bg-light">
                        <div class="text-muted">Còn lại</div>
                        <div class="fw-bold <?= $conLai > 0 ? 'text-warning' : 'text-primary' ?>">
                            <?= number_format($conLai, 0, ',', '.') ?> đ
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($phieuThus)): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0 align-middle">
                        <thead class="table-light">
                            <tr class="text-center small">
                                <th style="width: 45px;">STT</th>
                                <th>Mã phiếu</th>
                                <th>Loại</th>
                                <th>Ngày tạo</th>
                                <th>HTTT</th>
                                <th class="text-end">Số tiền</th>
                                <th class="text-end">Chiết khấu</th>
                                <th>Người tạo</th>
                                <th>Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($phieuThus as $idx => $pt): ?>
                                <tr class="small">
                                    <td class="text-center"><?= $idx + 1 ?></td>
                                    <td class="text-center fw-bold"><?= CustomFunc::fillNumber($pt->ma_so_phieu) ?></td>
                                    <td class="text-center">
                                        <?php if ($pt->loai_phieu === PhieuThu::PHIEUCHILABEL): ?>
                                            <span class="badge bg-danger">Phiếu chi</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Phiếu thu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= CustomFunc::convertYMDHISToDMYHI($pt->thoi_gian_tao) ?></td>
                                    <td class="text-center"><?= Html::encode($pt->hinh_thuc_thanh_toan) ?></td>
                                    <td class="text-end fw-bold <?= $pt->so_tien < 0 ? 'text-danger' : 'text-success' ?>">
                                        <?= number_format((float)$pt->so_tien, 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end"><?= number_format((float)$pt->chiet_khau, 0, ',', '.') ?></td>
                                    <td class="text-center"><?= $pt->nguoiTao ? Html::encode($pt->nguoiTao->shortName) : '-' ?></td>
                                    <td><?= Html::encode($pt->ghi_chu) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-muted small fst-italic text-center py-2">Chưa có phiếu thu/chi nào cho lịch thuê này.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
