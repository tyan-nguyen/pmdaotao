<?php

use yii\helpers\Html;
use app\modules\user\models\User;
use app\custom\CustomFunc;
use app\modules\hocvien\models\DangKyHv;
use app\modules\hocvien\models\NopHocPhi;
use app\modules\hocvien\services\ReportListService;

$isPrint = !isset($mode) || $mode !== 'preview';
$resolvedByUserLabel = isset($byUserLabel) ? $byUserLabel : (
    $byuser > 0 ? (User::findOne($byuser) ? User::findOne($byuser)->getHoTen() : '') : (
        $byreceivemoney ? (DangKyHv::getDmNoiDangKyShort()[$byreceivemoney] ?? '') : 'Tất cả'
    )
);
$resolvedSignName = isset($byUserSignName) ? $byUserSignName : ($byuser ? (User::findOne($byuser) ? User::findOne($byuser)->ho_ten : '') : '');
$resolvedTongNo = isset($tongNoConLai) ? $tongNoConLai : (
    ($byuser && User::findOne($byuser) != null)
        ? User::getNoConLaiCuaNhanVien($byuser, $end)
        : User::getNoConLaiCuaTatCaHocVien($end)
);
$resolvedCount = isset($modelCount) ? (int)$modelCount : count((array)$model);
$currentUser = User::getCurrentUser();
?>

<?php if ($isPrint): ?>
<link href="/css/print-display.css" rel="stylesheet">

<div class="row text-center" style="width: 100%">
	<div class="col-md-12" style="width: 100%">
		<table id="table-top" style="width: 100%">
			<tr>
				<td>
					<img src="/libs/images/logo.png" width="175px" />
				</td>
				<td>
					<span style="font-weight: bold; font-size:14pt;color:red">TRUNG TÂM GDNN & SHLX NGUYỄN TRÌNH</span>
					<br />
					<span style="font-size:10pt"><i class="fas fa-map-marker-alt" style="color:red;margin-right:2px"></i> Địa chỉ đăng ký: Nguyễn Đáng, Khóm 10, Phường Trà Vinh, Vĩnh Long</span>
					<br />
					<span style="font-size:10pt"><i class="fas fa-home" style="color:red"></i> Địa chỉ TT: Ấp Giồng Trôm, Xã Châu Thành, Tỉnh Vĩnh Long</span>
					<br />
					<span style="font-size:10pt"><i class="fas fa-globe" style="color:red"></i> Website: nguyentrinh.com.vn</span> - <span style="font-size:10pt"><i class="fas fa-phone" style="color:red"></i> ĐT: 0903 336 470</span>
					<br />
					<span style="font-size:10pt"><i class="fas fa-envelope" style="color:red"></i> Email: nguyentrinh@nguyentrinh.com.vn</span>
				</td>
			</tr>
		</table>

		<table id="table-tieu-de-1" style="width: 100%">
			<tr>
				<td>
					<span class="phieu-h1">BÁO CÁO TIẾP NHẬN HỒ SƠ</span>
					<br /><span>Thời gian từ <?= CustomFunc::convertYMDHISToDMYHI($start) ?> đến <?= CustomFunc::convertYMDHISToDMYHI($end) ?></span>
					<br /><span>Nhân viên lập báo cáo: <?= Html::encode($currentUser ? $currentUser->getHoTen() : '') ?></span>
					<br /><span>Nhân viên nhận hồ sơ: <?= Html::encode($resolvedByUserLabel) ?></span>
				</td>
			</tr>
		</table>

		<div class="row">
			<div class="col-md-12" style="text-align: right">TỔNG NỢ CÒN LẠI (tính đến <?= CustomFunc::convertYMDHISToDMYHI($end) ?>): <strong><?= number_format($resolvedTongNo) ?></strong></div>
		</div>
<?php else: ?>
	<div class="d-flex flex-wrap justify-content-between align-items-center mb-2 small text-muted px-1 gap-2">
		<span>
			<i class="fa fa-clock me-1"></i>
			Thời gian: <strong><?= CustomFunc::convertYMDHISToDMYHI($start) ?></strong> - <strong><?= CustomFunc::convertYMDHISToDMYHI($end) ?></strong>
			| Nhân viên nhận HS: <strong><?= Html::encode($resolvedByUserLabel) ?></strong>
		</span>
		<span>
			Số phiếu: <strong class="text-primary"><?= number_format($resolvedCount) ?></strong>
			| Tổng nợ còn lại: <strong class="text-danger"><?= number_format($resolvedTongNo) ?></strong>
		</span>
	</div>
