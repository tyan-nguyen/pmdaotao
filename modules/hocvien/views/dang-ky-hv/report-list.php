<?php

use kartik\date\DatePicker;
use yii\helpers\Html;
use app\modules\user\models\User;
use app\modules\hocvien\models\DangKyHv;

$today = date('d/m/Y');
$yesterday = date('d/m/Y', strtotime('-1 day'));
$mondayTs = strtotime('monday this week');
$sundayTs = strtotime('sunday this week');
$weekStart = date('d/m/Y', $mondayTs);
$weekEnd = date('d/m/Y', $sundayTs);

$rangeOptions = [
    'custom' => 'Khác (tự chọn khoảng thời gian)',
    'today' => "Hôm nay ($today)",
    'yesterday' => "Hôm qua ($yesterday)",
    'this_week' => "Tuần này ($weekStart - $weekEnd)",
];

$typeReportOptions = [
    '3' => 'Mẫu 3 (Có khóa học)',
    '2' => 'Mẫu 2 (>3 lần TT)',
    '1' => 'Mẫu 1',
];
?>

<div class="hv-report-list">
    <div class="row g-2 align-items-end mb-2">
        <div class="col-md-4">
            <label class="form-label text-primary fw-bold mb-1" for="hv_rp_range">Khoảng thời gian</label>
            <?= Html::dropDownList('hv_rp_range', 'custom', $rangeOptions, [
                'id' => 'hv_rp_range',
                'class' => 'form-select',
            ]) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label text-primary fw-bold mb-1" for="hv_rp_type">Mẫu báo cáo</label>
            <?= Html::dropDownList('hv_rp_type', '3', $typeReportOptions, [
                'id' => 'hv_rp_type',
                'class' => 'form-select',
            ]) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label text-primary fw-bold mb-1" for="byuser">Nhân viên</label>
            <?= Html::dropDownList('byuser', null, User::getListNvNhanHoSo(), [
                'id' => 'byuser',
                'class' => 'form-select',
                'prompt' => '- Tất cả -',
            ]) ?>
        </div>
    </div>

    <div class="row g-2 align-items-end mb-2">
        <div class="col-md-3">
            <label class="form-label text-primary mb-1">Từ ngày (<span class="text-danger">*</span>)</label>
            <?= DatePicker::widget([
                'name' => 'startdate',
                'id' => 'startdate',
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
        <div class="col-md-3">
            <label class="form-label mb-1" for="starttime">Từ giờ</label>
            <?= Html::textInput('starttime', '00:00:00', [
                'id' => 'starttime',
                'class' => 'form-control',
                'placeholder' => '00:00:00',
            ]) ?>
        </div>
        <div class="col-md-3">
            <label class="form-label text-primary mb-1">Đến ngày (<span class="text-danger">*</span>)</label>
            <?= DatePicker::widget([
                'name' => 'enddate',
                'id' => 'enddate',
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
        <div class="col-md-3">
            <label class="form-label mb-1" for="endtime">Đến giờ</label>
            <?= Html::textInput('endtime', '23:59:59', [
                'id' => 'endtime',
                'class' => 'form-control',
                'placeholder' => '23:59:59',
            ]) ?>
        </div>
    </div>

    <div class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label class="form-label mb-1" for="byaddress">Nơi đăng ký</label>
            <?= Html::dropDownList('byaddress', null, DangKyHv::getDmNoiDangKy(), [
                'id' => 'byaddress',
                'class' => 'form-select',
                'prompt' => '- Tất cả -',
            ]) ?>
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1" for="byreceivemoney">Nơi thu tiền</label>
            <?= Html::dropDownList('byreceivemoney', null, DangKyHv::getDmNoiDangKy(), [
                'id' => 'byreceivemoney',
                'class' => 'form-select',
                'prompt' => '- Tất cả -',
            ]) ?>
        </div>
        <div class="col-md-6 d-flex gap-2 justify-content-md-end">
            <button type="button" class="btn btn-primary" onclick="loadHvReportList('preview')" title="Xem trước báo cáo">
                <i class="fa fa-search"></i> Xem
            </button>
            <button type="button" class="btn btn-success" onclick="loadHvReportList('print')" title="In báo cáo theo mẫu đang chọn">
                <i class="fa fa-print"></i> In báo cáo
            </button>
            <button type="button" class="btn btn-outline-success" onclick="XuatExcel()" title="Xuất Excel theo mẫu đang chọn">
                <i class="fas fa-file-excel"></i> Xuất Excel
            </button>
        </div>
    </div>

    <div id="hv_rp_preview" class="border rounded p-2 bg-white" style="min-height: 140px; max-height: 460px; overflow: auto;">
        <div class="text-center text-muted py-4">
            <i class="fa fa-calendar me-1"></i> Đang ở chế độ tự chọn khoảng thời gian. Vui lòng kiểm tra Từ ngày/giờ và Đến ngày/giờ rồi bấm <strong>Xem</strong>.
        </div>
    </div>
</div>

<!-- Phần tử ẩn chứa nội dung phiếu -->
<div style="display:none">
    <div id="print"></div>
</div>

<script>
    var hvReportXhr = null;

    function getHvReportParams(mode, overrideTypeReport) {
        return {
            startdate: $('#startdate').val(),
            starttime: $('#starttime').val(),
            enddate: $('#enddate').val(),
            endtime: $('#endtime').val(),
            byuser: $('#byuser').val() || '',
            typereport: overrideTypeReport || $('#hv_rp_type').val() || '3',
            byaddress: $('#byaddress').val() || '',
            byreceivemoney: $('#byreceivemoney').val() || '',
            mode: mode || 'preview'
        };
    }

    function loadHvReportList(mode, overrideTypeReport) {
        var params = getHvReportParams(mode, overrideTypeReport);
        if (!params.startdate || !params.enddate) {
            alert('Vui lòng nhập đầy đủ Từ ngày và Đến ngày!');
            return;
        }

        if (params.mode === 'preview') {
            $('#hv_rp_preview').html('<div class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin me-1"></i> Đang tải báo cáo...</div>');
        }

        if (hvReportXhr && hvReportXhr.readyState !== 4) {
            hvReportXhr.abort();
        }

        hvReportXhr = $.ajax({
            type: 'GET',
            url: '/hocvien/dang-ky-hv/get-phieu-in-report-list-ajax',
            data: params,
            success: function(data) {
                if (data && data.status === 'success') {
                    if (params.mode === 'print') {
                        $('#print').html(data.content);
                        printPhieu();
                    } else {
                        $('#hv_rp_preview').html(data.content);
                    }
                } else {
                    alert('Không thể tải phiếu!');
                }
            },
            error: function(xhr, status) {
                if (status === 'abort') {
                    return;
                }
                alert('Đã xảy ra lỗi khi tải báo cáo.');
            }
        });
    }

    function InBaoCao(nhap, typereport) {
        loadHvReportList('print', typereport);
    }

    function XuatExcel(nhap, typereport) {
        var params = getHvReportParams('print', typereport);
        if (!params.startdate || !params.enddate) {
            alert('Vui lòng nhập đầy đủ Từ ngày và Đến ngày!');
            return;
        }
        var query = $.param({
            startdate: params.startdate,
            starttime: params.starttime,
            enddate: params.enddate,
            endtime: params.endtime,
            byuser: params.byuser,
            typereport: params.typereport,
            byaddress: params.byaddress,
            byreceivemoney: params.byreceivemoney
        });
        window.open('/hocvien/bao-cao/xuat-danh-sach-ca-excel?' + query, '_blank', 'noopener,noreferrer');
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

        $(document).off('change.hvRpRange', '#hv_rp_range').on('change.hvRpRange', '#hv_rp_range', function() {
            var val = $(this).val();
            if (val === 'custom') {
                setPickerValue('#startdate', '#startdate-kvdate', '');
                setPickerValue('#enddate', '#enddate-kvdate', '');
                $('#starttime').val('');
                $('#endtime').val('');
                $('#hv_rp_preview').html('<div class="text-center text-muted py-4"><i class="fa fa-calendar me-1"></i> Vui lòng chọn Từ ngày/giờ và Đến ngày/giờ rồi bấm <strong>Xem</strong>.</div>');
                return;
            }

            var cfg = rangeMap[val];
            if (cfg) {
                setPickerValue('#startdate', '#startdate-kvdate', cfg.start);
                setPickerValue('#enddate', '#enddate-kvdate', cfg.end);
                $('#starttime').val('00:00:00');
                $('#endtime').val('23:59:59');
                loadHvReportList('preview');
            }
        });

        $(document).off('change.hvRpFilter', '#hv_rp_type, #byuser, #byaddress, #byreceivemoney')
            .on('change.hvRpFilter', '#hv_rp_type, #byuser, #byaddress, #byreceivemoney', function() {
                if ($('#startdate').val() && $('#enddate').val()) {
                    loadHvReportList('preview');
                }
            });

        // Chỉ tự động tải preview khi mặc định không phải chế độ tự chọn ('custom')
        if ($('#hv_rp_range').val() !== 'custom') {
            setTimeout(function() {
                loadHvReportList('preview');
            }, 150);
        }
    })();
</script>
