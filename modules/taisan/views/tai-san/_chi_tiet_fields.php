<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $rows array */
/* @var $dropdownByNhom array */

$selectTemplateHtml = Html::dropDownList(
    'TaiSanChiTietItems[__INDEX__][chi_tiet_id]',
    null,
    $dropdownByNhom,
    [
        'class' => 'form-select form-select-sm tsct-select2 fw-bold',
        'prompt' => '-- Chọn chi tiết --',
    ]
);
?>

<style>
    .tai-san-chi-tiet-dynamic .select2-container {
        width: 100% !important;
    }

    .tai-san-chi-tiet-dynamic .select2-selection__rendered,
    .tai-san-chi-tiet-dynamic .tsct-select2-bold .select2-selection__rendered,
    .tsct-select2-dropdown-bold .select2-results__option {
        font-weight: 700 !important;
        color: #1e293b !important;
    }

    .tsct-select2-dropdown-bold .select2-results__group {
        font-weight: 700 !important;
        color: #0d6efd !important;
        background-color: #f8fafc;
    }
</style>

<div class="tai-san-chi-tiet-dynamic">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <small class="text-muted">
            <i class="fa fa-info-circle me-1"></i>
            Chỉ các dòng có nhập <strong>Giá trị / Thông số</strong> mới được lưu vào hồ sơ tài sản; các dòng để trống sẽ tự động bỏ qua. Có thể bấm <strong>+ Thêm chi tiết</strong> để bổ sung thêm (kể cả nhiều dòng cùng loại).
        </small>
        <button type="button" class="btn btn-sm btn-outline-primary text-nowrap ms-2" id="btn-add-tai-san-chi-tiet-row">
            <i class="fa fa-plus me-1"></i> Thêm chi tiết
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0" id="table-tai-san-chi-tiet-form">
            <thead class="table-light">
                <tr>
                    <th style="width: 28%;">Chi tiết</th>
                    <th style="width: 30%;">Giá trị / Thông số</th>
                    <th style="width: 10%;" class="text-center">SL</th>
                    <th style="width: 12%;">ĐVT</th>
                    <th style="width: 15%;">Ghi chú</th>
                    <th style="width: 5%;" class="text-center">#</th>
                </tr>
            </thead>
            <tbody id="tbody-tai-san-chi-tiet-form">
                <?php foreach ($rows as $idx => $row): ?>
                    <tr class="tsct-row">
                        <td>
                            <input type="hidden" name="TaiSanChiTietItems[<?= $idx ?>][id]" value="<?= Html::encode($row['id']) ?>">
                            <?= Html::dropDownList(
                                "TaiSanChiTietItems[{$idx}][chi_tiet_id]",
                                $row['chi_tiet_id'],
                                $dropdownByNhom,
                                [
                                    'class' => 'form-select form-select-sm tsct-select2 fw-bold',
                                    'prompt' => '-- Chọn chi tiết --',
                                ]
                            ) ?>
                        </td>
                        <td>
                            <input type="text"
                                name="TaiSanChiTietItems[<?= $idx ?>][gia_tri]"
                                value="<?= Html::encode($row['gia_tri']) ?>"
                                class="form-control form-control-sm"
                                placeholder="Nhập giá trị / thông số...">
                        </td>
                        <td>
                            <input type="number"
                                step="any"
                                min="0"
                                name="TaiSanChiTietItems[<?= $idx ?>][so_luong]"
                                value="<?= Html::encode($row['so_luong']) ?>"
                                class="form-control form-control-sm text-center"
                                placeholder="1">
                        </td>
                        <td>
                            <input type="text"
                                maxlength="20"
                                name="TaiSanChiTietItems[<?= $idx ?>][don_vi_tinh]"
                                value="<?= Html::encode($row['don_vi_tinh']) ?>"
                                class="form-control form-control-sm"
                                placeholder="Cái, Thanh...">
                        </td>
                        <td>
                            <input type="text"
                                name="TaiSanChiTietItems[<?= $idx ?>][ghi_chu]"
                                value="<?= Html::encode($row['ghi_chu']) ?>"
                                class="form-control form-control-sm"
                                placeholder="Ghi chú...">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-tsct-row" title="Xóa dòng">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    (function() {
        var tsctIndex = <?= count($rows) ?>;
        var selectTpl = <?= json_encode($selectTemplateHtml) ?>;

        function initTsctSelect2($elements) {
            if (!$.fn.select2) return;
            var $parent = $('#ajaxCrudModal2.show .modal-body').length
                ? $('#ajaxCrudModal2.show .modal-body')
                : ($('#ajaxCrudModal .modal-body').length ? $('#ajaxCrudModal .modal-body') : $(document.body));
            $elements.each(function() {
                var $sel = $(this);
                if ($sel.hasClass('select2-hidden-accessible')) {
                    return;
                }
                $sel.select2({
                    theme: 'krajee-bs5',
                    width: '100%',
                    allowClear: true,
                    placeholder: '-- Chọn chi tiết --',
                    language: 'vi',
                    selectionCssClass: 'tsct-select2-bold fw-bold',
                    dropdownCssClass: 'tsct-select2-dropdown-bold',
                    dropdownParent: $parent
                });
            });
        }

        initTsctSelect2($('#tbody-tai-san-chi-tiet-form select.tsct-select2'));

        $(document).off('click.tsctAdd', '#btn-add-tai-san-chi-tiet-row').on('click.tsctAdd', '#btn-add-tai-san-chi-tiet-row', function() {
            var idx = tsctIndex++;
            var selectHtml = selectTpl.replace(/__INDEX__/g, idx);
            var rowHtml = '<tr class="tsct-row">' +
                '<td><input type="hidden" name="TaiSanChiTietItems[' + idx + '][id]" value="">' + selectHtml + '</td>' +
                '<td><input type="text" name="TaiSanChiTietItems[' + idx + '][gia_tri]" value="" class="form-control form-control-sm" placeholder="Nhập giá trị / thông số..."></td>' +
                '<td><input type="number" step="any" min="0" name="TaiSanChiTietItems[' + idx + '][so_luong]" value="1" class="form-control form-control-sm text-center" placeholder="1"></td>' +
                '<td><input type="text" maxlength="20" name="TaiSanChiTietItems[' + idx + '][don_vi_tinh]" value="" class="form-control form-control-sm" placeholder="Cái, Thanh..."></td>' +
                '<td><input type="text" name="TaiSanChiTietItems[' + idx + '][ghi_chu]" value="" class="form-control form-control-sm" placeholder="Ghi chú..."></td>' +
                '<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-tsct-row" title="Xóa dòng"><i class="fa fa-trash"></i></button></td>' +
                '</tr>';
            var $newRow = $(rowHtml);
            $('#tbody-tai-san-chi-tiet-form').append($newRow);
            initTsctSelect2($newRow.find('select.tsct-select2'));
        });

        $(document).off('click.tsctRemove', '.btn-remove-tsct-row').on('click.tsctRemove', '.btn-remove-tsct-row', function() {
            var $row = $(this).closest('tr.tsct-row');
            var $sel = $row.find('select.tsct-select2');
            if ($sel.hasClass('select2-hidden-accessible')) {
                $sel.select2('destroy');
            }
            $row.remove();
        });
    })();
</script>
