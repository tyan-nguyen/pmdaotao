<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $source app\modules\taisan\models\TaiSan */
/* @var $chiTietCount int */
/* @var $childrenDirectCount int */
/* @var $childrenTotalCount int */
/* @var $filesCount int */
/* @var $formValues array */

$formValues = $formValues ?? [];
$maTaiSanVal = $formValues['ma_tai_san'] ?? '';
$tenTaiSanVal = $formValues['ten_tai_san'] ?? $source->ten_tai_san;
$soLuongVal = isset($formValues['so_luong']) ? (int)$formValues['so_luong'] : 1;
$optChiTiet = !empty($formValues['copy_chi_tiet']);
$optChildren = !empty($formValues['copy_children']);
$optFiles = !empty($formValues['copy_files']);

$chiTietDisabled = ($chiTietCount === 0 && $childrenTotalCount === 0);
$childrenDisabled = ($childrenTotalCount === 0);
$filesDisabled = ($filesCount === 0 && $childrenTotalCount === 0);
?>

<div class="tai-san-copy-form">
    <?php $form = ActiveForm::begin(['id' => 'form-copy-tai-san']); ?>

    <div id="copy-form-client-error" class="alert alert-danger py-2 px-3 small mb-3 d-none"></div>

    <!-- Block 1: Tài sản nguồn được copy -->
    <div class="card custom-card mb-3">
        <div class="card-header custom-card-header rounded-bottom-0">
            <div>
                <h6 class="card-title mb-0" style="color: red;">
                    <i class="fa fa-cube me-1"></i>Tài sản nguồn được copy
                </h6>
            </div>
        </div>
        <div class="card-body">
            <div class="fw-bold text-primary fs-6 mb-2">
                <?= Html::encode($source->ten_tai_san) ?>
                <?php if ($source->isFromXe()): ?>
                    <span class="badge bg-secondary ms-1">Liên kết QL Xe (bản copy sẽ là tài sản độc lập)</span>
                <?php endif; ?>
            </div>
            <div class="text-dark d-flex flex-wrap gap-4">
                <span><strong>Mã tài sản:</strong> <?= Html::encode($source->ma_tai_san ?: '-') ?></span>
                <span><strong>Code:</strong> <code><?= Html::encode($source->autoid ?: '-') ?></code></span>
                <span><strong>Loại tài sản:</strong> <?= Html::encode($source->loaiTaiSan ? $source->loaiTaiSan->ten : '-') ?></span>
            </div>
        </div>
    </div>

    <!-- Block 2: Thông tin tài sản copy -->
    <div class="card custom-card mb-3">
        <div class="card-header custom-card-header rounded-bottom-0">
            <div>
                <h6 class="card-title mb-0" style="color: red;">
                    <i class="fa fa-copy me-1"></i>Thông tin tài sản copy
                </h6>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label for="copy-ma-tai-san" class="form-label fw-semibold">Mã tài sản mới</label>
                    <div class="input-group">
                        <?= Html::textInput('CopyOptions[ma_tai_san]', $maTaiSanVal, [
                            'id' => 'copy-ma-tai-san',
                            'class' => 'form-control',
                            'maxlength' => 100,
                            'placeholder' => 'Nhập mã tài sản (để trống để tự sinh)...',
                        ]) ?>
                        <button type="button" class="btn btn-outline-secondary" id="btn-gen-copy-ma-tai-san" title="Tạo mã ngẫu nhiên mới">
                            <i class="fa fa-sync-alt"></i>
                        </button>
                    </div>
                    <div class="form-text">Nếu để trống, hệ thống sẽ tự sinh mã tài sản ngẫu nhiên cho bản 1.</div>
                </div>
                <div class="col-md-4">
                    <label for="copy-so-luong" class="form-label fw-semibold">Số lượng bản copy</label>
                    <?= Html::input('number', 'CopyOptions[so_luong]', $soLuongVal, [
                        'id' => 'copy-so-luong',
                        'class' => 'form-control',
                        'min' => 1,
                        'max' => 100,
                        'step' => 1,
                        'required' => true,
                    ]) ?>
                    <div class="form-text">Tối đa 100 bản/lần.</div>
                </div>
            </div>

            <div id="copy-ma-preview" class="alert alert-secondary py-2 px-3 small mb-3 d-none"></div>

            <div class="mb-3">
                <label for="copy-ten-tai-san" class="form-label fw-semibold">Tên tài sản mới</label>
                <?= Html::textInput('CopyOptions[ten_tai_san]', $tenTaiSanVal, [
                    'id' => 'copy-ten-tai-san',
                    'class' => 'form-control',
                    'maxlength' => 255,
                    'required' => true,
                    'placeholder' => 'Nhập tên tài sản mới...',
                ]) ?>
            </div>

            <div class="alert alert-info py-2 px-3 small mb-0">
                <i class="fa fa-info-circle me-1"></i>
                Toàn bộ thông tin trên bảng tài sản sẽ được sao chép mặc định; mỗi bản copy đều tự động tạo <strong>Code (autoid)</strong> mới riêng biệt.
            </div>
        </div>
    </div>

    <!-- Block 3: Tùy chọn dữ liệu copy kèm theo -->
    <div class="card custom-card mb-0">
        <div class="card-header custom-card-header rounded-bottom-0">
            <div>
                <h6 class="card-title mb-0" style="color: red;">
                    <i class="fa fa-check-square me-1"></i>Tùy chọn dữ liệu copy kèm theo
                </h6>
            </div>
        </div>
        <div class="card-body">
            <div class="form-check mb-2">
                <?= Html::checkbox('CopyOptions[copy_chi_tiet]', $optChiTiet, [
                    'id' => 'copy-opt-chi-tiet',
                    'class' => 'form-check-input',
                    'value' => 1,
                    'disabled' => $chiTietDisabled,
                ]) ?>
                <label class="form-check-label <?= $chiTietDisabled ? 'text-muted' : '' ?>" for="copy-opt-chi-tiet">
                    Copy thông số / chi tiết tài sản
                    <span class="badge <?= $chiTietCount > 0 ? 'bg-primary' : 'bg-secondary' ?> ms-1">
                        <?= (int)$chiTietCount ?> mục
                    </span>
                </label>
            </div>

            <div class="form-check mb-2">
                <?= Html::checkbox('CopyOptions[copy_children]', $optChildren, [
                    'id' => 'copy-opt-children',
                    'class' => 'form-check-input',
                    'value' => 1,
                    'disabled' => $childrenDisabled,
                ]) ?>
                <label class="form-check-label <?= $childrenDisabled ? 'text-muted' : '' ?>" for="copy-opt-children">
                    Copy tài sản thành phần
                    <span class="badge <?= $childrenTotalCount > 0 ? 'bg-info text-dark' : 'bg-secondary' ?> ms-1">
                        <?php if ($childrenTotalCount > $childrenDirectCount): ?>
                            <?= (int)$childrenDirectCount ?> trực tiếp / <?= (int)$childrenTotalCount ?> tổng cộng
                        <?php else: ?>
                            <?= (int)$childrenDirectCount ?> tài sản con
                        <?php endif; ?>
                    </span>
                </label>
                <?php if ($childrenTotalCount > 0): ?>
                    <div class="small text-muted ps-1 mt-1">
                        Mỗi tài sản thành phần được copy sẽ gắn vào tài sản mới và tự sinh Code &amp; Mã tài sản riêng.
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-check mb-0">
                <?= Html::checkbox('CopyOptions[copy_files]', $optFiles, [
                    'id' => 'copy-opt-files',
                    'class' => 'form-check-input',
                    'value' => 1,
                    'disabled' => $filesDisabled,
                ]) ?>
                <label class="form-check-label <?= $filesDisabled ? 'text-muted' : '' ?>" for="copy-opt-files">
                    Copy file / hình ảnh đính kèm
                    <span class="badge <?= $filesCount > 0 ? 'bg-success' : 'bg-secondary' ?> ms-1">
                        <?= (int)$filesCount ?> tệp
                    </span>
                </label>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<script>