<?php endif; ?>

		<table class="<?= $isPrint ? 'table-content' : 'table table-sm table-bordered table-hover mb-0 align-middle' ?>" style="width: 100%; margin-top:5px;<?= $isPrint ? '' : ' font-size: 12px;' ?>">
			<thead class="<?= $isPrint ? '' : 'table-light' ?>">
				<tr class="<?= $isPrint ? '' : 'text-center' ?>">
					<th rowspan="3">STT</th>
					<th rowspan="3">Số phiếu</th>
					<th rowspan="3">Họ và tên</th>
					<th rowspan="3">Mã KH</th>
					<th rowspan="3">Hạng đào tạo</th>
					<th rowspan="3">Khóa học</th>
					<th colspan="6">Lần thanh toán</th>
					<th colspan="5">Kỳ thu hiện tại</th>
				</tr>
				<tr class="<?= $isPrint ? '' : 'text-center' ?>">
					<th colspan="3">Lần 1</th>
					<th colspan="3">Lần 2</th>
					<th rowspan="2">Tiền mặt</th>
					<th rowspan="2">Chuyển khoản</th>
					<th rowspan="2">Chiết khấu</th>
					<th rowspan="2">Còn lại</th>
					<th rowspan="2">Thu hộ (TM)</th>
					<th rowspan="2">Nhân viên</th>
				</tr>
				<tr class="<?= $isPrint ? '' : 'text-center' ?>">
					<th>TM</th>
					<th>TTTK</th>
					<th>CK <br />(Giảm)</th>
					<th>TM</th>
					<th>TTTK</th>
					<th>CK <br />(Giảm)</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$tongTienConLai = 0;
				if ($model == null) {
				?>
					<tr>
						<td colspan="18" style="text-align:center" class="<?= $isPrint ? '' : 'text-muted py-3' ?>">Không có dữ liệu trong khoảng thời gian này.</td>
					</tr>
					<?php
				} else {
					foreach ($model as $indexCt => $item) {
						if (isset($historyByHv)) {
							$itemHis = ReportListService::getPriorHistory($historyByHv, (int)$item->id_hoc_vien, (int)$item->id);
							$numHis = count($itemHis);
						} else {
							$itemHis = NopHocPhi::find()->where(['id_hoc_vien' => $item->id_hoc_vien])
								->andWhere(['<', 'id', $item->id])
								->orderBy(['id' => SORT_ASC])->asArray()->all();
							$numHis = count($itemHis);
						}
						$tongTienConLai += $item->so_tien_con_lai;
					?>
						<tr>
							<td style="text-align:center"><?= ($indexCt + 1) ?></td>
							<td style="text-align:center"><?= $item->ma_so_phieu == null ? '' : CustomFunc::fillNumber($item->ma_so_phieu) ?></td>
							<td style="text-align:left"><?= $item->hocVien ? Html::encode($item->hocVien->ho_ten) : '' ?></td>
							<td style="text-align:left"><?= $item->hocVien ? Html::encode($item->hocVien->so_cccd) : '' ?></td>
							<td style="text-align:left"><?= ($item->hocVien && $item->hocVien->hang) ? Html::encode($item->hocVien->hang->ten_hang) : '' ?></td>
							<td style="text-align:left"><?= ($item->hocVien && $item->hocVien->khoaHoc) ? Html::encode($item->hocVien->khoaHoc->ten_khoa_hoc) : '' ?></td>
							<?= ReportListService::renderHistoryCellsHtml($itemHis, $numHis, false) ?>
							<td style="text-align:right"><?= $item->hinh_thuc_thanh_toan == 'TM' ? number_format($item->so_tien_nop) : '' ?></td>
							<td style="text-align:right"><?= $item->hinh_thuc_thanh_toan == 'CK' ? number_format($item->so_tien_nop) : '' ?></td>
							<td style="text-align:right"><?= number_format($item->chiet_khau) ?></td>
							<td style="text-align:right"><?= number_format($item->so_tien_con_lai) ?></td>
							<td style="text-align:right"><?= number_format($item->so_tien_thu_ho) ?></td>
							<td style="text-align:center"><?= $item->nguoiTao ? Html::encode($item->nguoiTao->ho_ten) : '' ?></td>
						</tr>
				<?php }
				} ?>
				<tr style="font-weight: bold" class="<?= $isPrint ? '' : 'table-secondary' ?>">
					<td colspan="12" align="right" style="text-align:right">TỔNG CỘNG</td>
					<td align="right" style="text-align:right"><?= number_format($modelSoTienNopTM) ?></td>
					<td align="right" style="text-align:right"><?= number_format($modelSoTienNopCK) ?></td>
					<td align="right" style="text-align:right"><?= number_format($modelSoTienChietKhau) ?></td>
					<td align="right" style="text-align:right"><?php /*number_format($tongTienConLai)*/ ?></td>
					<td align="right" style="text-align:right"><?= number_format($modelSoTienThuHo) ?></td>
					<?php if (!$isPrint): ?><td></td><?php endif; ?>
				</tr>
			</tbody>
		</table>

<?php if ($isPrint): ?>
		<table id="table-ky-ten" style="width: 100%; margin-top:5px;">
			<tr>
				<td>KẾ TOÁN</td>
				<td></td>
				<td>NGƯỜI NỘP</td>
			</tr>
			<tr>
				<td><span class="text-13">(Ký, Họ tên)</span></td>
				<td></td>
				<td><span class="text-13">(Ký, Họ tên)</span></td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td style="padding-top:40px;font-size:13pt"><?= Html::encode($resolvedSignName) ?></td>
			</tr>
		</table>

	</div>
</div>
<?php endif; ?>
