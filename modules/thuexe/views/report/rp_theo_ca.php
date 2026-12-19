<?php
use kartik\date\DatePicker;
use yii\helpers\Html;
use app\modules\user\models\User;
use app\modules\hocvien\models\HangDaoTao;
use app\modules\hocvien\models\DangKyHv;
use app\modules\khoahoc\models\KhoaHoc;
?>

<div class="rp-theo-ca">
    <div class="row g-2 align-items-end mb-2">
        <div class="col-md-3">
            <label class="form-label text-primary mb-1">Từ ngày (<span class="text-danger">*</span>)</label>
            <?= DatePicker::widget([
                'name' => 'startdate',
                'id' => 'startdate',
                'type' => DatePicker::TYPE_COMPONENT_APPEND,
                'value' => date('d/m/Y'),
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'todayHighlight' => true,
                    'todayBtn' => true,
                    'zIndexOffset' => 99999,
                ]
            ]) ?>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Từ giờ</label>
            <?= Html::textInput('startime', '00:00:00', ['id' => 'starttime', 'class' => 'form-control', 'placeholder' => '00:00:00']) ?>
        </div>
        <div class="col-md-3">
            <label class="form-label text-primary mb-1">Đến ngày (<span class="text-danger">*</span>)</label>
            <?= DatePicker::widget([
                'name' => 'enddate',
                'id' => 'enddate',
                'type' => DatePicker::TYPE_COMPONENT_APPEND,
                'value' => date('d/m/Y'),
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'todayHighlight' => true,
                    'todayBtn' => true,
                    'zIndexOffset' => 99999,
                ]
            ]) ?>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Đến giờ</label>
            <?= Html::textInput('endtime', '23:59:59', ['id' => 'endtime', 'class' => 'form-control', 'placeholder' => '23:59:59']) ?>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="button" class="btn btn-primary w-50" onclick="loadBaoCaoTheoCa('preview')" title="Xem báo cáo">
                <i class="fa fa-search"></i> Xem
            </button>
            <button type="button" class="btn btn-success w-50" onclick="loadBaoCaoTheoCa('print')" title="In báo cáo">
                <i class="fa fa-print"></i> In
            </button>
        </div>
    </div>

    <div class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label mb-1" for="byuser">Nhân viên</label>
            <?= Html::dropDownList('byuser', null, User::getListNvNhanHoSo(), ['id' => 'byuser', 'class' => 'form-select', 'prompt' => '-Tất cả-']) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label mb-1" for="sort">Sắp xếp danh sách theo</label>
            <?= Html::dropDownList('sort', null, [
                'ngay' => 'Sắp xếp theo ngày xuất hàng',
                'sohd' => 'Sắp xếp theo số hóa đơn',
            ], ['id' => 'sort', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label mb-1" for="bienbanfull">Loại biên bản bàn giao</label>
            <?= Html::dropDownList('bienbanfull', null, [
                '0' => 'Theo hóa đơn',
                '1' => 'Theo xe',
            ], ['id' => 'bienbanfull', 'class' => 'form-select']) ?>
        </div>
    </div>

    <div id="tc_preview" class="border rounded p-2 bg-white" style="min-height: 120px; max-height: 460px; overflow-y: auto;">
        <div class="text-center text-muted py-4">
            <i class="fa fa-spinner fa-spin me-1"></i> Đang tải báo cáo...
        </div>
    </div>
</div>

<!-- Phần tử ẩn chứa nội dung phiếu -->
<div style="display:none">
    <div id="print"></div>
</div>

<script>
    function loadBaoCaoTheoCa(mode) {
        var reqMode = (mode === 'print' || mode === 0) ? 'print' : 'preview';
        var startdate = $('#startdate').val();
        var enddate = $('#enddate').val();

        if (!startdate || !enddate) {
            alert('Vui lòng nhập đầy đủ Từ ngày và Đến ngày!');
            return;
        }

        if (reqMode === 'preview') {
            $('#tc_preview').html('<div class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin me-1"></i> Đang tải báo cáo...</div>');
        }

        var url = $('#bienbanfull').val() == 1 ?
            '/thuexe/report/rp-theo-ca-hang-hoa-print' :
            '/thuexe/report/rp-theo-ca-hoa-don-print';

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                startdate: startdate,
                starttime: $('#starttime').val(),
                enddate: enddate,
                endtime: $('#endtime').val(),
                byuser: $('#byuser').val(),
                sortby: $('#sort').val(),
                bienbanfull: $('#bienbanfull').val(),
                mode: reqMode
            },
            success: function(data) {
                if (data && data.status === 'success') {
                    if (reqMode === 'print') {
                        $('#print').html(data.content);
                        printPhieu();
                    } else {
                        $('#tc_preview').html(data.content);
                    }
                } else {
                    alert('Không thể tải phiếu!');
                }
            },
            error: function() {
                alert('Đã xảy ra lỗi.');
            }
        });
    }

    (function() {
        $(document).off('change.tcFilter', '.rp-theo-ca #byuser, .rp-theo-ca #sort, .rp-theo-ca #bienbanfull')
            .on('change.tcFilter', '.rp-theo-ca #byuser, .rp-theo-ca #sort, .rp-theo-ca #bienbanfull', function() {
                if ($('#startdate').val() && $('#enddate').val()) {
                    loadBaoCaoTheoCa('preview');
                }
            });

        setTimeout(function() {
            loadBaoCaoTheoCa('preview');
        }, 150);
    })();
</script>
