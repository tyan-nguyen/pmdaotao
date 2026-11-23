<?php

use app\modules\xang\models\DoXang;
use app\modules\xang\models\CayXang;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\xang\models\search\DoXangSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$models = $dataProvider->getModels();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Báo cáo Nhật ký Đổ xăng xe</title>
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
            margin-bottom: 30px;
        }

        .content-table th,
        .content-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 11pt;
        }

        .content-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .signature-table {
            width: 100%;
            margin-top: 20px;
            page-break-inside: avoid;
        }

        .signature-table td {
            text-align: center;
            vertical-align: top;
            width: 33%;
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
                <span>MST: 2100236683-001</span><br>
                <span>Ấp Giồng Trôm, Xã Châu Thành, Tỉnh Vĩnh Long</span>
            </td>
            <td style="width: 30%; text-align: center;">
                <!--  <strong>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</strong><br>
                <span>Độc lập - Tự do - Hạnh phúc</span> -->
            </td>
        </tr>
    </table>

    <div class="title">BẢNG KÊ XUẤT KHO XĂNG/DẦU</div>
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
                <th style="width: 100px;">Mã phiếu</th>
                <th style="width: 100px;">Hàng hóa</th>
                <th style="width: 100px;">Biển số</th>
                <th style="width: 90px;">Số lượng (Lít)</th>
                <th style="width: 150px;">Tên giáo viên</th>
                <!-- <th style="width: 200px;">Người trực</th> -->
                <th style="width: 80px;">Trạng thái</th>
                <!-- <th>Ghi chú</th> -->
            </tr>
        </thead>
        <tbody>
            <?php if (empty($models)): ?>
                <tr>
                    <td colspan="10" class="text-center fst-italic">Không có dữ liệu đổ xăng phù hợp.</td>
                </tr>
            <?php else: ?>
                <?php
                $stt = 1;
                $tongSoLit = 0;
                foreach ($models as $item):
                    $tongSoLit += (float)$item->so_lit;
                ?>
                    <tr>
                        <td class="text-center"><?= $stt++ ?></td>
                        <td class="text-center"><?= $item->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($item->thoi_gian_thuc_hien)) : '' ?></td>
                        <td class="text-center"><strong><?= $item->ma_phieu ?: ($item->so_phieu ?: '') ?></strong></td>
                        <td class="text-center"><?= $item->cayXang ? htmlspecialchars(CayXang::getLoaiNhienLieuLabel($item->cayXang->loai_nhien_lieu)) : '' ?></td>
                        <td class="text-center"><strong><?= $item->xe ? htmlspecialchars($item->xe->bien_so_xe) : '' ?></strong></td>
                        <td class="text-right"><strong><?= $item->so_lit !== null ? number_format((float)$item->so_lit, 2) : '' ?></strong></td>
                        <td><?= $item->nhanVien ? htmlspecialchars($item->nhanVien->ho_ten) : '' ?></td>
                        <!--  <td class="text-center"><?= $item->nguoiTruc ? htmlspecialchars($item->nguoiTruc->ho_ten) : '' ?></td> -->
                        <td class="text-center"><?= DoXang::getTrangThaiLabel($item->trang_thai_xac_nhan) ?></td>
                        <!-- <td><?= htmlspecialchars($item->noi_dung_xac_nhan ?: $item->ghi_chu) ?></td> -->
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <?php if (!empty($models)): ?>
            <tfoot>
                <tr style="font-weight: bold; background-color: #f2f2f2;">
                    <td colspan="5" class="text-center">TỔNG CỘNG</td>
                    <td class="text-right" style="color: #000;"><strong><?= number_format($tongSoLit, 2) ?></strong></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>

    <table class="signature-table">
        <tr>
            <td>
                <br>
                <strong>NGƯỜI LẬP BẢNG</strong><br>
                <em>(Ký, ghi rõ họ tên)</em>
                <br><br><br><br>
                <span><?= Yii::$app->user && !Yii::$app->user->isGuest ? htmlspecialchars(Yii::$app->user->identity->fullname ?? Yii::$app->user->identity->username) : '' ?></span>
            </td>
            <td>
                <br>
                <strong>PHÒNG THIẾT BỊ</strong><br>
                <em>(Ký, ghi rõ họ tên)</em>
                <br><br><br><br>
                <span></span>
            </td>
            <td>
                <em><?= 'Ngày ' . date('d') . ' tháng ' . date('m') . ' năm ' . date('Y') ?></em><br>
                <strong>GIÁM ĐỐC TRUNG TÂM</strong><br>
                <em>(Ký, đóng dấu)</em>
                <br><br><br><br>
            </td>
        </tr>
    </table>

</body>

</html>