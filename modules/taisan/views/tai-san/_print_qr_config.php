<?php

use yii\bootstrap5\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $models app\modules\taisan\models\TaiSan[] */
/* @var $ids int[] */

$first = $models[0];
$firstQr = $first->getQrLink();
$firstMa = trim((string)$first->ma_tai_san) !== '' ? $first->ma_tai_san : $first->autoid;
$firstTen = (string)$first->ten_tai_san;
$firstPhongBan = $first->phongBan ? (string)$first->phongBan->ten_phong_ban : '';
$totalAssets = count($models);
?>

<style>
    .qr-preview-stage {
        background: #f4f6f9;
        border: 1px dashed #cbd5e1;
        border-radius: 6px;
        padding: 16px;
        min-height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow-x: auto;
    }

    .qr-preview-row {
        display: flex;
        align-items: stretch;
        justify-content: center;
        gap: 2mm;
    }

    .qr-preview-label {
        background: #ffffff;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        overflow: hidden;
        color: #111827;
        font-family: Arial, Helvetica, sans-serif;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
    }

    .qr-preview-label.has-border {
        border: 1px solid #334155;
    }

    .qr-preview-label.no-border {
        border: 1px dashed #cbd5e1;
    }

    .qr-preview-label .qr-box {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qr-preview-label .qr-box img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        image-rendering: pixelated;
    }

    .qr-preview-label .info-box {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .qr-preview-label .lbl-ma {
        font-weight: 700;
        color: #000000;
        line-height: 1.15;
        word-break: break-all;
    }

    .qr-preview-label .lbl-ten {
        font-weight: 700;
        color: #111827;
        line-height: 1.22;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .qr-preview-label .lbl-pb {
        color: #374151;
        line-height: 1.2;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Preset 80x40mm */
    .qr-preview-label.size-80x40 {
        width: 80mm;
        height: 40mm;
        padding: 3mm;
        gap: 3mm;
    }
    .qr-preview-label.size-80x40 .qr-box {
        width: 30mm;
        height: 30mm;
    }
    .qr-preview-label.size-80x40 .lbl-ma {
        font-size: 11pt;
        margin-bottom: 1.2mm;
    }
    .qr-preview-label.size-80x40 .lbl-ten {
        font-size: 9.5pt;
        -webkit-line-clamp: 3;
        margin-bottom: 1mm;
    }
    .qr-preview-label.size-80x40 .lbl-pb {
        font-size: 8.5pt;
        -webkit-line-clamp: 2;
    }

    /* Preset 80x50mm */
    .qr-preview-label.size-80x50 {
        width: 80mm;
        height: 50mm;
        padding: 3.5mm;
        gap: 3.5mm;
    }
    .qr-preview-label.size-80x50 .qr-box {
        width: 34mm;
        height: 34mm;
    }
    .qr-preview-label.size-80x50 .lbl-ma {
        font-size: 12pt;
        margin-bottom: 1.5mm;
    }
    .qr-preview-label.size-80x50 .lbl-ten {
        font-size: 10.5pt;
        -webkit-line-clamp: 3;
        margin-bottom: 1.5mm;
    }
    .qr-preview-label.size-80x50 .lbl-pb {
        font-size: 9.5pt;
        -webkit-line-clamp: 2;
    }

    /* Preset 40x30mm */
    .qr-preview-label.size-40x30 {
        width: 40mm;
        height: 30mm;
        padding: 1.5mm;
        gap: 1.5mm;
    }
    .qr-preview-label.size-40x30 .qr-box {
        width: 14.5mm;
        height: 14.5mm;
    }
    .qr-preview-label.size-40x30 .lbl-ma {
        font-size: 8pt;
        margin-bottom: 0.7mm;
    }
    .qr-preview-label.size-40x30 .lbl-ten {
        font-size: 6.8pt;
        -webkit-line-clamp: 3;
        margin-bottom: 0.6mm;
    }
    .qr-preview-label.size-40x30 .lbl-pb {
        font-size: 6pt;
        -webkit-line-clamp: 2;
    }
</style>

<div class="tai-san-print-qr-config">
    <form id="form-print-qr-config" action="<?= Url::to(['/taisan/tai-san/print-qr']) ?>" method="post" target="_blank">
        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
        <?= Html::hiddenInput('ids', implode(',', $ids)) ?>

        <!-- Block 1: Tài sản được chọn in -->
        <div class="card custom-card mb-3">
            <div class="card-header custom-card-header rounded-bottom-0">
                <div>
                    <h6 class="card-title mb-0" style="color: red;">
                        <i class="fa fa-list-alt me-1"></i>Danh sách tài sản được chọn in (<?= $totalAssets ?> tài sản)
                    </h6>
                </div>
            </div>
            <div class="card-body py-2 px-3">
                <?php if ($totalAssets === 1): ?>
                    <div class="fw-bold text-primary mb-1"><?= Html::encode($firstTen) ?></div>
                    <div class="small text-dark d-flex flex-wrap gap-4">
                        <span><strong>Mã TS:</strong> <?= Html::encode($firstMa) ?></span>
                        <span><strong>Code:</strong> <code><?= Html::encode($first->autoid) ?></code></span>
                        <span><strong>Phòng ban:</strong> <?= Html::encode($firstPhongBan !== '' ? $firstPhongBan : 'Chưa gán') ?></span>
                    </div>
                <?php else: ?>
                    <div style="max-height: 120px; overflow-y: auto;">
                        <ul class="list-group list-group-flush small mb-0">
                            <?php foreach ($models as $idx => $item): ?>
                                <li class="list-group-item px-0 py-1 d-flex justify-content-between align-items-center">
                                    <span>
                                        <strong><?= ($idx + 1) ?>.</strong>
                                        <span class="badge bg-light text-dark border me-1"><?= Html::encode(trim((string)$item->ma_tai_san) !== '' ? $item->ma_tai_san : $item->autoid) ?></span>
                                        <?= Html::encode($item->ten_tai_san) ?>
                                    </span>
                                    <span class="text-muted ms-2"><?= Html::encode($item->phongBan ? $item->phongBan->ten_phong_ban : '') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Block 2: Cấu hình kích thước & tùy chọn in -->
        <div class="card custom-card mb-3">
            <div class="card-header custom-card-header rounded-bottom-0">
                <div>
                    <h6 class="card-title mb-0" style="color: red;">
                        <i class="fa fa-sliders-h me-1"></i>Cấu hình kích thước &amp; tùy chọn in tem
                    </h6>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="qr-cfg-size" class="form-label fw-semibold">Kích thước tem</label>
                        <?= Html::dropDownList('size', '80x40', [
                            '80x40' => '80 × 40 mm',
                            '80x50' => '80 × 50 mm',
                            '40x30' => '40 × 30 mm',
                        ], ['id' => 'qr-cfg-size', 'class' => 'form-select']) ?>
                    </div>

                    <div class="col-md-4 d-none" id="wrap-qr-cfg-cols">
                        <label for="qr-cfg-cols" class="form-label fw-semibold">Bố cục cột (40×30mm)</label>
                        <?= Html::dropDownList('cols', '1', [
                            '1' => '1 cột (1 tem / hàng)',
                            '2' => '2 cột (2 tem / hàng)',
                        ], ['id' => 'qr-cfg-cols', 'class' => 'form-select']) ?>
                    </div>

                    <div class="col-md-3 d-none" id="wrap-qr-cfg-gap">
                        <label for="qr-cfg-gap" class="form-label fw-semibold">Khoảng cách 2 tem (mm)</label>
                        <?= Html::input('number', 'gap', '2', [
                            'id' => 'qr-cfg-gap',
                            'class' => 'form-control',
                            'min' => 0,
                            'max' => 20,
                            'step' => 0.5,
                        ]) ?>
                    </div>

                    <div class="col-md-3">
                        <label for="qr-cfg-copies" class="form-label fw-semibold">Số tem / tài sản</label>
                        <?= Html::input('number', 'copies', '1', [
                            'id' => 'qr-cfg-copies',
                            'class' => 'form-control',
                            'min' => 1,
                            'max' => 50,
                            'step' => 1,
                        ]) ?>
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <?= Html::checkbox('border', false, [
                                'id' => 'qr-cfg-border',
                                'class' => 'form-check-input',
                                'value' => 1,
                            ]) ?>
                            <label class="form-check-label" for="qr-cfg-border">
                                Hiển thị khung viền tem khi in
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Block 3: Xem trước mẫu tem -->
        <div class="card custom-card mb-0">
            <div class="card-header custom-card-header rounded-bottom-0">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <h6 class="card-title mb-0" style="color: red;">
                        <i class="fa fa-eye me-1"></i>Xem trước mẫu tem (tỷ lệ thực tế mm)
                    </h6>
                    <span class="badge bg-info text-dark" id="qr-preview-summary">80 × 40 mm • 1 cột • Tổng <?= $totalAssets ?> tem</span>
                </div>
            </div>
            <div class="card-body">
                <div class="qr-preview-stage">
                    <div class="qr-preview-row" id="qr-preview-row">
                        <div class="qr-preview-label size-80x40 no-border" id="qr-preview-label-1">
                            <div class="qr-box">
                                <?php if ($firstQr): ?>
                                    <img src="<?= Html::encode($firstQr) ?>" alt="QR">
                                <?php else: ?>
                                    <span class="small text-muted">QR</span>
                                <?php endif; ?>
                            </div>
                            <div class="info-box">
                                <div class="lbl-ma"><?= Html::encode($firstMa) ?></div>
                                <div class="lbl-ten"><?= Html::encode($firstTen) ?></div>
                                <div class="lbl-pb"><?= Html::encode($firstPhongBan !== '' ? 'PB: ' . $firstPhongBan : 'PB: -') ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!Yii::$app->request->isAjax): ?>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-print me-1"></i>Xem &amp; In tem QR
                </button>
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
(function() {
    var STORAGE_KEY = 'taisan_qr_print_cfg_v1';
    var ASSET_COUNT = <?= (int)$totalAssets ?>;

    var $form = $('#form-print-qr-config');
    var $size = $('#qr-cfg-size');
    var $cols = $('#qr-cfg-cols');
    var $gap = $('#qr-cfg-gap');
    var $copies = $('#qr-cfg-copies');
    var $border = $('#qr-cfg-border');
    var $wrapCols = $('#wrap-qr-cfg-cols');
    var $wrapGap = $('#wrap-qr-cfg-gap');
    var $row = $('#qr-preview-row');
    var $label1 = $('#qr-preview-label-1');
    var $summary = $('#qr-preview-summary');

    // Khôi phục cấu hình gần nhất từ localStorage
    try {
        var saved = localStorage.getItem(STORAGE_KEY);
        if (saved) {
            var cfg = JSON.parse(saved);
            if (cfg.size && ['80x40', '80x50', '40x30'].indexOf(cfg.size) !== -1) {
                $size.val(cfg.size);
            }
            if (cfg.cols && ['1', '2'].indexOf(String(cfg.cols)) !== -1) {
                $cols.val(String(cfg.cols));
            }
            if (cfg.gap !== undefined && cfg.gap !== null && cfg.gap !== '') {
                $gap.val(cfg.gap);
            }
            if (cfg.border !== undefined) {
                $border.prop('checked', !!cfg.border);
            }
        }
    } catch (e) {}

    function saveConfig() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify({
                size: $size.val(),
                cols: $cols.val(),
                gap: $gap.val(),
                border: $border.is(':checked')
            }));
        } catch (e) {}
    }

    function updatePreview() {
        var size = $size.val();
        var is40x30 = (size === '40x30');
        $wrapCols.toggleClass('d-none', !is40x30);

        var cols = is40x30 ? parseInt($cols.val(), 10) : 1;
        if (cols !== 2) {
            cols = 1;
        }
        $wrapGap.toggleClass('d-none', !(is40x30 && cols === 2));

        var gapVal = parseFloat($gap.val());
        if (isNaN(gapVal) || gapVal < 0) gapVal = 0;
        if (gapVal > 20) gapVal = 20;

        var copiesVal = parseInt($copies.val(), 10);
        if (isNaN(copiesVal) || copiesVal < 1) copiesVal = 1;
        if (copiesVal > 50) copiesVal = 50;

        var hasBorder = $border.is(':checked');

        // Cập nhật mẫu tem 1
        $label1
            .removeClass('size-80x40 size-80x50 size-40x30 has-border no-border')
            .addClass('size-' + size + ' ' + (hasBorder ? 'has-border' : 'no-border'));

        // Quản lý tem thứ 2 trong preview nếu chọn 40x30 2 cột
        $('#qr-preview-label-2').remove();
        $row.css('gap', cols === 2 ? (gapVal + 'mm') : '0');
        if (is40x30 && cols === 2) {
            var $label2 = $label1.clone().attr('id', 'qr-preview-label-2');
            $row.append($label2);
        }

        var sizeText = size === '80x40' ? '80 × 40 mm' : (size === '80x50' ? '80 × 50 mm' : '40 × 30 mm');
        var totalLabels = ASSET_COUNT * copiesVal;
        $summary.text(sizeText + ' • ' + cols + ' cột • Tổng ' + totalLabels + ' tem');

        saveConfig();
    }

    $size.off('change.qrCfg').on('change.qrCfg', updatePreview);
    $cols.off('change.qrCfg').on('change.qrCfg', updatePreview);
    $gap.off('input.qrCfg change.qrCfg').on('input.qrCfg change.qrCfg', updatePreview);
    $copies.off('input.qrCfg change.qrCfg').on('input.qrCfg change.qrCfg', updatePreview);
    $border.off('change.qrCfg').on('change.qrCfg', updatePreview);

    updatePreview();

    $(document).off('click.openPrintQr', '#btn-open-print-qr')
        .on('click.openPrintQr', '#btn-open-print-qr', function() {
            var c = parseInt($copies.val(), 10);
            if (isNaN(c) || c < 1) {
                $copies.val(1);
            } else if (c > 50) {
                $copies.val(50);
            }
            $form[0].submit();
        });
})();
</script>
