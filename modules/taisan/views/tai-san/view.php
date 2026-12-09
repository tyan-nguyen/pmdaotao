<?php

use yii\widgets\DetailView;
use app\widgets\FileDisplayWidget;
use app\modules\hocvien\models\HocVien;
use app\widgets\KhoDisplayWidget;
use app\custom\CustomFunc;
use app\modules\taisan\models\TaiSan;
use app\widgets\CardWidget;
use cangak\ajaxcrud\CrudAsset;
use yii\bootstrap5\Modal;
use yii\helpers\Html;

if (!Yii::$app->request->isAjax) {
    CrudAsset::register($this);
}

/* @var $this yii\web\View */
/* @var $model app\models\HvHocVien */
?>
<div class="hv-hoc-vien-view">

    <div class="row">
        <div class="col-xl-3 col-md-12">
            <div class="card custom-card">
                <div class="card-header custom-card-header rounded-bottom-0">
                    <div>
                        <h6 class="card-title mb-0 text-center" style="color: red;">Thông tin tài sản:</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="skill-tags">
                        <?= $model->qrLink ? ('<p style="text-align:center;">' . Html::img($model->qrLink, ['style' => 'width:100px;height:100px;']) . '</p>') : '' ?>
                        <p class="text-center mb-2">
                            <?= Html::a(
                                '<i class="fa fa-qrcode me-1"></i>In tem QR',
                                ['/taisan/tai-san/print-qr-config', 'id' => $model->id],
                                [
                                    'role' => 'modal-remote-2',
                                    'class' => 'btn btn-xs btn-outline-primary',
                                    'style' => 'float: none !important; display: inline-block !important;',
                                ]
                            ) ?>
                        </p>
                        <p><strong>Mã tài sản:</strong> <?= $model->ma_tai_san ?></p>
                        <p><strong>Tên tài sản:</strong> <?= $model->ten_tai_san ?></p>
                        <p>
                            <strong>Loại tài sản:</strong> <?= $model->loaiTaiSan ? Html::encode($model->loaiTaiSan->ten) : '' ?>
                        </p>
                        <p>
                            <strong>Danh mục tài sản:</strong> <?= $model->danhMuc ? Html::encode($model->danhMuc->ten) : '' ?>
                        </p>
                        <p><strong>Model:</strong> <?= Html::encode($model->model) ?></p>
                        <p><strong>Serial:</strong> <?= Html::encode($model->serial) ?></p>
                        <p><strong>Trạng thái:</strong> <?= TaiSan::getTrangThaiBadge($model->trang_thai) ?></p>
                        <?php if ($model->parent): ?>
                            <p>
                                <strong>Thuộc tài sản chính:</strong><br>
                                <?= Html::a(
                                    '<i class="fa fa-level-up-alt me-1"></i>' . Html::encode(($model->parent->ma_tai_san ? "[{$model->parent->ma_tai_san}] " : '') . $model->parent->ten_tai_san),
                                    ['/taisan/tai-san/view', 'id' => $model->parent->id],
                                    [
                                        'role' => 'modal-remote-2',
                                        'class' => 'badge bg-light text-primary border text-decoration-none mt-1',
                                        'style' => 'float: none !important; display: inline-block !important; white-space: normal; text-align: left;',
                                    ]
                                ) ?>
                            </p>
                        <?php endif; ?>
                        <?php if ($model->isFromXe()): ?>
                            <p>
                                <strong>Liên kết nguồn:</strong>
                                <span class="badge bg-primary">Xe (QL Xe #<?= (int)$model->ref_id ?>)</span>
                                <br>
                                <?= Html::a(
                                    '<i class="fa fa-car me-1"></i> Mở hồ sơ Xe',
                                    ['/thuexe/xe/view', 'id' => $model->ref_id],
                                    [
                                        'class' => 'btn btn-xs btn-outline-primary mt-1',
                                        'style' => 'float: none !important; display: inline-block !important;',
                                        'target' => '_blank',
                                    ]
                                ) ?>
                            </p>
                        <?php endif; ?>
                        <p><strong>Ghi chú:</strong> <?= nl2br(Html::encode($model->ghi_chu)) ?></p>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-xl-9 col-md-12">
            <div class="card custom-card">
                <div class="card-header custom-card-header rounded-bottom-0">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link show active " id="add-document-tab" data-bs-toggle="tab" href="#add-document" role="tab" aria-controls="add-student" aria-selected="false" style="color: blue;"><i class="fa fa-file"></i> Thông tin chi tiết</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="manage-tab" data-bs-toggle="tab" href="#manage-div" role="tab" aria-controls="manage-div" aria-selected="false" style="color: blue;"><i class="fa fa-list-ul"></i> Thông tin quản lý</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="history-tab" data-bs-toggle="tab" href="#history-div" role="tab" aria-controls="history-div" aria-selected="false" style="color: blue;"><i class="fa fa-history"></i> Lịch sử</a>
                        </li>

                        <!-- <li class="nav-item" role="presentation">
                        <a class="nav-link " id="add-timetable-tab" data-bs-toggle="tab" href="#add-timetable" role="tab" aria-controls="add-student" aria-selected="false"style="color: blue;"><i class="fa fa-calendar"></i> Lịch học</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link " id="exsche-tab" data-bs-toggle="tab" href="#add-exsche" role="tab" aria-controls="add-exsche" aria-selected="false"style="color: blue;"><i class="fa fa-table"></i> Lịch thi</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="list-tab" data-bs-toggle="tab" href="#list" role="tab" aria-controls="list" aria-selected="true"style="color: blue;"><i class="fa fa-address-card"></i>  Kết quả thi</a>
                    </li>-->

                    </ul>
                </div>
                <div class="card-body">
                    <div class="skill-tags">
                        <div class="tab-content" id="myTabContent">
                            <!-- Nội dung Kết quả thi -->
                            <div class="tab-pane fade " id="list" role="tabpanel" aria-labelledby="list-tab">
                                <!-- Nội dung hiển thị khi click vào "Kết quả thi" -->
                                <?php // $this->render('ket_qua_thi', ['model' => $model]) 
                                ?>
                            </div>

                            <!-- Thông tin lịch sử -->
                            <div class="tab-pane fade" id="manage-div" role="tabpanel" aria-labelledby="manage-tab">

                                <!-- Thông tin file -->
                                <div class="col-xl-12 col-md-12">
                                    <div class="card custom-card">
                                        <div class="card-header custom-card-header rounded-bottom-0">
                                            <div>
                                                <h6 class="card-title mb-0 " style="color: red;">Thông tin quản lý: </h6>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="skill-tags">
                                                <p><strong>Nhà cung cấp :</strong> <?= $model->nhaCungCap ? $model->nhaCungCap->ten : '' ?></p>
                                                <p><strong>Số tiền: </strong> <?= $model->so_tien !== null ? number_format((float)$model->so_tien) : '' ?></p>
                                                <p><strong>Số hóa đơn:</strong> <?= Html::encode($model->so_hoa_don) ?></p>
                                                <p><strong>Số hợp đồng:</strong> <?= Html::encode($model->so_hop_dong) ?></p>
                                                <p><strong>Ngày mua: </strong><?= CustomFunc::convertYMDToDMY($model->ngay_mua) ?></p>
                                                <p><strong>Thời hạn bảo hành: </strong><?= CustomFunc::convertYMDToDMY($model->thoi_han_bao_hanh) ?></p>
                                                <p><strong>Ghi chú bảo hành: </strong><?= nl2br(Html::encode($model->ghi_chu_bao_hanh)) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-12 col-md-12">
                                    <div class="card custom-card">
                                        <div class="card-header custom-card-header rounded-bottom-0">
                                            <div>
                                                <h6 class="card-title mb-0 text-center" style="color: red;">File đính kèm</h6>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="skill-tags">

                                                <?= FileDisplayWidget::widget([
                                                    'type' => 'ALL',
                                                    'doiTuong' => TaiSan::MODEL_ID,
                                                    'idDoiTuong' => $model->id,
                                                ]) ?>


                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <!-- Thông tin lịch sử -->
                            <div class="tab-pane fade" id="history-div" role="tabpanel" aria-labelledby="history-tab">

                                <!-- Thông tin file -->
                                <div class="col-xl-12 col-md-12">
                                    <?= $this->render('view_item_history', ['model' => $model]) ?>
                                </div>

                            </div>

                            <!-- Nội dung Lịch học -->
                            <div class="tab-pane fade " id="add-timetable" role="tabpanel" aria-labelledby="add-timetable-tab">
                                <!-- Nội dung hiển thị khi click vào "Lịch học " -->
                                <?php // $this->render('testTKB',['modelHV'=>$model, 'weeks' => $weeks]) 
                                ?>
                            </div>

                            <!-- Nội dung Lịch thi -->
                            <div class="tab-pane fade " id="add-exsche" role="tabpanel" aria-labelledby="add-exsche-tab">
                                <!-- Nội dung hiển thị khi click vào "Lịch thi " -->
                                <?php // $this->render('_exsche',['model'=>$model]) 
                                ?>
                            </div>

                            <!-- Nội dung Tài liệu khóa học -->
                            <div class="tab-pane fade show active" id="add-document" role="tabpanel" aria-labelledby="add-document-tab">

                                <div class="col-xl-12 col-md-12">
                                    <?= $this->render('_view_chi_tiet', ['model' => $model]) ?>
                                </div>

                                <div class="col-xl-12 col-md-12">
                                    <?= $this->render('_view_tai_san_con', ['model' => $model]) ?>
                                </div>

                                <div class="col-xl-12 col-md-12">
                                    <div class="card custom-card">
                                        <div class="card-header custom-card-header rounded-bottom-0">
                                            <div>
                                                <h6 class="card-title mb-0 text-center" style="color: red;">Hình ảnh</h6>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="skill-tags">

                                                <?= FileDisplayWidget::widget([
                                                    'type' => 'IMAGE',
                                                    'doiTuong' => TaiSan::MODEL_ID,
                                                    'idDoiTuong' => $model->id,
                                                ]) ?>


                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php /* ?>
                                <?php
                                if (in_array($model->id_hang, HocVien::LOAI_HOC_VIEN_XE_MAY)) {
                                ?>

                                    <?php
                                    CardWidget::begin([
                                        'title' => 'Lịch sử thu hộ',
                                    ]);
                                    ?>

                                    <table class="table table-bordered table-responsive" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Loại thu</th>
                                                <th>Ngày đóng</th>
                                                <th>Số tiền</th>
                                                <th>Hình thức</th>
                                                <th>Người thu</th>
                                                <th>Ghi chú</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($model->dongTienLePhi != null) {
                                                $stt = 0;
                                                foreach ($model->dongTienLePhi as $tienLePhi) {
                                                    $stt++;
                                            ?>
                                                    <tr>
                                                        <td><?= $stt ?></td>
                                                        <td><?= $tienLePhi['type'] === 'ThuLanDau' ? 'Thu kèm học phí' : 'Thu hóa đơn lẻ' ?></td>
                                                        <td><?= $tienLePhi['thoi_gian'] ?></td>
                                                        <td><?= number_format($tienLePhi['so_tien']) ?></td>
                                                        <td><?= $tienLePhi['hinh_thuc'] ?></td>
                                                        <td><?= $tienLePhi['nguoi_thu'] ?></td>
                                                        <td><?= $tienLePhi['ghi_chu'] ?></td>
                                                    </tr>
                                                <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">Chưa có dữ liệu</td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>

                                    <?php
                                    CardWidget::end();
                                    ?>

                                    <?php
                                    CardWidget::begin([
                                        'title' => 'Lịch sử thi',
                                    ]);
                                    ?>

                                    <table class="table table-bordered table-responsive" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Kỳ thi</th>
                                                <th>SBD</th>
                                                <th>Họ tên</th>
                                                <th>Ngày sinh</th>
                                                <th>Số CMT</th>
                                                <th>Ghi chú</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $stt = 0;
                                            if ($model->fileThiXeMayContents != null) {
                                                foreach ($model->fileThiXeMayContents as $fileThiXeMayContent) {
                                                    $stt++;
                                            ?>
                                                    <tr>
                                                        <td><?= $stt ?></td>
                                                        <td><?= $fileThiXeMayContent->file->ten_khoa_thi ?></td>
                                                        <td><?= $fileThiXeMayContent->sbd ?></td>
                                                        <td><?= $fileThiXeMayContent->ho_ten ?></td>
                                                        <td><?= $fileThiXeMayContent->ngay_sinh ?></td>
                                                        <td><?= $fileThiXeMayContent->cccd ?></td>
                                                        <td><?= $fileThiXeMayContent->ghi_chu ?></td>
                                                    </tr>
                                                <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">Chưa có dữ liệu</td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>

                                    <?php
                                    CardWidget::end();
                                    ?>
                                <?php } ?>

                                <?= FileDisplayWidget::widget([
                                    'type' => 'ALL',
                                    'doiTuong' => HocVien::MODEL_ID,
                                    'idDoiTuong' => $model->id,
                                ]) ?>

                                <?= KhoDisplayWidget::widget([
                                    'doiTuong' => HocVien::MODEL_ID,
                                    'idDoiTuong' => $model->id
                                ]) ?>

                                <?php */ ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php if (!Yii::$app->request->isAjax): ?>
    <?php Modal::begin([
        'options' => [
            'id' => 'ajaxCrudModal2',
            'tabindex' => false,
        ],
        'closeButton' => ['label' => '<span aria-hidden=\'true\'>×</span>'],
        'id' => 'ajaxCrudModal2',
        'footer' => '',
        'size' => Modal::SIZE_LARGE,
    ]) ?>
    <?php Modal::end(); ?>
<?php endif; ?>

<script>
    (function() {
        function reloadTaiSanChiTiet() {
            var $wrapper = $('#tai-san-chi-tiet-wrapper');
            if (!$wrapper.length) return;
            var url = $wrapper.data('list-url');
            if (!url) return;
            $.get(url, function(html) {
                $wrapper.replaceWith(html);
            });
        }

        function reloadTaiSanChildren() {
            var $wrapper = $('#tai-san-children-wrapper');
            if (!$wrapper.length) return;
            var url = $wrapper.data('list-url');
            if (!url) return;
            $.get(url, function(html) {
                $wrapper.replaceWith(html);
            });
            if ($('#crud-datatable-pjax').length && $.pjax) {
                $.pjax.reload({ container: '#crud-datatable-pjax', async: false });
            }
        }

        // Gỡ liên kết tài sản con khỏi tài sản cha
        $(document).off('click.tsDetachChild', '.btn-detach-child-ts').on('click.tsDetachChild', '.btn-detach-child-ts', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            if (!url) return;
            if (!confirm('Bạn có chắc chắn muốn gỡ liên kết tài sản thành phần này? (Tài sản vẫn tồn tại độc lập, không bị xóa)')) {
                return;
            }
            $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                success: function() {
                    reloadTaiSanChildren();
                },
                error: function() {
                    alert('Không thể gỡ liên kết tài sản. Vui lòng thử lại.');
                }
            });
        });

        // Xóa trực tiếp từng dòng chi tiết tài sản
        $(document).off('click.tsctDelete', '.btn-delete-tsct-item').on('click.tsctDelete', '.btn-delete-tsct-item', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            if (!url) return;
            if (!confirm('Bạn có chắc chắn muốn xóa chi tiết này không?')) {
                return;
            }
            $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                success: function() {
                    reloadTaiSanChiTiet();
                },
                error: function() {
                    alert('Không thể xóa chi tiết này. Vui lòng thử lại.');
                }
            });
        });

        // Tự động reload danh sách chi tiết hoặc tài sản con sau khi Thêm / Sửa trên modal #ajaxCrudModal2
        $(document).off('ajaxComplete.tsctReload').on('ajaxComplete.tsctReload', function(event, xhr, settings) {
            if (!settings || !settings.url) return;
            if (settings.type && settings.type.toUpperCase() === 'POST' && xhr.responseJSON && xhr.responseJSON.forceClose) {
                if (settings.url.indexOf('tai-san-chi-tiet/create') !== -1 || settings.url.indexOf('tai-san-chi-tiet/update') !== -1) {
                    reloadTaiSanChiTiet();
                } else if (settings.url.indexOf('tai-san/attach-children') !== -1 || settings.url.indexOf('from_view=1') !== -1) {
                    reloadTaiSanChildren();
                }
            }
        });

        // Giữ trạng thái scroll của modal cha (#ajaxCrudModal) sau khi đóng modal con (#ajaxCrudModal2)
        $(document).off('hidden.bs.modal.keepParentScroll', '#ajaxCrudModal2')
            .on('hidden.bs.modal.keepParentScroll', '#ajaxCrudModal2', function() {
                if ($('#ajaxCrudModal').hasClass('show')) {
                    $('body').addClass('modal-open').css('overflow', 'hidden');
                    $('#ajaxCrudModal').css('overflow-y', 'auto');
                }
            });
    })();
</script>

<style>
    #ajaxCrudModal2 {
        z-index: 1065 !important;
    }
</style>