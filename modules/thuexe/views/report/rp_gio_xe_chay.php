<?php

use kartik\date\DatePicker;
use yii\helpers\Html;

$today = date('d/m/Y');
$yesterday = date('d/m/Y', strtotime('-1 day'));
$mondayTs = strtotime('monday this week');
$sundayTs = strtotime('sunday this week');
$weekStart = date('d/m/Y', $mondayTs);
$weekEnd = date('d/m/Y', $sundayTs);

$rangeOptions = [
    'today' => "Hôm nay ($today)",
    'yesterday' => "Hôm qua ($yesterday)",
    'this_week' => "Tuần này ($weekStart - $weekEnd)",
    'custom' => 'Khác (tự chọn khoảng thời gian)',
];

$sortOptions = [
    'gio_desc' => 'Giờ chạy theo lịch (Cao - Thấp)',
    'gio_asc' => 'Giờ chạy theo lịch (Thấp - Cao)',
    'hang_xe' => 'Theo hạng xe',
];
?>

<div class="rp-gio-xe-chay">
    <div class="row g-2 align-items-end mb-2">
        <div class="col-md-4">
            <label class="form-label text-primary fw-bold mb-1" for="gx_range">Khoảng thời gian</label>
            <?= Html::dropDownList('gx_range', 'today', $rangeOptions, [
                'id' => 'gx_range',
                'class' => 'form-select',
            ]) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label text-primary fw-bold mb-1" for="gx_sort">Sắp xếp theo</label>
            <?= Html::dropDownList('gx_sort', 'gio_desc', $sortOptions, [
                'id' => 'gx_sort',
                'class' => 'form-select',
            ]) ?>
        </div>
        <div class="col-md-4 d-flex flex-wrap align-items-center gap-3 pt-3">
            <!--  <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="gx_use_camera" value="1">
                <label class="form-check-label fw-semibold text-dark" for="gx_use_camera">
                    Lấy theo camera đếm xe <span class="text-muted small">(Cổng sân cảm biến)</span>
                </label>
            </div> -->
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="gx_use_gps" value="1">
                <label class="form-check-label fw-semibold text-dark" for="gx_use_gps">
                    Lấy theo định vị GPS
                </label>
            </div>
        </div>
    </div>

    <div class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label class="form-label text-primary mb-1">Từ ngày (<span class="text-danger">*</span>)</label>
            <?= DatePicker::widget([
                'name' => 'gx_startdate',
                'id' => 'gx_startdate',
                'type' => DatePicker::TYPE_COMPONENT_APPEND,
                'value' => $today,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'todayHighlight' => true,
                    'todayBtn' => true,
                    'zIndexOffset' => 99999,
                ],
            ]) ?>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Từ giờ</label>
            <?= Html::textInput('gx_starttime', '00:00:00', [
                'id' => 'gx_starttime',
                'class' => 'form-control',
                'placeholder' => '00:00:00',
            ]) ?>
        </div>
        <div class="col-md-3">
            <label class="form-label text-primary mb-1">Đến ngày (<span class="text-danger">*</span>)</label>
            <?= DatePicker::widget([
                'name' => 'gx_enddate',
                'id' => 'gx_enddate',
                'type' => DatePicker::TYPE_COMPONENT_APPEND,
                'value' => $today,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'todayHighlight' => true,
                    'todayBtn' => true,
                    'zIndexOffset' => 99999,
                ],
            ]) ?>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Đến giờ</label>
            <?= Html::textInput('gx_endtime', '23:59:59', [
                'id' => 'gx_endtime',
                'class' => 'form-control',
                'placeholder' => '23:59:59',
            ]) ?>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="button" class="btn btn-primary w-50" onclick="loadThongKeGioXe('preview')" title="Xem thống kê">
                <i class="fa fa-search"></i> Xem
            </button>
            <button type="button" class="btn btn-success w-50" onclick="loadThongKeGioXe('print')" title="In thống kê">
                <i class="fa fa-print"></i> In
            </button>
        </div>
    </div>

    <div id="gx_preview" class="border rounded p-2 bg-white" style="min-height: 120px; max-height: 460px; overflow-y: auto;">
        <div class="text-center text-muted py-4">
            <i class="fa fa-spinner fa-spin me-1"></i> Đang tải thống kê...
        </div>
    </div>
