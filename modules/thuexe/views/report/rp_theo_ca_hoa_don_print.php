<?php

use yii\helpers\Html;
use app\modules\user\models\User;
use app\custom\CustomFunc;
use app\modules\hocvien\models\HangDaoTao;
use app\modules\hocvien\models\base\HocVienBase;
use app\modules\khoahoc\models\KhoaHoc;

$isPrint = (($mode ?? 'print') !== 'preview');
$currentUser = User::getCurrentUser();
$byUserModel = $byuser ? User::findOne($byuser) : null;
$byUserName = $byUserModel ? $byUserModel->ho_ten : 'Tất cả';
?>

<?php if ($isPrint): ?>
	<link href="/css/print-display.css" rel="stylesheet">

	<div class="row text-center" style="width: 100%">
		<div class="col-md-12" style="width: 100%">
			<table id="table-top" style="width: 100%">
				<tr>
					<td style="font-weight: bold; text-align: center;font-size: 13pt;width: 40%">TRUNG TÂM GDNN & SHLX NGUYỄN TRÌNH</td>
					<td></td>
				</tr>
				<tr>
					<td style="font-weight: bold; text-align: center;font-size: 13pt;width: 40%">***</td>
					<td></td>
				</tr>
			</table>
			<!-- <table id="table-top" style="width: 100%">
        	<tr>
        		<td>
        			<img src="/libs/images/logo.png" width="175px" />
        		</td>
        		<td>
        			<span style="font-weight: bold; font-size:14pt;color:red">TRUNG TÂM GDNN & SHLX NGUYỄN TRÌNH</span>
        			<br/>
        			<span style="font-size:10pt"><i class="fas fa-map-marker-alt" style="color:red;margin-right:2px"></i> Địa chỉ đăng ký: Nguyễn Đáng, Khóm 10, Phường 9, TP Trà Vinh</span>
        			<br/>
        			<span style="font-size:10pt"><i class="fas fa-home" style="color:red"></i> Địa chỉ TT: Ấp Giồng Trôm, X. Mỹ Chánh, H. Châu Thành, T. Trà Vinh</span>
        			<br/>
        			<span style="font-size:10pt"><i class="fas fa-globe" style="color:red"></i> Website: nguyentrinh.com.vn</span> - <span style="font-size:10pt"><i class="fas fa-phone" style="color:red"></i> ĐT: 0903 336 470</span>
        			<br/>
        			<span style="font-size:10pt"><i class="fas fa-envelope" style="color:red"></i> Email: nguyentrinh@nguyentrinhtravinh.com.vn</span>
        		</td>
        		
        	</tr>
        </table> -->

			<table id="table-tieu-de-1" style="width: 100%">
				<tr>
					<td colspan="2">
						<span class="phieu-h1">DANH SÁCH PHIẾU THU TIỀN THUÊ XE CẢM BIẾN VÀ TẬP LÁI</span>
					</td>
				</tr>
				<tr>
					<td style="text-align: left;width: 50%;padding-top:10px"><span>Thời gian từ <?= CustomFunc::convertYMDHISToDMYHI($start) ?> đến <?= CustomFunc::convertYMDHISToDMYHI($end) ?></span></td>
					<td style="text-align: left;width: 50%;padding-top:10px"><span>Nhân viên xuất báo cáo: <?= Html::encode($currentUser ? $currentUser->getHoTen() : '') ?></span></td>
				</tr>
				<tr>
					<td style="text-align: left;width: 50%"><span>Nhân viên nhận hồ sơ: <?= Html::encode($byUserName) ?></span></td>
					<td style="text-align: left;width: 50%;"><span>Sắp xếp: </span>
						<?= $sortby == 'hang' ? 'Theo hạng đào tạo' : ($sortby == 'sohd' ? 'Theo số hóa đơn' : 'Theo ngày nhận hồ sơ') ?>
					</td>
				</tr>
			</table>
		<?php else: ?>
			<div class="d-flex flex-wrap justify-content-between align-items-center mb-2 small text-muted px-1 gap-2">
				<span>
					<i class="fa fa-clock me-1"></i>
					Khoảng thời gian: <strong><?= CustomFunc::convertYMDHISToDMYHI($start) ?></strong> - <strong><?= CustomFunc::convertYMDHISToDMYHI($end) ?></strong>
					· Nhân viên: <strong><?= Html::encode($byUserName) ?></strong>
				</span>
				<span>Tổng số phiếu: <strong class="text-primary"><?= count($model) ?> phiếu</strong></span>
			</div>
		<?php endif; ?>


		<?php if (!$isPrint): ?>
			<div class="table-responsive">
			<?php endif; ?>
			<table class="<?= $isPrint ? 'table-content' : 'table table-sm table-bordered table-hover mb-0 align-middle' ?>" style="width: 100%; margin-top:5px;">
				<thead class="<?= $isPrint ? '' : 'table-light' ?>">
					<tr class="text-center">
						<th width="35" rowspan="2">STT</th>
						<th width="80" rowspan="2">Số P.THU</th>
						<th width="105" rowspan="2">TG lập P.THU</th>
						<th width="65" rowspan="2">MS xe SH</th>
						<th width="95" rowspan="2">Biển số xe</th>
						<th width="80" rowspan="2">Hạng</th>
						<th width="55" rowspan="2">Số giờ thuê</th>
						<th width="75" rowspan="2">Đơn giá</th>
						<th width="120" rowspan="2">Người hướng dẫn</th>
						<th width="125" rowspan="2">Khách hàng</th>
						<th width="85" rowspan="2">Số điện thoại</th>
						<th width="150" colspan="3">Số tiền</th>
						<th width="80" rowspan="2">Còn lại<br />chưa TT</th>
						<th width="80" rowspan="2">Ghi chú</th>
					</tr>
					<tr class="text-center">
						<th width="75">Tiền mặt</th>
						<th width="75">Chuyển khoản</th>
						<th width="75">Chiết khấu</th>
					</tr>

				</thead>
				<tbody>

					<?php
					$tongTM = 0;
					$tongCK = 0;
					$tongChietKhau = 0;
					if ($model == null) {
					?>
						<tr>
							<td colspan="16" style="text-align:center" class="text-muted py-3">Không có dữ liệu phiếu thu trong khoảng thời gian này.</td>
						</tr>
						<?php
					} else {
						foreach ($model as $indexCt => $item) {
							if ($item->hinh_thuc_thanh_toan == 'TM')
								$tongTM += $item->so_tien;
							if ($item->hinh_thuc_thanh_toan == 'CK')
								$tongCK += $item->so_tien;
							$tongChietKhau += (float)($item->chiet_khau ?? 0);
							$lichThue = $item->lichThue;
							$xe = $lichThue ? $lichThue->xe : null;
							$loaiXe = $xe ? $xe->loaiXe : null;
						?>
							<tr style="<?= $item->so_tien < 0 ? 'color:red' : '' ?>" class="<?= (!$isPrint && $item->so_tien < 0) ? 'text-danger' : '' ?>">
								<td style="text-align:center"><?= ($indexCt + 1) ?></td>
								<td style="text-align:center" class="text-nowrap"><?= CustomFunc::fillNumber($item->ma_so_phieu) ?></td>
								<td style="text-align:center" class="text-nowrap"><?= CustomFunc::convertYMDHISToDMYHI($item->thoi_gian_tao) ?></td>
								<td style="text-align:center" class="text-nowrap"><?= $xe ? Html::encode($xe->ma_so) : '' ?></td>
								<td style="text-align:center" class="text-nowrap"><?= $xe ? Html::encode($xe->bien_so_xe) : '' ?></td>
								<td style="text-align:center"><?= $loaiXe ? Html::encode($loaiXe->ten_loai_xe) : '' ?></td>
								<td style="text-align:right" class="text-nowrap"><?= ($lichThue && $lichThue->so_gio !== null) ? number_format((float)$lichThue->so_gio, 1) : '' ?></td>
								<td style="text-align:right" class="text-nowrap"><?= ($lichThue && $lichThue->don_gia !== null) ? number_format((float)$lichThue->don_gia) : '' ?></td>
								<td style="text-align:left"><?= ($lichThue && $lichThue->giaoVien) ? Html::encode($lichThue->giaoVien->ho_ten) : '' ?></td>
								<td style="text-align:left"><?= ($lichThue && $lichThue->khachHang) ? Html::encode($lichThue->khachHang->ho_ten) : '' ?></td>
								<td style="text-align:left" class="text-nowrap"><?= ($lichThue && $lichThue->khachHang) ? Html::encode($lichThue->khachHang->so_dien_thoai) : '' ?></td>
								<td style="text-align:right" class="text-nowrap"><?= $item->hinh_thuc_thanh_toan == 'TM' ? number_format($item->so_tien) : '' ?></td>
								<td style="text-align:right" class="text-nowrap"><?= $item->hinh_thuc_thanh_toan == 'CK' ? number_format($item->so_tien) : '' ?></td>
								<td style="text-align:right" class="text-nowrap"><?= !empty($item->chiet_khau) ? number_format((float)$item->chiet_khau) : '' ?></td>
								<td style="text-align:right" class="text-nowrap"><?= $item->so_tien_con_lai !== null ? number_format((float)$item->so_tien_con_lai) : '' ?></td>
								<td style="text-align:left"><?= Html::encode($item->ghi_chu) ?></td>
							</tr>
					<?php }
					} ?>
					<tr style="font-weight: bold" class="<?= $isPrint ? '' : 'table-secondary' ?>">
						<td colspan="11" align="right" style="text-align: right;">TỔNG CỘNG</td>
						<td align="right" style="text-align: right;"><?= number_format($tongTM) ?></td>
						<td align="right" style="text-align: right;"><?= number_format($tongCK) ?></td>
						<td align="right" style="text-align: right;"><?= number_format($tongChietKhau) ?></td>
						<td></td>
						<td></td>
					</tr>
				</tbody>
			</table>
			<?php if (!$isPrint): ?>
			</div>
		<?php endif; ?>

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
					<td style="padding-top:40px;font-size:13pt"><?= $byUserModel ? Html::encode($byUserModel->ho_ten) : '' ?></td>
				</tr>
			</table>

		</div>
	</div>
<?php endif; ?>