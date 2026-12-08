<?php

use app\custom\CustomFunc;
use app\modules\nhanvien\models\NhanVien;
use app\modules\nhanvien\models\PhongBan;
use app\modules\taisan\models\DanhMucTaiSan;
use app\modules\taisan\models\DmDonVi;
use app\modules\taisan\models\LoaiTaiSan;
use app\modules\taisan\models\TaiSan;
use app\modules\taisan\models\ViTri;
use app\widgets\CardWidget;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\bootstrap5\Html;
use yii\helpers\Url;
use yii\web\JsExpression;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\TaiSan */
/* @var $form yii\widgets\ActiveForm */

// Chuyển đổi ngày từ yyyy-mm-dd sang dd/mm/yyyy để hiển thị trên DatePicker
foreach (['ngay_mua', 'thoi_han_bao_hanh', 'ngay_dua_vao_su_dung'] as $dateAttr) {
    if (!empty($model->$dateAttr) && preg_match('/^\d{4}-\d{2}-\d{2}/', (string)$model->$dateAttr)) {
        $model->$dateAttr = CustomFunc::convertYMDToDMY($model->$dateAttr);
    }
}

$dropdownParentExpr = new JsExpression('$("#ajaxCrudModal2.show .modal-body").length ? $("#ajaxCrudModal2.show .modal-body") : ($("#ajaxCrudModal .modal-body").length ? $("#ajaxCrudModal .modal-body") : $(document.body))');
$showMapInit = empty($model->vi_tri_id) && !empty($model->toa_do);
?>

<style>
    #ajaxCrudModal .modal-body,
    #ajaxCrudModal2 .modal-body {
        position: relative;
    }

    .tai-san-form .select2-container {
        width: 100% !important;
    }

    #ajaxCrudModal .select2-container--open {
        z-index: 10060 !important;
    }

    #ajaxCrudModal2 .select2-container--open {
        z-index: 10080 !important;
    }
</style>

