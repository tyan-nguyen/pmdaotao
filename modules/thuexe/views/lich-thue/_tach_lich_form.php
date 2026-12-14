<?php

use app\custom\CustomFunc;
use app\modules\thuexe\models\LichThue;
use kartik\date\DatePickerAsset;
use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

DatePickerAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\thuexe\models\LichThue */
/* @var $existingChildren app\modules\thuexe\models\LichThue[] */
/* @var $remainingHours float */
/* @var $items array */

$dsXe = LichThue::getDsXeCamUng();
$hoursList = LichThue::getListHoursOfDay();
$minutesList = LichThue::getList15MinutesOfHour();
?>

<div class="lich-thue-tach-lich-form">
    <?php $form = ActiveForm::begin(['id' => 'form-tach-lich-thue']); ?>

    <!-- Thông tin lịch gốc -->
    <div class="card border mb-3">
        <div class="card-header bg-light py-2">
            <h6 class="card-title mb-0 text-primary fw-bold">
                <i class="fa fa-calendar me-1"></i>Thông tin lịch thuê gốc #<?= (int)$model->id ?>
            </h6>
        </div>
        <div class="card-body py-2 px-3 small">
            <div class="row g-2">
                <div class="col-md-4">
                    <strong>Xe gốc:</strong>
                    <?= $model->xe ? Html::encode($model->xe->tenXeShort2) : '-' ?>
                </div>
                <div class="col-md-4">
                    <strong>Khách hàng:</strong>
                    <?= $model->khachHang ? Html::encode($model->khachHang->ho_ten) : '-' ?>
                </div>
                <div class="col-md-4">
                    <strong>Giáo viên:</strong>
                    <?= $model->giaoVien ? Html::encode($model->giaoVien->ho_ten) : '-' ?>
                </div>
                <div class="col-md-4">
                    <strong>Thời gian cũ:</strong>
                    <?= CustomFunc::convertYMDHISToDMYHI($model->thoi_gian_bat_dau) ?> → <?= CustomFunc::convertYMDHISToDMYHI($model->thoi_gian_ket_thuc) ?>
                </div>
                <div class="col-md-4">
                    <strong>Tổng giờ gốc:</strong> <span class="badge bg-secondary"><?= round((float)$model->so_gio, 2) ?>h</span>
                    &nbsp;|&nbsp;
                    <strong>Đã tách:</strong> <span class="badge bg-info text-dark"><?= round($model->getTongGioDaTach(), 2) ?>h</span>
                    &nbsp;|&nbsp;
                    <strong>Còn lại:</strong> <span class="badge bg-success"><?= round((float)$remainingHours, 2) ?>h</span>
                </div>
                <div class="col-md-4">
                    <strong>Đã thanh toán (phiếu cũ):</strong>
                    <span class="text-primary fw-bold"><?= number_format((float)$model->tienDaThanhToan, 0, ',', '.') ?> đ</span>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($existingChildren)): ?>
        <div class="card border mb-3">
            <div class="card-header bg-light py-2">
                <h6 class="card-title mb-0 text-dark fw-bold">
                    <i class="fa fa-list me-1"></i>Các lịch tách đã tạo trước đó (<?= count($existingChildren) ?> lịch)
                </h6>
            </div>
            <div class="card-body p-2">
                <table class="table table-sm table-bordered mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>#ID</th>
                            <th>Xe thuê</th>
                            <th>Bắt đầu</th>
                            <th>Kết thúc</th>
                            <th class="text-center">Số giờ</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($existingChildren as $ec): ?>
                            <tr>
                                <td>#<?= (int)$ec->id ?></td>
                                <td><?= $ec->xe ? Html::encode($ec->xe->tenXeShort2) : '-' ?></td>
                                <td><?= CustomFunc::convertYMDHISToDMYHI($ec->thoi_gian_bat_dau) ?></td>
                                <td><?= CustomFunc::convertYMDHISToDMYHI($ec->thoi_gian_ket_thuc) ?></td>
                                <td class="text-center fw-bold"><?= round((float)$ec->so_gio, 2) ?>h</td>
                                <td><?= Html::encode($ec->ghi_chu) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Danh sách lịch tách mới -->
    <div class="card border mb-2">
        <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
            <h6 class="card-title mb-0 text-danger fw-bold">
                <i class="fa fa-code-branch me-1"></i>Danh sách các lịch tách mới (tối đa <?= round((float)$remainingHours, 2) ?> giờ)
            </h6>
            <button type="button" class="btn btn-sm btn-success" id="btn-add-tach-lich-row">
                <i class="fa fa-plus me-1"></i>Thêm lịch tách
            </button>
        </div>
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-2" id="tbl-tach-lich-items">
                    <thead class="table-light small">
                        <tr>
                            <th style="min-width: 190px;">Xe thuê</th>
                            <th style="min-width: 115px;">Ngày BĐ</th>
                            <th style="width: 72px;">Giờ BĐ</th>
                            <th style="width: 72px;">Phút BĐ</th>
                            <th style="min-width: 115px;">Ngày KT</th>
                            <th style="width: 72px;">Giờ KT</th>
                            <th style="width: 72px;">Phút KT</th>
                            <th style="width: 70px;" class="text-center">Số giờ</th>
                            <th style="min-width: 130px;">Ghi chú</th>
                            <th style="width: 44px;" class="text-center">Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $idx => $row): ?>
                            <tr class="tach-lich-row" data-index="<?= (int)$idx ?>">
                                <td>
                                    <?= Html::dropDownList("TachLichItems[{$idx}][id_xe]", $row['id_xe'] ?? $model->id_xe, $dsXe, [
                                        'class' => 'form-select form-select-sm tl-xe',
                                        'prompt' => '-Chọn xe-',
                                        'required' => true,
                                    ]) ?>
                                </td>
                                <td>
                                    <?= Html::textInput("TachLichItems[{$idx}][ngay_bat_dau]", $row['ngay_bat_dau'] ?? '', [
                                        'class' => 'form-control form-control-sm tl-date-input tl-ngay-bd',
                                        'placeholder' => 'dd/mm/yyyy',
                                        'autocomplete' => 'off',
                                        'required' => true,
                                    ]) ?>
                                </td>
                                <td>
                                    <?= Html::dropDownList("TachLichItems[{$idx}][gio_bat_dau]", $row['gio_bat_dau'] ?? '07', $hoursList, [
                                        'class' => 'form-select form-select-sm tl-gio-bd',
                                    ]) ?>
                                </td>
                                <td>
                                    <?= Html::dropDownList("TachLichItems[{$idx}][phut_bat_dau]", $row['phut_bat_dau'] ?? '00', $minutesList, [
                                        'class' => 'form-select form-select-sm tl-phut-bd',
                                    ]) ?>
                                </td>
                                <td>
                                    <?= Html::textInput("TachLichItems[{$idx}][ngay_ket_thuc]", $row['ngay_ket_thuc'] ?? '', [
                                        'class' => 'form-control form-control-sm tl-date-input tl-ngay-kt',
                                        'placeholder' => 'dd/mm/yyyy',
                                        'autocomplete' => 'off',
                                        'required' => true,
                                    ]) ?>
                                </td>
                                <td>
                                    <?= Html::dropDownList("TachLichItems[{$idx}][gio_ket_thuc]", $row['gio_ket_thuc'] ?? '08', $hoursList, [
                                        'class' => 'form-select form-select-sm tl-gio-kt',
                                    ]) ?>
                                </td>
                                <td>
                                    <?= Html::dropDownList("TachLichItems[{$idx}][phut_ket_thuc]", $row['phut_ket_thuc'] ?? '00', $minutesList, [
                                        'class' => 'form-select form-select-sm tl-phut-kt',
                                    ]) ?>
                                </td>
                                <td class="text-center fw-bold tl-row-hours">0h</td>
                                <td>
                                    <?= Html::textInput("TachLichItems[{$idx}][ghi_chu]", $row['ghi_chu'] ?? '', [
                                        'class' => 'form-control form-control-sm tl-ghi-chu',
                                        'placeholder' => 'Ghi chú...',
                                    ]) ?>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-remove-tach-row" title="Xóa dòng">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center bg-light border rounded px-3 py-2 small">
                <div>
                    <i class="fa fa-info-circle text-primary me-1"></i>
                    Lịch tách mới kế thừa thông tin khách hàng, giáo viên, đơn giá từ lịch gốc #<?= (int)$model->id ?> và <strong>không cần tạo phiếu thu mới</strong>.
                </div>
                <div id="tl-total-hours-summary" class="fw-bold">
                    Tổng giờ đang tách: <span id="tl-sum-hours" class="text-primary">0</span>h / <span class="text-success"><?= round((float)$remainingHours, 2) ?>h</span>
                </div>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<script>
