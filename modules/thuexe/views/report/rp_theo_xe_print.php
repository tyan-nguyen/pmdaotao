<?php
use yii\helpers\Html;
use app\modules\user\models\User;
use app\custom\CustomFunc;
use app\modules\hocvien\models\HangDaoTao;
use app\modules\hocvien\models\base\HocVienBase;
use app\modules\khoahoc\models\KhoaHoc;

$isPrint = (($mode ?? 'print') !== 'preview');
$currentUser = User::getCurrentUser();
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
    				<span class="phieu-h1">BÁO CÁO DOANH THU THUÊ XE</span>
    			</td>    			
    		</tr>
    		<tr>
    			<td style="text-align: left;width: 50%;padding-top:10px">
    			<?php if($loaibaocao==0){?>
    			<span>- Thời gian từ <?= CustomFunc::convertYMDHISToDMYHI($start) ?> đến <?= CustomFunc::convertYMDHISToDMYHI($end) ?></span>
    			<br/><span>- Nhân viên xuất báo cáo: <?= Html::encode($currentUser ? $currentUser->getHoTen() : '') ?></span>
    			<?php } else {?>
    			Thời gian: Tất cả thời gian
    			<?php } ?>
    			</td>
    			<td style="text-align: left;width: 50%;padding-top:10px"></td>
    		</tr>
    			
    	</table>
<?php else: ?>
    <div class="d-flex justify-content-between align-items-center mb-2 small text-muted px-1">
        <span>
            <i class="fa fa-clock me-1"></i>
            <?php if ($loaibaocao == 0): ?>
                Khoảng thời gian: <strong><?= CustomFunc::convertYMDHISToDMYHI($start) ?></strong> - <strong><?= CustomFunc::convertYMDHISToDMYHI($end) ?></strong>
            <?php else: ?>
                Thời gian: <strong>Tất cả thời gian</strong>
            <?php endif; ?>
        </span>
        <span>Tổng số xe: <strong class="text-primary"><?= count($model) ?> xe</strong></span>
    </div>
<?php endif; ?>
        
        
        <table class="<?= $isPrint ? 'table-content' : 'table table-sm table-bordered table-hover mb-0 align-middle' ?>" style="width: 100%; margin-top:5px;">
        	<thead class="<?= $isPrint ? '' : 'table-light' ?>">
        		<tr class="text-center">
        			<th width="40">STT</th>
        			<th width="80">Xe số</th>
        			<th width="80">Hạng xe</th>
        			<th width="150">Biển số</th>
        			<th width="80">Số giờ</th>
        			<th width="80">Đơn giá</th>
        			<th width="100">Tổng tiền</th>
        		</tr> 
        		  
        	</thead> 
        	<tbody>
        
        	<?php 
        	$tongGio = 0;
        	$tongTienGio =0;
        	if($model==null){
        	?>
        	<tr>
            	<td colspan="7" style="text-align:center" class="text-muted py-3">Không có dữ liệu doanh thu theo xe trong khoảng thời gian này.</td>
            </tr>
        	<?php 
        	} else {
        	    foreach ($model as $indexCt => $item){
        	       $tongGio += $item->tongGio;
        	       $tongTienGio += $item->tongTienGio;
        	       $xe = $item->xe;
            ?>
            <tr>
            	<td style="text-align:center"><?= ($indexCt+1) ?></td>
            	<td style="text-align:center"><?= $xe ? Html::encode($xe->ma_so) : '-' ?></td>
            	<td style="text-align:center"><?= ($xe && $xe->loaiXe) ? Html::encode($xe->loaiXe->ten_loai_xe) : '-' ?></td>
            	<td style="text-align:center" class="fw-bold"><?= $xe ? Html::encode($xe->bien_so_xe) : '-' ?></td>
            	<td style="text-align:right"><?= number_format((float)$item->tongGio, 1) ?></td>
            	<td style="text-align:right"><?= $xe ? number_format((float)$xe->giaXeThue) : '-' ?></td>
            	<td style="text-align:right" class="fw-bold text-primary"><?= number_format((float)$item->tongTienGio) ?></td>
            </tr>
            <?php }} ?>	
            <tr style="font-weight: bold" class="<?= $isPrint ? '' : 'table-secondary' ?>">
            	<td colspan="4" align="right" style="text-align: right;">TỔNG CỘNG</td>
            	<td align="right" style="text-align: right;"><?= number_format((float)$tongGio, 1) ?></td>
            	<td></td>
            	<td align="right" style="text-align: right;"><?= number_format((float)$tongTienGio) ?></td>
            </tr>
            </tbody>
        </table>

<?php if ($isPrint): ?>        
        <table id="table-ky-ten" style="width: 100%; margin-top:5px;">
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
    			<td style="padding-top:40px;font-size:13pt"><?= Html::encode($currentUser ? $currentUser->getHoTen() : '') ?></td>
    		</tr>
    	</table>
    </div>
</div>
<?php endif; ?>