<div class="tai-san-form">

    <?php if ($model->isFromXe()): ?>
        <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center py-2 px-3 mb-3 gap-2">
            <div>
                <i class="fa fa-car me-1"></i>
                Tài sản này được liên kết đồng bộ từ <strong>Quản lý Xe (ptx_xe #<?= (int)$model->ref_id ?>)</strong>. Thông tin chung của xe nên được cập nhật bên module Quản lý Xe.
            </div>
            <?= Html::a('<i class="fa fa-external-link-alt me-1"></i> Mở hồ sơ Xe', ['/thuexe/xe/view', 'id' => $model->ref_id], [
                'class' => 'btn btn-sm btn-outline-primary',
                'target' => '_blank',
            ]) ?>
        </div>
    <?php endif; ?>

    <?php $form = ActiveForm::begin(); ?>
    <?php CardWidget::begin(['title' => 'THÔNG TIN TÀI SẢN']) ?>
    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'ma_tai_san', [
                'template' => "{label}\n<div class=\"input-group\">{input}<button type=\"button\" class=\"btn btn-outline-secondary\" id=\"btn-gen-ma-tai-san\" title=\"Sinh mã mới ngẫu nhiên 8 ký tự\"><i class=\"fa fa-refresh\"></i></button></div>\n<div id=\"ma-tai-san-check-msg\" class=\"small mt-1\"></div>\n{error}",
            ])->textInput([
                'maxlength' => true,
                'id' => 'taisan-ma_tai_san',
                'placeholder' => 'Tự sinh 8 ký tự hoặc nhập thủ công...',
                'style' => 'text-transform: uppercase; font-weight: 600;',
            ]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'ten_tai_san')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'model')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'serial')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'loai_tai_san_id')->widget(Select2::class, [
                'data' => LoaiTaiSan::getList(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn loại tài sản...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idLoaiTaiSan',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => $dropdownParentExpr,
                ],
            ]); ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'danh_muc_id')->widget(Select2::class, [
                'data' => DanhMucTaiSan::getList(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn danh mục...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idDanhMuc',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => $dropdownParentExpr,
                ],
            ]); ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'trang_thai')->widget(Select2::class, [
                'data' => TaiSan::getDmTrangThai(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn trạng thái...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idTrangThaiTaiSan',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => $dropdownParentExpr,
                ],
            ]); ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'parent_id')->widget(Select2::class, [
                'data' => TaiSan::getListParentCandidates($model->isNewRecord ? null : $model->id),
                'language' => 'vi',
                'options' => [
                    'placeholder' => '-- Độc lập (không thuộc tài sản nào) --',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idParentTaiSan',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => $dropdownParentExpr,
                ],
            ]); ?>
        </div>

        <div class="col-md-12">
            <?= $form->field($model, 'ghi_chu')->textarea(['rows' => 1]) ?>
        </div>
    </div>
    <?php CardWidget::end() ?>

    <div id="tai-san-chi-tiet-card" class="d-none">
        <?php CardWidget::begin(['title' => 'THÔNG TIN CHI TIẾT TÀI SẢN']) ?>
        <div id="tai-san-chi-tiet-body"></div>
        <?php CardWidget::end() ?>
    </div>

    <?php CardWidget::begin(['title' => 'THÔNG TIN QUẢN LÝ']) ?>
    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'nha_cung_cap_id')->widget(Select2::class, [
                'data' => DmDonVi::getList('ban_hang'),
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn đơn vị...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idNhaCungCap',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => $dropdownParentExpr,
                ],
            ]); ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'so_tien')->textInput(['maxlength' => true]) ?>
        </div>

        <div class="col-md-3">
            <?= $form->field($model, 'so_hoa_don')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'so_hop_dong')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'ngay_mua')->widget(DatePicker::classname(), [
                'options' => [
                    'placeholder' => 'dd/mm/yyyy...',
                    'autocomplete' => 'off',
                ],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'zIndexOffset' => '9999',
                    'todayHighlight' => true,
                    'todayBtn' => true,
                ],
            ]); ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'thoi_han_bao_hanh')->widget(DatePicker::classname(), [
                'options' => [
                    'placeholder' => 'dd/mm/yyyy...',
                    'autocomplete' => 'off',
                ],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'zIndexOffset' => '9999',
                    'todayHighlight' => true,
                    'todayBtn' => true,
                ],
            ]); ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'ghi_chu_bao_hanh')->textarea(['rows' => 1]) ?>
        </div>
    </div>
    <?php CardWidget::end() ?>

    <?php CardWidget::begin(['title' => 'THÔNG TIN SỬ DỤNG']) ?>
    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'ngay_dua_vao_su_dung')->widget(DatePicker::classname(), [
                'options' => [
                    'placeholder' => 'dd/mm/yyyy...',
                    'autocomplete' => 'off',
                ],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'zIndexOffset' => '9999',
                    'todayHighlight' => true,
                    'todayBtn' => true,
                ],
            ]); ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'nguoi_chiu_trach_nhiem_id')->widget(Select2::class, [
                'data' => NhanVien::getList(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn nhân viên phụ trách...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idNguoiChiuTrachNhiem',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => $dropdownParentExpr,
                ],
            ]); ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'phong_ban_id')->widget(Select2::class, [
                'data' => PhongBan::getList(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn phòng ban...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idPhongBanTaiSan',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => $dropdownParentExpr,
                ],
            ]); ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'vi_tri_id')->widget(Select2::class, [
                'data' => ViTri::getList(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn vị trí trong danh mục...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idViTriTaiSan',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                    'dropdownParent' => $dropdownParentExpr,
                ],
            ]); ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'muc_dich_su_dung')->textarea(['rows' => 1]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'toa_do', [
                'template' => "{label}\n<div class=\"input-group\">{input}<button type=\"button\" class=\"btn btn-outline-primary\" id=\"btn-toggle-map-taisan\"><i class=\"fa fa-map-marker-alt me-1\"></i> Chấm điểm bản đồ</button></div>\n<small class=\"text-muted\">Chỉ dùng khi vị trí không nằm trong danh mục Vị trí.</small>\n{error}",
            ])->textInput([
                'maxlength' => true,
                'id' => 'taisan-toa_do',
                'placeholder' => 'Tọa độ lat, lng (nếu không chọn danh mục vị trí)...',
            ]) ?>
        </div>

        <div class="col-md-12 mt-2 <?= $showMapInit ? '' : 'd-none' ?>" id="tai-san-map-wrapper">
            <?= $this->render('@app/modules/taisan/views/vi-tri/_map_picker', [
                'mapId' => 'map-picker-tai-san',
                'inputSelector' => '#taisan-toa_do',
                'initialCoords' => $model->toa_do,
                'height' => 300,
                'onPickJs' => 'function() {
                    if ($("#idViTriTaiSan").val()) {
                        $("#idViTriTaiSan").val(null).trigger("change.select2");
                    }
                }',
            ]) ?>
        </div>
    </div>
    <?php CardWidget::end() ?>

    <?php if (!Yii::$app->request->isAjax) { ?>
        <div class="form-group">
            <?= Html::submitButton($model->isNewRecord ? 'Thêm mới' : 'Cập nhật', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        </div>
    <?php } ?>

    <?php ActiveForm::end(); ?>

</div>

<?php
$urlGetChiTiet = Url::to(['/taisan/tai-san/get-chi-tiet-by-loai']);
$urlGenMa = Url::to(['/taisan/tai-san/generate-ma-tai-san']);
$urlCheckMa = Url::to(['/taisan/tai-san/check-ma-tai-san']);
$taiSanIdJs = $model->isNewRecord ? '' : (int)$model->id;
?>
<script>
    (function() {
        var urlGetChiTiet = <?= json_encode($urlGetChiTiet) ?>;
        var urlGenMa = <?= json_encode($urlGenMa) ?>;
        var urlCheckMa = <?= json_encode($urlCheckMa) ?>;
        var taiSanId = <?= json_encode($taiSanIdJs) ?>;
        var isMaValid = true;
        var maCheckTimer = null;

        function setSubmitDisabled(disabled) {
            var $btns = $('#ajaxCrudModal button[type="submit"], .tai-san-form button[type="submit"]');
            $btns.prop('disabled', disabled);
        }

        function checkMaTaiSan(val) {
            var ma = $.trim(val || '');
            var $input = $('#taisan-ma_tai_san');
            var $msg = $('#ma-tai-san-check-msg');

            if (ma === '') {
                isMaValid = false;
                $input.addClass('is-invalid').removeClass('is-valid');
                $msg.html('<span class="text-danger"><i class="fa fa-times-circle me-1"></i> Mã tài sản không được để trống.</span>');
                setSubmitDisabled(true);
                return;
            }

            $.ajax({
                url: urlCheckMa,
                type: 'GET',
                dataType: 'json',
                data: {
                    ma_tai_san: ma,
                    id: taiSanId
                },
                success: function(res) {
                    if (res && res.exists) {
                        isMaValid = false;
                        $input.addClass('is-invalid').removeClass('is-valid');
                        $msg.html('<span class="text-danger"><i class="fa fa-exclamation-triangle me-1"></i> ' + res.message + '</span>');
                        setSubmitDisabled(true);
                    } else {
                        isMaValid = true;
                        $input.removeClass('is-invalid').addClass('is-valid');
                        $msg.html('<span class="text-success"><i class="fa fa-check-circle me-1"></i> Mã tài sản hợp lệ.</span>');
                        setSubmitDisabled(false);
                    }
                }
            });
        }

        $(document).off('input.tsMa blur.tsMa', '#taisan-ma_tai_san').on('input.tsMa blur.tsMa', '#taisan-ma_tai_san', function() {
            var val = $(this).val();
            clearTimeout(maCheckTimer);
            maCheckTimer = setTimeout(function() {
                checkMaTaiSan(val);
            }, 300);
        });

        $(document).off('click.tsGenMa', '#btn-gen-ma-tai-san').on('click.tsGenMa', '#btn-gen-ma-tai-san', function() {
            var $btn = $(this);
            $btn.prop('disabled', true);
            $.ajax({
                url: urlGenMa,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res && res.ma_tai_san) {
                        $('#taisan-ma_tai_san').val(res.ma_tai_san);
                        checkMaTaiSan(res.ma_tai_san);
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false);
                }
            });
        });

        $(document).off('submit.tsMaCheck', '.tai-san-form form').on('submit.tsMaCheck', '.tai-san-form form', function(e) {
            if (!isMaValid) {
                e.preventDefault();
                $('#taisan-ma_tai_san').focus();
                return false;
            }
        });

        // Quản lý load chi tiết động theo loại tài sản
        function loadChiTietByLoai(loaiId) {
            var $card = $('#tai-san-chi-tiet-card');
            var $body = $('#tai-san-chi-tiet-body');

            if (!loaiId) {
                $body.html('');
                $card.addClass('d-none');
                return;
            }

            $body.html('<div class="text-muted small py-2"><i class="fa fa-spinner fa-spin me-1"></i> Đang tải danh sách chi tiết...</div>');
            $card.removeClass('d-none');

            $.ajax({
                url: urlGetChiTiet,
                type: 'GET',
                data: {
                    loai_tai_san_id: loaiId,
                    tai_san_id: taiSanId
                },
                success: function(html) {
                    if (html && $.trim(html) !== '') {
                        $body.html(html);
                        $card.removeClass('d-none');
                    } else {
                        $body.html('');
                        $card.addClass('d-none');
                    }
                },
                error: function() {
                    $body.html('<div class="alert alert-danger py-2 mb-0">Không thể tải danh sách chi tiết cho loại tài sản này.</div>');
                }
            });
        }

        $(document).off('change.tsctLoai', '#idLoaiTaiSan').on('change.tsctLoai', '#idLoaiTaiSan', function() {
            loadChiTietByLoai($(this).val());
        });

        var initLoaiId = $('#idLoaiTaiSan').val();
        if (initLoaiId) {
            loadChiTietByLoai(initLoaiId);
        }

        // Quản lý Vị trí danh mục vs Chấm điểm bản đồ
        $(document).off('click.tsMapToggle', '#btn-toggle-map-taisan').on('click.tsMapToggle', '#btn-toggle-map-taisan', function() {
            var $wrap = $('#tai-san-map-wrapper');
            $wrap.toggleClass('d-none');
            if (!$wrap.hasClass('d-none')) {
                if (window.TaiSanMapInstances && window.TaiSanMapInstances['map-picker-tai-san']) {
                    setTimeout(function() {
                        window.TaiSanMapInstances['map-picker-tai-san'].invalidate();
                    }, 150);
                }
            }
        });

        $(document).off('change.tsViTri', '#idViTriTaiSan').on('change.tsViTri', '#idViTriTaiSan', function() {
            if ($(this).val()) {
                $('#tai-san-map-wrapper').addClass('d-none');
                if (window.TaiSanMapInstances && window.TaiSanMapInstances['map-picker-tai-san']) {
                    window.TaiSanMapInstances['map-picker-tai-san'].clearMarker();
                } else {
                    $('#taisan-toa_do').val('');
                }
            } else {
                // Khi xóa chọn danh mục vị trí -> mở bản đồ để chấm điểm
                $('#tai-san-map-wrapper').removeClass('d-none');
                if (window.TaiSanMapInstances && window.TaiSanMapInstances['map-picker-tai-san']) {
                    setTimeout(function() {
                        window.TaiSanMapInstances['map-picker-tai-san'].invalidate();
                    }, 150);
                }
            }
        });

        // Đóng Select2 đang mở khi cuộn modal để tránh lệch vị trí dropdown
        $('#ajaxCrudModal, #ajaxCrudModal .modal-body, #ajaxCrudModal2, #ajaxCrudModal2 .modal-body')
            .off('scroll.select2TaiSanFix')
            .on('scroll.select2TaiSanFix', function() {
                $('.tai-san-form .select2-hidden-accessible, #tbody-tai-san-chi-tiet-form .select2-hidden-accessible').each(function() {
                    if ($(this).data('select2')) {
                        $(this).select2('close');
                    }
                });
            });
    })();
</script>