</div>

<div style="display:none">
    <div id="print"></div>
</div>

<script>
    function loadThongKeGioXe(mode) {
        var startdate = $('#gx_startdate').val();
        var starttime = $('#gx_starttime').val();
        var enddate = $('#gx_enddate').val();
        var endtime = $('#gx_endtime').val();
        var useCamera = $('#gx_use_camera').is(':checked') ? 1 : 0;
        var useGps = $('#gx_use_gps').is(':checked') ? 1 : 0;
        var sortBy = $('#gx_sort').val() || 'gio_desc';

        if (!startdate || !enddate) {
            alert('Vui lòng nhập đầy đủ Từ ngày và Đến ngày!');
            return;
        }

        if (mode === 'preview') {
            var loadingMsg = useGps ?
                'Đang tải dữ liệu lịch thuê &amp; định vị GPS...' :
                'Đang tải thống kê...';
            $('#gx_preview').html('<div class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin me-1"></i> ' + loadingMsg + '</div>');
        }

        $.ajax({
            type: 'GET',
            url: '/thuexe/report/rp-gio-xe-chay-print',
            data: {
                startdate: startdate,
                starttime: starttime,
                enddate: enddate,
                endtime: endtime,
                mode: mode,
                use_camera: useCamera,
                use_gps: useGps,
                sort_by: sortBy
            },
            success: function(data) {
                if (data && data.status === 'success') {
                    if (mode === 'print') {
                        $('#print').html(data.content);
                        printPhieu();
                    } else {
                        $('#gx_preview').html(data.content);
                    }
                } else {
                    alert('Không thể tải dữ liệu thống kê!');
                }
            },
            error: function() {
                alert('Đã xảy ra lỗi khi tải thống kê giờ xe chạy.');
            }
        });
    }

    (function() {
        var rangeMap = {
            today: {
                start: '<?= $today ?>',
                end: '<?= $today ?>'
            },
            yesterday: {
                start: '<?= $yesterday ?>',
                end: '<?= $yesterday ?>'
            },
            this_week: {
                start: '<?= $weekStart ?>',
                end: '<?= $weekEnd ?>'
            }
        };

        function setPickerValue(inputSelector, kvSelector, val) {
            if ($(kvSelector).data('kvDatepicker')) {
                if (val === '') {
                    $(kvSelector).kvDatepicker('clearDates');
                } else {
                    $(kvSelector).kvDatepicker('update', val);
                }
            }
            $(inputSelector).val(val);
        }

        $(document).off('change.gxRange', '#gx_range').on('change.gxRange', '#gx_range', function() {
            var val = $(this).val();
            if (val === 'custom') {
                setPickerValue('#gx_startdate', '#gx_startdate-kvdate', '');
                setPickerValue('#gx_enddate', '#gx_enddate-kvdate', '');
                $('#gx_starttime').val('');
                $('#gx_endtime').val('');
                $('#gx_preview').html('<div class="text-center text-muted py-4"><i class="fa fa-calendar me-1"></i> Vui lòng chọn Từ ngày/giờ và Đến ngày/giờ rồi bấm <strong>Xem</strong>.</div>');
                return;
            }

            var cfg = rangeMap[val];
            if (cfg) {
                setPickerValue('#gx_startdate', '#gx_startdate-kvdate', cfg.start);
                setPickerValue('#gx_enddate', '#gx_enddate-kvdate', cfg.end);
                $('#gx_starttime').val('00:00:00');
                $('#gx_endtime').val('23:59:59');
                loadThongKeGioXe('preview');
            }
        });

        $(document).off('change.gxCamera', '#gx_use_camera, #gx_use_gps, #gx_sort').on('change.gxCamera', '#gx_use_camera, #gx_use_gps, #gx_sort', function() {
            if ($('#gx_startdate').val() && $('#gx_enddate').val()) {
                loadThongKeGioXe('preview');
            }
        });

        // Tự động tải thống kê Hôm nay khi mở popup
        setTimeout(function() {
            loadThongKeGioXe('preview');
        }, 150);
    })();
</script>