(function() {
    var MAX_REMAINING_HOURS = <?= (float)$remainingHours ?>;
    var nextRowIdx = <?= count($items) ?>;
    var $tbody = $('#tbl-tach-lich-items tbody');
    var $templateRowHtml = $tbody.find('tr.tach-lich-row:first').prop('outerHTML');

    function initDatePickers($scope) {
        var $inputs = $scope.find('.tl-date-input');
        if ($.fn.kvDatepicker) {
            $inputs.kvDatepicker({
                autoclose: true,
                format: 'dd/mm/yyyy',
                todayHighlight: true,
                language: 'vi'
            });
        } else if ($.fn.datepicker) {
            $inputs.datepicker({
                autoclose: true,
                format: 'dd/mm/yyyy',
                todayHighlight: true
            });
        }
    }

    function parseDmyTime(dateStr, hh, mm) {
        var parts = $.trim(dateStr).split('/');
        if (parts.length !== 3) return null;
        var d = parseInt(parts[0], 10);
        var m = parseInt(parts[1], 10) - 1;
        var y = parseInt(parts[2], 10);
        var hour = parseInt(hh, 10);
        var min = parseInt(mm, 10);
        if (isNaN(d) || isNaN(m) || isNaN(y) || isNaN(hour) || isNaN(min)) return null;
        return new Date(y, m, d, hour, min, 0);
    }

    function recalcTachHours() {
        var total = 0;
        $tbody.find('tr.tach-lich-row').each(function() {
            var $tr = $(this);
            var dtStart = parseDmyTime($tr.find('.tl-ngay-bd').val(), $tr.find('.tl-gio-bd').val(), $tr.find('.tl-phut-bd').val());
            var dtEnd = parseDmyTime($tr.find('.tl-ngay-kt').val(), $tr.find('.tl-gio-kt').val(), $tr.find('.tl-phut-kt').val());
            var $cell = $tr.find('.tl-row-hours');
            if (dtStart && dtEnd && dtEnd > dtStart) {
                var diffH = (dtEnd.getTime() - dtStart.getTime()) / 3600000;
                var rounded = Math.round(diffH * 100) / 100;
                $cell.text(rounded + 'h').removeClass('text-danger').addClass('text-dark');
                total += diffH;
            } else {
                $cell.text('0h').removeClass('text-dark').addClass('text-danger');
            }
        });

        var totalRounded = Math.round(total * 100) / 100;
        var $sumEl = $('#tl-sum-hours');
        $sumEl.text(totalRounded);
        if (totalRounded > (MAX_REMAINING_HOURS + 0.0001)) {
            $sumEl.removeClass('text-primary').addClass('text-danger');
        } else {
            $sumEl.removeClass('text-danger').addClass('text-primary');
        }
    }

    initDatePickers($tbody);
    recalcTachHours();

    $(document).off('change.tlCalc input.tlCalc', '#tbl-tach-lich-items input, #tbl-tach-lich-items select')
        .on('change.tlCalc input.tlCalc', '#tbl-tach-lich-items input, #tbl-tach-lich-items select', function() {
            var $tr = $(this).closest('tr.tach-lich-row');
            if ($(this).hasClass('tl-ngay-bd') && $.trim($tr.find('.tl-ngay-kt').val()) === '') {
                $tr.find('.tl-ngay-kt').val($(this).val());
            }
            recalcTachHours();
        });

    $('#btn-add-tach-lich-row').off('click.tlAdd').on('click.tlAdd', function() {
        var idx = nextRowIdx++;
        var $newRow = $($templateRowHtml);
        $newRow.attr('data-index', idx);
        $newRow.find('[name]').each(function() {
            var oldName = $(this).attr('name');
            $(this).attr('name', oldName.replace(/TachLichItems\[\d+\]/, 'TachLichItems[' + idx + ']'));
        });
        $newRow.find('.tl-ghi-chu').val('');
        $tbody.append($newRow);
        initDatePickers($newRow);
        recalcTachHours();
    });

    $tbody.off('click.tlDel', '.btn-remove-tach-row').on('click.tlDel', '.btn-remove-tach-row', function() {
        if ($tbody.find('tr.tach-lich-row').length <= 1) {
            alert('Cần giữ lại ít nhất 1 dòng lịch tách.');
            return;
        }
        $(this).closest('tr.tach-lich-row').remove();
        recalcTachHours();
    });
})();
</script>
