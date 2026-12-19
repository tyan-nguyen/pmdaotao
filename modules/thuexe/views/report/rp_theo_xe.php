<?php
use kartik\date\DatePicker;
use yii\helpers\Html;
use app\modules\user\models\User;
use app\modules\hocvien\models\HangDaoTao;
use app\modules\hocvien\models\DangKyHv;
use app\modules\khoahoc\models\KhoaHoc;
?>

<div class="rp-theo-xe">
    <div class="row g-2 align-items-end mb-2">
        <div class="col-md-3">
            <label class="form-label text-primary fw-bold mb-1" for="loaibaocao">Loại báo cáo</label>
            <?= Html::dropDownList('loaibaocao', '0', [
                '0' => 'Theo khoảng thời gian',
                '1' => 'Tất cả thời gian',
            ], ['id' => 'loaibaocao', 'class' => 'form-select']) ?>
        </div>
    </div>

    <div class="row g-2 align-items-end mb-3">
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
            <button type="button" class="btn btn-primary w-50" onclick="loadBaoCaoTheoXe('preview')" title="Xem báo cáo">
                <i class="fa fa-search"></i> Xem
            </button>
            <button type="button" class="btn btn-success w-50" onclick="loadBaoCaoTheoXe('print')" title="In báo cáo">
                <i class="fa fa-print"></i> In
            </button>
        </div>
    </div>

    <div id="tx_preview" class="border rounded p-2 bg-white" style="min-height: 120px; max-height: 460px; overflow-y: auto;">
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
    function loadBaoCaoTheoXe(mode) {
        var reqMode = (mode === 'print' || mode === 0) ? 'print' : 'preview';
        var loaibaocao = $('#loaibaocao').val();
        var startdate = $('#startdate').val();
        var enddate = $('#enddate').val();

        if (loaibaocao == '0' && (!startdate || !enddate)) {
            alert('Vui lòng nhập đầy đủ Từ ngày và Đến ngày!');
            return;
        }

        if (reqMode === 'preview') {
            $('#tx_preview').html('<div class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin me-1"></i> Đang tải báo cáo...</div>');
        }

        $.ajax({
            type: 'GET',
            url: '/thuexe/report/rp-theo-xe-print',
            data: {
                startdate: startdate,
                starttime: $('#starttime').val(),
                enddate: enddate,
                endtime: $('#endtime').val(),
                loaibaocao: loaibaocao,
                mode: reqMode
            },
            success: function(data) {
                if (data && data.status === 'success') {
                    if (reqMode === 'print') {
                        $('#print').html(data.content);
                        printPhieu();
                    } else {
                        $('#tx_preview').html(data.content);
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
        $(document).off('change.txFilter', '.rp-theo-xe #loaibaocao').on('change.txFilter', '.rp-theo-xe #loaibaocao', function() {
            loadBaoCaoTheoXe('preview');
        });

        setTimeout(function() {
            loadBaoCaoTheoXe('preview');
        }, 150);
    })();
</script>
