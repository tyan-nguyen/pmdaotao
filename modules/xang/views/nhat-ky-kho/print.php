<?php

use app\modules\xang\models\NhatKyKhoXang;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\xang\models\search\NhatKyKhoXangSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$models = $dataProvider->getModels();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Báo cáo Lịch sử biến động Kho xăng dầu</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 13pt;
            color: #000;
            background: #fff;
            margin: 20px;
        }

        .header-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .header-table td {
            vertical-align: top;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 16pt;
            text-transform: uppercase;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            font-style: italic;
            font-size: 11pt;
            margin-bottom: 20px;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .content-table th,
        .content-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 11pt;
        }

        .content-table th {
            background-color: #e9ecef;
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer-table {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .footer-table td {
            text-align: center;
            vertical-align: top;
            width: 33.33%;
        }

        .btn-print {
            padding: 8px 16px;
            font-size: 12pt;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="text-align: right;">
        <button class="btn-print" onclick="window.print()">🖨️ In báo cáo</button>
    </div>

    <table class="header-table">
        <tr>
            <td style="width: 70%; text-align: left;">
                <strong>TRUNG TÂM GDNN&SHLX NGUYỄN TRÌNH</strong><br>
                <span>Ấp Giồng Trôm, Xã Châu Thành, Tỉnh Vĩnh Long</span>
            </td>
            <td style="width: 30%; text-align: right;">
                <span>Ngày in: <?= date('d/m/Y H:i') ?></span>
            </td>
        </tr>
    </table>

    <div class="title">BÁO CÁO LỊCH SỬ BIẾN ĐỘNG KHO XĂNG DẦU</div>
    <div class="subtitle">
        <?php
        $infoText = '';
        if (!empty($searchModel->tu_ngay) || !empty($searchModel->den_ngay)) {
            $infoText .= ' (Từ ngày: ' . ($searchModel->tu_ngay ?: '...') . ' đến ngày: ' . ($searchModel->den_ngay ?: '...') . ')';
        }
        echo $infoText;
        ?>
    </div>

    <table class="content-table">
        <thead>
            <tr>
                <th style="width: 40px;">STT</th>
                <th style="width: 120px;">Thời gian</th>
                <th>Cây xăng</th>
                <th style="width: 100px;">Loại nhiên liệu</th>
                <th style="width: 110px;">Thao tác</th>
                <th style="width: 90px;">Tồn trước</th>
                <th style="width: 90px;">Biến động</th>
                <th style="width: 90px;">Tồn sau</th>
                <th style="width: 110px;">Số chứng từ</th>
                <th>Người thực hiện</th>
                <th>Ghi chú</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($models)): ?>
                <tr>
                    <td colspan="10" class="text-center fst-italic">Không có dữ liệu biến động kho phù hợp.</td>
                </tr>
            <?php else: ?>
                <?php 
                $stt = 1;
                foreach ($models as $item): 
                    $bienDong = (float)$item->so_lit_thay_doi;
                    $bienDongStr = ($bienDong > 0 ? '+' : '') . number_format($bienDong, 2);
                ?>
                    <tr>
                        <td class="text-center"><?= $stt++ ?></td>
                        <td class="text-center"><?= $item->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($item->thoi_gian_thuc_hien)) : '' ?></td>
                        <td><?= $item->cayXang ? htmlspecialchars($item->cayXang->ten_cay_xang) : '' ?></td>
                        <td class="text-center"><?= ($item->cayXang && $item->cayXang->loai_nhien_lieu) ? htmlspecialchars(\app\modules\xang\models\CayXang::getLoaiNhienLieuLabel($item->cayXang->loai_nhien_lieu)) : '' ?></td>
                        <td class="text-center"><strong><?= NhatKyKhoXang::getLoaiThaoTacLabel($item->loai_thao_tac) ?></strong></td>
                        <td class="text-right"><?= number_format((float)$item->so_ton_truoc, 2) ?></td>
                        <td class="text-right"><strong><?= $bienDongStr ?></strong></td>
                        <td class="text-right"><strong><?= number_format((float)$item->so_ton_sau, 2) ?></strong></td>
                        <td class="text-center"><?= htmlspecialchars($item->ma_chung_tu ?: '') ?></td>
                        <td><?= $item->nguoiThucHien ? htmlspecialchars($item->nguoiThucHien->ho_ten) : '' ?></td>
                        <td><?= htmlspecialchars($item->ghi_chu ?: '') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <strong>NGƯỜI LẬP BIỂU</strong><br>
                <em>(Ký, ghi rõ họ tên)</em>
            </td>
            <td>
                <strong>THỦ KHO XĂNG DẦU</strong><br>
                <em>(Ký, ghi rõ họ tên)</em>
            </td>
            <td>
                <strong>NGƯỜI DUYỆT</strong><br>
                <em>(Ký, ghi rõ họ tên)</em>
            </td>
        </tr>
    </table>

</body>

</html>