(function() {
    var $form = $('#form-copy-tai-san');
    var $maInput = $('#copy-ma-tai-san');
    var $tenInput = $('#copy-ten-tai-san');
    var $soLuongInput = $('#copy-so-luong');
    var $preview = $('#copy-ma-preview');

    function generateRandomMa() {
        var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ0123456789';
        var code = '';
        for (var i = 0; i < 8; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return code;
    }

    function updateMaPreview() {
        var qty = parseInt($soLuongInput.val(), 10);
        if (isNaN(qty) || qty < 1) {
            qty = 1;
        }
        var baseMa = $.trim($maInput.val());
        if (qty <= 1) {
            $preview.addClass('d-none').empty();
            return;
        }

        var sampleBase = baseMa !== '' ? baseMa : '[Mã tự sinh]';
        var samples = [sampleBase];
        var limit = Math.min(qty, 4);
        for (var i = 2; i <= limit; i++) {
            samples.push(sampleBase + '-copy' + i);
        }
        if (qty > 4) {
            samples.push('...');
            samples.push(sampleBase + '-copy' + qty);
        }
        $preview
            .removeClass('d-none')
            .html('<strong>Mã tài sản dự kiến (' + qty + ' bản):</strong> ' +
                samples.map(function(s) {
                    return s === '...' ? '<span>...</span>' : '<code class="me-1">' + $('<div>').text(s).html() + '</code>';
                }).join(', '));
    }

    $('#btn-gen-copy-ma-tai-san').off('click.copyForm').on('click.copyForm', function() {
        $maInput.val(generateRandomMa()).trigger('input');
    });

    function escHtml(str) {
        return $('<div>').text(str == null ? '' : String(str)).html();
    }

    function showClientError(msg, $focusEl) {
        $('#copy-form-client-error')
            .removeClass('d-none')
            .html('<i class="fa fa-exclamation-triangle me-1"></i>' + escHtml(msg));
        if ($focusEl && $focusEl.length) {
            $focusEl.focus();
        }
    }

    function clearClientError() {
        $('#copy-form-client-error').addClass('d-none').empty();
    }

    $maInput.off('input.copyForm').on('input.copyForm', updateMaPreview);
    $tenInput.off('input.copyForm').on('input.copyForm', clearClientError);
    $soLuongInput.off('input.copyForm change.copyForm').on('input.copyForm change.copyForm', function() {
        clearClientError();
        updateMaPreview();
    });
    updateMaPreview();

    function handleCopyConfirm() {
        clearClientError();

        var tenVal = $.trim($tenInput.val());
        if (tenVal === '') {
            showClientError('Vui lòng nhập Tên tài sản mới.', $tenInput);
            return false;
        }

        var qty = parseInt($soLuongInput.val(), 10);
        if (isNaN(qty) || qty < 1 || qty > 100) {
            showClientError('Số lượng bản copy phải từ 1 đến 100.', $soLuongInput);
            return false;
        }

        var baseMa = $.trim($maInput.val());
        var maDesc = baseMa !== '' ? baseMa : '(Tự động sinh)';
        if (qty > 1) {
            var baseDisplay = baseMa !== '' ? baseMa : '[Mã tự sinh]';
            maDesc = baseDisplay + ', ' + baseDisplay + '-copy2' + (qty > 2 ? ' ... ' + baseDisplay + '-copy' + qty : '');
        }

        var extras = [];
        if ($('#copy-opt-chi-tiet').is(':checked')) {
            extras.push('Thông số / chi tiết tài sản');
        }
        if ($('#copy-opt-children').is(':checked')) {
            extras.push('Tài sản thành phần');
        }
        if ($('#copy-opt-files').is(':checked')) {
            extras.push('File / hình ảnh đính kèm');
        }

        if (typeof modal2 !== 'undefined' && $('#ajaxCrudModal2').length) {
            var $modal2El = $('#ajaxCrudModal2');
            var $dialog2 = $modal2El.find('.modal-dialog');
            if ($dialog2.data('origClasses') === undefined) {
                $dialog2.data('origClasses', $dialog2.attr('class'));
            }
            $dialog2.removeClass('modal-xl modal-xxl modal-lg modal-sm');

            $modal2El.off('hidden.bs.modal.restoreCopyDialog').on('hidden.bs.modal.restoreCopyDialog', function() {
                var orig = $dialog2.data('origClasses');
                if (orig) {
                    $dialog2.attr('class', orig);
                }
            });

            var liStyle = 'font-size: 15px; line-height: 1.5; padding: 10px 14px;';
            var summaryHtml = ''
                + '<div class="mb-3" style="font-size: 15px;">Bạn có chắc chắn muốn thực hiện copy tài sản với thông tin sau?</div>'
                + '<ul class="list-group list-group-flush border rounded mb-0">'
                + '  <li class="list-group-item d-flex justify-content-between align-items-center" style="' + liStyle + '">'
                + '    <span class="text-muted">Số lượng bản copy</span>'
                + '    <span class="badge bg-primary fs-6">' + qty + ' bản</span>'
                + '  </li>'
                + '  <li class="list-group-item" style="' + liStyle + '">'
                + '    <span class="text-muted d-block">Tên tài sản mới</span>'
                + '    <strong>' + escHtml(tenVal) + '</strong>'
                + '  </li>'
                + '  <li class="list-group-item" style="' + liStyle + '">'
                + '    <span class="text-muted d-block">Mã tài sản dự kiến</span>'
                + '    <code>' + escHtml(maDesc) + '</code>'
                + '  </li>'
                + '  <li class="list-group-item" style="' + liStyle + '">'
                + '    <span class="text-muted d-block">Dữ liệu copy kèm theo</span>'
                + '    <span>' + (extras.length > 0 ? escHtml(extras.join(', ')) : '<em class="text-muted">Không chọn</em>') + '</span>'
                + '  </li>'
                + '</ul>';

            modal2.show();
            modal2.setTitle('Xác nhận copy tài sản?');
            modal2.setContent('<div id="ModalRemoteConfirmForm">' + summaryHtml + '</div>');
            modal2.addFooterButton('Đóng lại', 'button', 'btn btn-default me-auto', function() {
                this.hide();
            });
            modal2.addFooterButton('<i class="fa fa-copy me-1"></i>Xác nhận Copy', 'button', 'btn btn-primary', function() {
                this.hide();
                $('#btn-submit-copy-taisan').trigger('click');
            });
            return false;
        }

        var msg = 'Xác nhận thực hiện copy tài sản?\n'
            + '- Số lượng bản copy: ' + qty + '\n'
            + '- Tên tài sản mới: ' + tenVal + '\n'
            + '- Mã tài sản: ' + maDesc + '\n'
            + '- Dữ liệu copy kèm theo: ' + (extras.length > 0 ? extras.join(', ') : 'Không chọn');

        if (window.confirm(msg)) {
            $('#btn-submit-copy-taisan').trigger('click');
        }
        return false;
    }

    $(document).off('click.confirmCopyTaiSan', '#btn-confirm-copy-taisan')
        .on('click.confirmCopyTaiSan', '#btn-confirm-copy-taisan', handleCopyConfirm);

    $form.off('submit.copyForm').on('submit.copyForm', function(e) {
        e.preventDefault();
        handleCopyConfirm();
    });
})();
</script>
