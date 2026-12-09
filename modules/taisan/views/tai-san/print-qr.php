<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $labels array */
/* @var $assetCount int */
/* @var $size string */
/* @var $cols int */
/* @var $gap float */
/* @var $copies int */
/* @var $showBorder bool */

$pageSizeCss = '80mm 40mm';
if ($size === '80x50') {
    $pageSizeCss = '80mm 50mm';
} elseif ($size === '40x30') {
    $pageSizeCss = ($cols === 2) ? ((80 + $gap) . 'mm 30mm') : '40mm 30mm';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>In tem nhãn QR tài sản</title>
    <style id="dynamic-page-style">
        @page {
            size: <?= $pageSizeCss ?>;
            margin: 0;
        }
    </style>
    <style>
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #e2e8f0;
            color: #111827;
        }

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #1e293b;
            color: #f8fafc;
            padding: 10px 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .toolbar-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }

        .toolbar label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .toolbar select,
        .toolbar input[type="number"] {
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #475569;
            background: #0f172a;
            color: #ffffff;
            font-size: 13px;
        }

        .toolbar .btn {
            border: none;
            border-radius: 4px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-print {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-print:hover {
            background: #1d4ed8;
        }
        .btn-close {
            background: #475569;
            color: #ffffff;
        }
        .btn-close:hover {
            background: #334155;
        }

        .print-sheet {
            padding: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .label-row {
            display: flex;
            align-items: stretch;
            justify-content: flex-start;
            background: transparent;
        }

        .qr-label {
            background: #ffffff;
            display: flex;
            align-items: center;
            overflow: hidden;
            flex: 0 0 auto;
        }

        .qr-label.has-border {
            border: 0.25mm solid #334155;
        }

        .qr-label.no-border {
            border: none;
        }

        @media screen {
            .qr-label.no-border {
                outline: 1px dashed #cbd5e1;
            }
            .label-row {
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
            }
        }

        .qr-col {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-col img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            image-rendering: pixelated;
        }

        .info-col {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .lbl-ma {
            font-weight: 700;
            color: #000000;
            line-height: 1.15;
            word-break: break-all;
        }

        .lbl-ten {
            font-weight: 700;
            color: #111827;
            line-height: 1.22;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .lbl-pb {
            color: #1f2937;
            line-height: 1.2;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* 80x40 mm */
        .mode-80x40 .qr-label {
            width: 80mm;
            height: 40mm;
            padding: 3mm;
            gap: 3mm;
        }
        .mode-80x40 .qr-col {
            width: 30mm;
            height: 30mm;
        }
        .mode-80x40 .lbl-ma {
            font-size: 11pt;
            margin-bottom: 1.2mm;
        }
        .mode-80x40 .lbl-ten {
            font-size: 9.5pt;
            -webkit-line-clamp: 3;
            margin-bottom: 1mm;
        }
        .mode-80x40 .lbl-pb {
            font-size: 8.5pt;
            -webkit-line-clamp: 2;
        }

        /* 80x50 mm */
        .mode-80x50 .qr-label {
            width: 80mm;
            height: 50mm;
            padding: 3.5mm;
            gap: 3.5mm;
        }
        .mode-80x50 .qr-col {
            width: 34mm;
            height: 34mm;
        }
        .mode-80x50 .lbl-ma {
            font-size: 12pt;
            margin-bottom: 1.5mm;
        }
        .mode-80x50 .lbl-ten {
            font-size: 10.5pt;
            -webkit-line-clamp: 3;
            margin-bottom: 1.5mm;
        }
        .mode-80x50 .lbl-pb {
            font-size: 9.5pt;
            -webkit-line-clamp: 2;
        }

        /* 40x30 mm (1 hoặc 2 cột) */
        .mode-40x30 .qr-label {
            width: 40mm;
            height: 30mm;
            padding: 1.5mm;
            gap: 1.5mm;
        }
        .mode-40x30 .qr-col {
            width: 14.5mm;
            height: 14.5mm;
        }
        .mode-40x30 .lbl-ma {
            font-size: 8pt;
            margin-bottom: 0.7mm;
        }
        .mode-40x30 .lbl-ten {
            font-size: 6.8pt;
            -webkit-line-clamp: 3;
            margin-bottom: 0.6mm;
        }
        .mode-40x30 .lbl-pb {
            font-size: 6pt;
            -webkit-line-clamp: 2;
        }

        .empty-state {
            background: #ffffff;
            padding: 24px 32px;
            border-radius: 6px;
            text-align: center;
            color: #475569;
        }

        @media print {
            html, body {
                background: #ffffff !important;
            }
            .no-print {
                display: none !important;
            }
            .print-sheet {
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
                gap: 0 !important;
            }
            .label-row {
                margin: 0 !important;
                box-shadow: none !important;
                page-break-after: always;
                break-after: page;
            }
            .label-row:last-child {
                page-break-after: auto;
                break-after: auto;
            }
        }
    </style>
</head>
<body>

<div class="toolbar no-print">
    <div class="toolbar-group">
        <strong>In tem nhãn QR:</strong>
        <span><?= count($labels) ?> tem (<?= (int)$assetCount ?> tài sản × <?= (int)$copies ?> bản)</span>
    </div>

    <div class="toolbar-group">
        <label>
            Khổ tem:
            <select id="ctrl-preset">
                <option value="80x40_1" <?= ($size === '80x40') ? 'selected' : '' ?>>80 × 40 mm (1 cột)</option>
                <option value="80x50_1" <?= ($size === '80x50') ? 'selected' : '' ?>>80 × 50 mm (1 cột)</option>
                <option value="40x30_1" <?= ($size === '40x30' && $cols === 1) ? 'selected' : '' ?>>40 × 30 mm (1 cột)</option>
                <option value="40x30_2" <?= ($size === '40x30' && $cols === 2) ? 'selected' : '' ?>>40 × 30 mm (2 cột)</option>
            </select>
        </label>

        <label id="ctrl-gap-wrap" style="<?= ($size === '40x30' && $cols === 2) ? '' : 'display:none;' ?>">
            Khe (mm):
            <input type="number" id="ctrl-gap" value="<?= Html::encode($gap) ?>" min="0" max="20" step="0.5" style="width: 68px;">
        </label>

        <label>
            <input type="checkbox" id="ctrl-border" <?= $showBorder ? 'checked' : '' ?>>
            Viền tem
        </label>

        <button type="button" class="btn btn-print" onclick="window.print()">In ngay</button>
        <button type="button" class="btn btn-close" onclick="window.close()">Đóng</button>
    </div>
</div>

<div class="print-sheet mode-<?= Html::encode($size) ?>" id="print-sheet">
    <?php if (empty($labels)): ?>
        <div class="empty-state">Không có tài sản hợp lệ để in tem QR.</div>
    <?php else: ?>
        <?php
        $chunks = ($size === '40x30' && $cols === 2) ? array_chunk($labels, 2) : array_chunk($labels, 1);
        $rowWidthCss = ($size === '40x30' && $cols === 2) ? ((80 + $gap) . 'mm') : (($size === '40x30') ? '40mm' : '80mm');
        $rowHeightCss = ($size === '80x50') ? '50mm' : (($size === '80x40') ? '40mm' : '30mm');
        ?>
        <?php foreach ($chunks as $chunk): ?>
            <div class="label-row" style="width: <?= $rowWidthCss ?>; height: <?= $rowHeightCss ?>; gap: <?= ($cols === 2) ? ($gap . 'mm') : '0' ?>;">
                <?php foreach ($chunk as $item): ?>
                    <div class="qr-label <?= $showBorder ? 'has-border' : 'no-border' ?>">
                        <div class="qr-col">
                            <?php if (!empty($item['qrUrl'])): ?>
                                <img src="<?= Html::encode($item['qrUrl']) ?>" alt="QR <?= Html::encode($item['ma']) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="info-col">
                            <div class="lbl-ma"><?= Html::encode($item['ma']) ?></div>
                            <div class="lbl-ten"><?= Html::encode($item['ten']) ?></div>
                            <div class="lbl-pb"><?= Html::encode($item['phongBan'] !== '' ? 'PB: ' . $item['phongBan'] : 'PB: -') ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
(function() {
    var sheet = document.getElementById('print-sheet');
    var pageStyle = document.getElementById('dynamic-page-style');
    var presetEl = document.getElementById('ctrl-preset');
    var gapWrap = document.getElementById('ctrl-gap-wrap');
    var gapEl = document.getElementById('ctrl-gap');
    var borderEl = document.getElementById('ctrl-border');

    if (!sheet || !presetEl) return;

    function collectLabels() {
        return Array.prototype.slice.call(sheet.querySelectorAll('.qr-label'));
    }

    function applyLayout() {
        var labels = collectLabels();
        if (labels.length === 0) return;

        var parts = presetEl.value.split('_');
        var size = parts[0];
        var cols = parseInt(parts[1], 10) || 1;
        var gapVal = parseFloat(gapEl.value);
        if (isNaN(gapVal) || gapVal < 0) gapVal = 0;
        if (gapVal > 20) gapVal = 20;

        gapWrap.style.display = (size === '40x30' && cols === 2) ? 'inline-flex' : 'none';

        sheet.className = 'print-sheet mode-' + size;

        var pageW = '80mm';
        var pageH = '40mm';
        if (size === '80x50') {
            pageW = '80mm';
            pageH = '50mm';
        } else if (size === '40x30') {
            pageW = (cols === 2) ? ((80 + gapVal) + 'mm') : '40mm';
            pageH = '30mm';
        }

        pageStyle.textContent = '@page { size: ' + pageW + ' ' + pageH + '; margin: 0; }';

        var showBorder = borderEl.checked;
        labels.forEach(function(el) {
            el.classList.remove('has-border', 'no-border');
            el.classList.add(showBorder ? 'has-border' : 'no-border');
        });

        sheet.innerHTML = '';
        for (var i = 0; i < labels.length; i += cols) {
            var row = document.createElement('div');
            row.className = 'label-row';
            row.style.width = pageW;
            row.style.height = pageH;
            row.style.gap = (cols === 2) ? (gapVal + 'mm') : '0';
            for (var j = 0; j < cols && (i + j) < labels.length; j++) {
                row.appendChild(labels[i + j]);
            }
            sheet.appendChild(row);
        }
    }

    presetEl.addEventListener('change', applyLayout);
    gapEl.addEventListener('input', applyLayout);
    gapEl.addEventListener('change', applyLayout);
    borderEl.addEventListener('change', applyLayout);
})();
</script>
</body>
</html>
