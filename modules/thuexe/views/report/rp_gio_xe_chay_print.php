<?php

use yii\helpers\Html;
use app\custom\CustomFunc;
use app\modules\user\models\User;

/* @var $rows array */
/* @var $start string */
/* @var $end string */
/* @var $mode string */
/* @var $useCamera bool */
/* @var $useGps bool */
/* @var $gpsWarning string|null */

$isPrint = ($mode === 'print');
$useCamera = !empty($useCamera);
$useGps = !empty($useGps);
$colCount = 6 + ($useCamera ? 2 : 0) + ($useGps ? 2 : 0);

$tongLuot = 0;
$tongGio = 0.0;
$tongCamLuot = 0;
$tongCamHoanThanh = 0;
$tongCamPhut = 0;
$tongGpsAccSec = 0;
$tongGpsMovingSec = 0;
$tongGpsKm = 0.0;
?>

<?php if ($isPrint): ?>
    <link href="/css/print-display.css" rel="stylesheet">
    <div class="row text-center" style="width: 100%">
        <div class="col-md-12" style="width: 100%">
            <table id="table-top" style="width: 100%">
                <tr>
                    <td style="font-weight: bold; text-align: center; font-size: 13pt; width: 40%">TRUNG TÂM GDNN & SHLX NGUYỄN TRÌNH</td>
                    <td></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; text-align: center; font-size: 13pt; width: 40%">***</td>
                    <td></td>
                </tr>
            </table>

            <table id="table-tieu-de-1" style="width: 100%">
                <tr>
                    <td colspan="2">
                        <span class="phieu-h1">THỐNG KÊ GIỜ XE CHẠY</span>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: left; width: 60%; padding-top: 10px;">
                        <span>- Thời gian từ <strong><?= CustomFunc::convertYMDHISToDMYHI($start) ?></strong> đến <strong><?= CustomFunc::convertYMDHISToDMYHI($end) ?></strong></span>
                        <br />
                        <span>- Nhân viên xuất báo cáo: <?= Html::encode(User::getCurrentUser() ? User::getCurrentUser()->getHoTen() : '') ?></span>
                    </td>
                    <td style="text-align: right; width: 40%; padding-top: 10px;">
                        <span>Số xe phát sinh: <strong><?= count($rows) ?></strong></span>
                        <?php if ($useCamera || $useGps): ?>
                            <?php
                            $parts = [];
                            if ($useCamera) $parts[] = 'Cổng sân cảm biến';
                            if ($useGps) $parts[] = 'Định vị GPS';
                            ?>
                            <br /><span>Đối chiếu: <strong><?= implode(' & ', $parts) ?></strong></span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        <?php else: ?>
            <?php if (!empty($gpsWarning)): ?>
                <div class="alert alert-warning py-2 px-3 mb-2 small">
                    <i class="fa fa-exclamation-triangle me-1"></i> <?= Html::encode($gpsWarning) ?>
                </div>
            <?php endif; ?>
            <div class="d-flex justify-content-between align-items-center mb-2 small text-muted px-1">
                <span>
                    <i class="fa fa-clock me-1"></i>
                    Khoảng thời gian: <strong><?= CustomFunc::convertYMDHISToDMYHI($start) ?></strong> - <strong><?= CustomFunc::convertYMDHISToDMYHI($end) ?></strong>
                </span>
                <span>Tổng số xe: <strong class="text-primary"><?= count($rows) ?> xe</strong></span>
            </div>
        <?php endif; ?>

        <table class="<?= $isPrint ? 'table-content' : 'table table-sm table-bordered table-hover mb-0 align-middle' ?>" style="width: 100%; margin-top: 5px;">
            <thead class="<?= $isPrint ? '' : 'table-light' ?>">
                <tr class="text-center">
                    <th width="45">STT</th>
                    <th width="85">Mã số xe</th>
                    <th width="110">Hạng xe</th>
                    <th width="140">Biển số xe</th>
                    <th width="80">Số lượt</th>
                    <th width="105">Tổng giờ chạy</th>
                    <?php if ($useGps): ?>
                        <th width="110">Định vị GPS</th>
                    <?php endif; ?>
                    <?php if ($useCamera): ?>
                        <th width="120">Cổng sân cảm biến</th>
                    <?php endif; ?>
                    <?php if ($useCamera): ?>
                        <th width="120">Cổng SCB chi tiết</th>
                    <?php endif; ?>
                    <?php if ($useGps): ?>
                        <th width="150">GPS chi tiết</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="<?= $colCount ?>" style="text-align:center" class="text-muted py-3">Không có dữ liệu xe chạy trong khoảng thời gian này.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $indexCt => $item): ?>
                        <?php
                        $luot = (int)$item['so_luot'];
                        $gio = (float)$item['tong_gio'];
                        $camLuot = (int)$item['cam_luot_tong'];
                        $camHoanThanh = (int)$item['cam_luot_hoan_thanh'];
                        $camPhut = (int)$item['cam_tong_phut'];

                        $gpsOk = $item['gps_ok'];
                        $gpsAccSec = (int)($item['gps_acc_seconds'] ?? 0);
                        $gpsMovingSec = (int)($item['gps_moving_seconds'] ?? 0);
                        $gpsKm = (float)($item['gps_distance_km'] ?? 0);

                        $tongLuot += $luot;
                        $tongGio += $gio;
                        $tongCamLuot += $camLuot;
                        $tongCamHoanThanh += $camHoanThanh;
                        $tongCamPhut += $camPhut;
                        if ($gpsOk === true) {
                            $tongGpsAccSec += $gpsAccSec;
                            $tongGpsMovingSec += $gpsMovingSec;
                            $tongGpsKm += $gpsKm;
                        }

                        $xe = $item['xe'];
                        ?>
                        <tr>
                            <td style="text-align:center"><?= $indexCt + 1 ?></td>
                            <td style="text-align:center"><?= $xe ? Html::encode($xe->ma_so) : '-' ?></td>
                            <td style="text-align:center"><?= ($xe && $xe->loaiXe) ? Html::encode($xe->loaiXe->ten_loai_xe) : '-' ?></td>
                            <td style="text-align:center" class="fw-bold"><?= $xe ? Html::encode($xe->bien_so_xe) : '-' ?></td>
                            <td style="text-align:center"><?= number_format($luot) ?></td>
                            <td style="text-align:right" class="fw-bold text-primary"><?= number_format($gio, 1) ?> giờ</td>
                            <?php if ($useGps): ?>
                                <td style="text-align:right">
                                    <?php if (!$xe || trim((string)$xe->imei_gps) === ''): ?>
                                        <span class="text-muted small">Chưa có IMEI</span>
                                    <?php elseif ($gpsOk === false): ?>
                                        <span class="text-danger small" title="<?= Html::encode($item['gps_error']) ?>">Lỗi kết nối</span>
                                    <?php elseif ($gpsOk === true): ?>
                                        <span class="fw-bold text-info"><?= number_format($gpsAccSec / 3600, 1) ?> giờ</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                            <?php if ($useCamera): ?>
                                <td style="text-align:right">
                                    <?php if ($camLuot > 0): ?>
                                        <span class="fw-bold text-success"><?= number_format($camPhut / 60, 1) ?> giờ</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                            <?php if ($useCamera): ?>
                                <td style="text-align:center">
                                    <?php if ($camLuot > 0): ?>
                                        <span><?= $camHoanThanh ?>/<?= $camLuot ?> lượt</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                            <?php if ($useGps): ?>
                                <td style="text-align:right">
                                    <?php if ($gpsOk === true): ?>
                                        <span>Chạy <?= number_format($gpsMovingSec / 3600, 1) ?>g · <?= number_format($gpsKm, 1) ?> km</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                <tr style="font-weight: bold;" class="<?= $isPrint ? '' : 'table-secondary' ?>">
                    <td colspan="4" align="right" style="text-align: right;">TỔNG CỘNG</td>
                    <td align="center" style="text-align: center;"><?= number_format($tongLuot) ?></td>
                    <td align="right" style="text-align: right;"><?= number_format($tongGio, 1) ?> giờ</td>
                    <?php if ($useGps): ?>
                        <td align="right" style="text-align: right;">
                            <?= number_format($tongGpsAccSec / 3600, 1) ?> giờ
                        </td>
                    <?php endif; ?>
                    <?php if ($useCamera): ?>
                        <td align="right" style="text-align: right;">
                            <?= number_format($tongCamPhut / 60, 1) ?> giờ
                        </td>
                    <?php endif; ?>
                    <?php if ($useCamera): ?>
                        <td align="center" style="text-align: center;">
                            <?= $tongCamHoanThanh ?>/<?= $tongCamLuot ?> lượt
                        </td>
                    <?php endif; ?>
                    <?php if ($useGps): ?>
                        <td align="right" style="text-align: right;">
                            Chạy <?= number_format($tongGpsMovingSec / 3600, 1) ?>g · <?= number_format($tongGpsKm, 1) ?> km
                        </td>
                    <?php endif; ?>
                </tr>
            </tbody>
        </table>

        <?php if ($isPrint): ?>
            <table id="table-ky-ten" style="width: 100%; margin-top: 10px;">
                <tr>
                    <td></td>
                    <td></td>
                    <td>NGƯỜI LẬP BÁO CÁO</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td><span class="text-13">(Ký, Họ tên)</span></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="padding-top: 40px; font-size: 13pt;"><?= Html::encode(User::getCurrentUser() ? User::getCurrentUser()->getHoTen() : '') ?></td>
                </tr>
            </table>
        </div>
    </div>
<?php endif; ?>