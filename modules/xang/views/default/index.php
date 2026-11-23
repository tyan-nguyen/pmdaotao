<?php

use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Hệ thống Quản lý Đổ xăng xe';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="xang-default-index">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="text-primary mb-1"><i class="fa fa-gas-pump me-2"></i> QUẢN LÝ ĐỔ XĂNG XE</h4>
            <p class="text-muted mb-0">Hệ thống theo dõi nhật ký đổ xăng xe, chụp ảnh camera tự động và quy trình xác nhận dành cho lái xe.</p>
        </div>
        <div>
            <?= Html::a('<i class="fa fa-plus-circle me-1"></i> Thêm mới đổ xăng', ['/xang/do-xang/create'], [
                'class' => 'btn btn-primary me-2',
                'role' => 'modal-remote'
            ]) ?>
            <?= Html::a('<i class="fa fa-check-square-o me-1"></i> Xác nhận của tôi', ['/xang/xac-nhan'], [
                'class' => 'btn btn-success'
            ]) ?>
        </div>
    </div>

    <!-- Hàng thống kê tổng quan -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-primary border-start border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Cây xăng hoạt động</div>
                            <div class="h4 mb-0 fw-bold text-gray-800"><?= number_format($countCayXang) ?></div>
                        </div>
                        <div class="fs-1 text-primary opacity-50"><i class="fa fa-building"></i></div>
                    </div>
                    <div class="mt-2">
                        <a href="<?= Url::to(['/xang/cay-xang']) ?>" class="small text-primary text-decoration-none">Xem danh mục <i class="fa fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-info border-start border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Lượt đổ xăng hôm nay</div>
                            <div class="h4 mb-0 fw-bold text-gray-800"><?= number_format($countDoXangHomNay) ?></div>
                        </div>
                        <div class="fs-1 text-info opacity-50"><i class="fa fa-tachometer"></i></div>
                    </div>
                    <div class="mt-2">
                        <a href="<?= Url::to(['/xang/do-xang', 'DoXangSearch[tu_ngay]' => date('d/m/Y'), 'DoXangSearch[den_ngay]' => date('d/m/Y')]) ?>" class="small text-info text-decoration-none">Xem chi tiết <i class="fa fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-warning border-start border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Chờ tôi xác nhận</div>
                            <div class="h4 mb-0 fw-bold text-gray-800"><?= number_format($countChoXacNhanCuaToi) ?></div>
                        </div>
                        <div class="fs-1 text-warning opacity-50"><i class="fa fa-clock-o"></i></div>
                    </div>
                    <div class="mt-2">
                        <a href="<?= Url::to(['/xang/xac-nhan', 'XacNhanDoXangSearch[trang_thai_xac_nhan]' => 'MOI']) ?>" class="small text-warning text-decoration-none fw-bold">Xác nhận ngay <i class="fa fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-success border-start border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Đã xác nhận tháng này</div>
                            <div class="h4 mb-0 fw-bold text-gray-800"><?= number_format($countDaXacNhanThangNay) ?></div>
                        </div>
                        <div class="fs-1 text-success opacity-50"><i class="fa fa-check-circle"></i></div>
                    </div>
                    <div class="mt-2">
                        <a href="<?= Url::to(['/xang/do-xang', 'DoXangSearch[trang_thai_xac_nhan]' => 'DA_XAC_NHAN']) ?>" class="small text-success text-decoration-none">Xem báo cáo <i class="fa fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Các khối điều hướng chính -->
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="badge bg-primary-subtle text-primary p-3 rounded-circle fs-3">
                            <i class="fa fa-id-card"></i>
                        </span>
                    </div>
                    <h5 class="card-title fw-bold">Xác nhận Đổ xăng của tôi</h5>
                    <p class="card-text text-muted small">
                        Dành cho nhân viên lái xe kiểm tra các lượt đổ xăng được phân công, đối chiếu ảnh chụp camera và thực hiện bấm Xác nhận hoặc Từ chối kèm lý do.
                    </p>
                    <a href="<?= Url::to(['/xang/xac-nhan']) ?>" class="btn btn-outline-primary btn-sm">Truy cập xác nhận</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="badge bg-info-subtle text-info p-3 rounded-circle fs-3">
                            <i class="fa fa-list-alt"></i>
                        </span>
                    </div>
                    <h5 class="card-title fw-bold">Nhật ký Đổ xăng xe</h5>
                    <p class="card-text text-muted small">
                        Dành cho người trực và ban quản lý: Ghi nhận thêm mới lượt đổ xăng, lọc tìm kiếm đa năng từ ngày - đến ngày, theo xe, nhân viên và xuất Excel, In trực tiếp.
                    </p>
                    <a href="<?= Url::to(['/xang/do-xang']) ?>" class="btn btn-outline-info btn-sm">Quản lý nhật ký</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="badge bg-secondary-subtle text-secondary p-3 rounded-circle fs-3">
                            <i class="fa fa-cogs"></i>
                        </span>
                    </div>
                    <h5 class="card-title fw-bold">Danh mục Cây xăng</h5>
                    <p class="card-text text-muted small">
                        Quản lý danh sách các điểm cấp nhiên liệu / cây xăng, cấu hình URL API camera chụp ảnh tự động khi các xe vào tiếp nhiên liệu.
                    </p>
                    <a href="<?= Url::to(['/xang/cay-xang']) ?>" class="btn btn-outline-secondary btn-sm">Quản lý cây xăng</a>
                </div>
            </div>
        </div>
    </div>

</div>