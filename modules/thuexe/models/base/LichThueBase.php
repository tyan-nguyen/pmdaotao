<?php

namespace app\modules\thuexe\models\base;

use Yii;
use app\models\PtxLichThue;
use app\modules\thuexe\models\Xe;
use app\modules\giaovien\models\GiaoVien;
use app\modules\banhang\models\KhachHang;
use app\modules\hocvien\models\DangKyHv;
use app\custom\CustomFunc;
use app\modules\thuexe\models\LichThue;
use app\modules\thuexe\models\PhieuThu;
use app\modules\user\models\History;
use yii\helpers\Html;
use app\modules\user\models\User;

/**
 * This is the model class for table "ptx_lich_thue".
 *
 * @property int $id
 * @property string|null $loai_giao_vien
 * @property int|null $id_giao_vien
 * @property string|null $loai_khach_hang
 * @property int|null $id_khach_hang
 * @property int $id_xe
 * @property string $thoi_gian_bat_dau
 * @property string $thoi_gian_ket_thuc
 * @property float|null $so_gio
 * @property float|null $don_gia
 * @property string|null $hinh_thuc_thanh_toan
 * @property string|null $trang_thai
 * @property string|null $ghi_chu
 * @property string|null $ly_do_huy
 * @property int|null $nguoi_tao
 * @property string|null $thoi_gian_tao
 *
 * @property PtxXe $xe
 */
class LichThueBase extends PtxLichThue
{   
    const MODEL_ID = 'lichthue';
    public $ngay_bat_dau;
    public $gio_bat_dau;
    public $phut_bat_dau;
    public $ngay_ket_thuc;
    public $gio_ket_thuc;
    public $phut_ket_thuc;
    public $idHocVien;//for search
    public $idKhachNgoai;//for search
    public $idGiaoVien;//for search
    public $idGiaoVienNgoai;//for search
    public $ly_do_doi_xe;//for change vehicle log
    public $tongGio;//use in report
    public $tongTienGio;//use in report
    public $soLuot;//use in report
    
    //giá trị phải giống bán hàng  HOCVIEN, KHACHLE
    CONST KH_HOCVIEN = 'HOCVIEN';
    CONST KH_KHACHNGOAI = 'KHACHLE';
    
    /**
     * Danh muc loai hoc vien
     * @return string[]
     */
    public static function getDmLoaiKhachHang(){
        return [
            self::KH_HOCVIEN => 'Học viên',
            self::KH_KHACHNGOAI => 'Khách ngoài',
        ];
    }
    
    /**
     * Danh muc loai hoc vien
     * @return string[]
     */
    public static function getDmLoaiKhachHangLabel($val){
        $label = '';
        if($val == self::KH_HOCVIEN){
            $label = 'Học viên';
        }else if($val == self::KH_KHACHNGOAI){
            $label = 'Khách ngoài';
        }
        return $label;
    }
    
    //giá trị phải giống bán hàng  HOCVIEN, KHACHLE
    CONST GV_GIAOVIEN = 'GIAOVIEN';
    CONST GV_KHACHNGOAI = 'KHACHLE';
    
    /**
     * Danh muc loai hoc vien
     * @return string[]
     */
    public static function getDmLoaiGiaoVien(){
        return [
            self::GV_GIAOVIEN => 'Giáo viên',
            self::GV_KHACHNGOAI => 'Khách ngoài',
        ];
    }
    
    /**
     * Danh muc loai hoc vien
     * @return string[]
     */
    public static function getDmLoaiGiaoVienLabel($val){
        $label = '';
        if($val == self::GV_GIAOVIEN){
            $label = 'Giáo viên';
        }else if($val == self::GV_KHACHNGOAI){
            $label = 'Khách ngoài';
        }
        return $label;
    }
    
    //trạng thái của Lịch thuê LENLICH, XUATHOADON, HUYLICH, CHODOILICH, TACHLICH
    CONST TT_LENLICH = 'LENLICH';
    CONST TT_XUATHOADON = 'XUATHOADON';
    CONST TT_HUYLICH = 'HUYLICH';
    CONST TT_CHODOILICH = 'CHODOILICH';
    CONST TT_TACHLICH = 'TACHLICH';

    /**
     * Các trạng thái không chiếm lịch (không hiện trên calendar, không kiểm tra trùng giờ).
     * @return string[]
     */
    public static function getTrangThaiKhongChiemLich()
    {
        return [
            self::TT_HUYLICH,
            self::TT_CHODOILICH,
            self::TT_TACHLICH,
        ];
    }

    /**
     * Các trạng thái lịch có hiệu lực sử dụng xe thực tế (hiện trên calendar, kiểm soát camera).
     * @return string[]
     */
    public static function getTrangThaiHieuLuc()
    {
        return [
            self::TT_LENLICH,
            self::TT_XUATHOADON,
        ];
    }
    
    /**
     * Danh muc trang thai
     * @return string[]
     */
    public static function getDmTrangThai(){
        return [
            self::TT_LENLICH => 'Lên lịch',
            self::TT_XUATHOADON => 'Xuất phiếu',
            self::TT_CHODOILICH => 'Chờ đổi lịch',
            self::TT_TACHLICH => 'Tách lịch',
            self::TT_HUYLICH => 'Hủy lịch',
        ];
    }
    /**
     * danh muc trang thai color
     */
    public static function getTrangThaiColor(){
        return [
            //self::TT_LENLICH => '#ffc107',
            self::TT_LENLICH => '#45aaf2',
            self::TT_XUATHOADON => '#02587b',
            self::TT_CHODOILICH => '#17a2b8',
            self::TT_TACHLICH => '#6f42c1',
            self::TT_HUYLICH => '#dc3545',
        ];
    }
    
    /**
     * Danh muc trang thai label
     * @return string[]
     */
    public static function getDmTrangThaiLabel($val){
        $label = '';
        if($val == self::TT_LENLICH){
            $label = 'Lên lịch';
        }else if($val == self::TT_XUATHOADON){
            $label = 'Xuất phiếu';
        }else if($val == self::TT_CHODOILICH){
            $label = 'Chờ đổi lịch';
        }else if($val == self::TT_TACHLICH){
            $label = 'Tách lịch';
        }else if($val == self::TT_HUYLICH){
            $label = 'Hủy lịch';
        }
        return $label;
    }
    
    /**
     * Danh muc trang thai label with badge
     * @return string[]
     */
    public static function getDmTrangThaiLabelWithBadge($val){
        $label = '';
        if($val == self::TT_LENLICH){
            $label = '<span class="badge bg-warning"><i class="fa fa-calendar-check-o"></i>&nbsp; Lên lịch</span>';
        }else if($val == self::TT_XUATHOADON){
            $label = '<span class="badge bg-success"><i class="fa fa-check"></i> &nbsp;Xuất phiếu</span>';
        }else if($val == self::TT_CHODOILICH){
            $label = '<span class="badge bg-info"><i class="fa fa-clock-o"></i> &nbsp;Chờ đổi lịch</span>';
        }else if($val == self::TT_TACHLICH){
            $label = '<span class="badge" style="background-color:#6f42c1;color:#fff;"><i class="fa fa-code-branch"></i> &nbsp;Tách lịch</span>';
        }else if($val == self::TT_HUYLICH){
            $label = '<span class="badge bg-danger"><i class="fa fa-times-circle"></i>&nbsp; Hủy lịch</span>';
        }
        return $label;
    }
    
    /**
     * Kiểm tra tài khoản hiện tại có phải Superadmin hay không
     * @return bool
     */
    public static function isSuperadminUser()
    {
        if (Yii::$app->has('user') && !Yii::$app->user->isGuest) {
            $user = User::getCurrentUser();
            return $user && (bool)$user->superadmin;
        }
        return false;
    }

    /**
     * Kiểm tra lịch đã hủy có bị khóa sửa các trường chính đối với user hiện tại hay không
     * (chỉ Superadmin được sửa toàn bộ/đổi trạng thái; user khác chỉ được sửa ghi chú và lý do hủy)
     * @return bool
     */
    public function isHuyLichLocked()
    {
        return !$this->isNewRecord
            && $this->trang_thai === self::TT_HUYLICH
            && !self::isSuperadminUser();
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_lich_goc', 'loai_giao_vien', 'id_giao_vien', 'loai_khach_hang', 'id_khach_hang', 'so_gio', 'don_gia', 'trang_thai', 'ghi_chu', 'ly_do_huy', 'nguoi_tao', 'thoi_gian_tao', 'hinh_thuc_thanh_toan'], 'default', 'value' => null],
            [['id_lich_goc', 'id_giao_vien', 'id_khach_hang', 'id_xe', 'nguoi_tao', 'idHocVien', 'idKhachNgoai', 'idGiaoVien', 'idGiaoVienNgoai'], 'integer'],
            //[['id_xe', 'thoi_gian_bat_dau', 'thoi_gian_ket_thuc'], 'required'],
            [['ngay_bat_dau', 'gio_bat_dau', 'phut_bat_dau', 'ngay_ket_thuc', 'gio_ket_thuc', 'phut_ket_thuc','id_xe'], 'required'],
            [['thoi_gian_bat_dau', 'thoi_gian_ket_thuc', 'thoi_gian_tao', 'ngay_bat_dau', 'gio_bat_dau', 'phut_bat_dau', 'ngay_ket_thuc', 'gio_ket_thuc', 'phut_ket_thuc',
                'tongGio', 'tongTienGio'
            ], 'safe'],
            [['so_gio', 'don_gia'], 'number'],
            [['ghi_chu', 'ly_do_huy'], 'string'],
            [['ly_do_doi_xe'], 'string', 'max' => 500],
            [['loai_giao_vien', 'loai_khach_hang', 'trang_thai', 'hinh_thuc_thanh_toan'], 'string', 'max' => 20],
            ['trang_thai', 'validateQuyenSuaKhiDaHuy', 'skipOnEmpty' => false],
            ['ngay_ket_thuc', 'validateThoiGianKetThuc', 'skipOnEmpty' => false, 'skipOnError' => false],
            ['ngay_bat_dau', 'validateTimeConflict', 'skipOnEmpty' => false, 'skipOnError' => false],
            ['ngay_ket_thuc', 'validateGioLichTachCon'],
            ['trang_thai', 'validateTrangThaiHuyLich'],
            ['trang_thai', 'validateTrangThaiChoDoiLich'],
            [['id_lich_goc'], 'exist', 'skipOnError' => true, 'targetClass' => LichThue::class, 'targetAttribute' => ['id_lich_goc' => 'id']],
            [['id_xe'], 'exist', 'skipOnError' => true, 'targetClass' => Xe::class, 'targetAttribute' => ['id_xe' => 'id']],            
        ];
    }

    /**
     * Khóa sửa mọi trường ngoài ghi_chu và ly_do_huy khi lịch đã ở trạng thái HUYLICH đối với user không phải Superadmin
     */
    public function validateQuyenSuaKhiDaHuy($attribute, $params)
    {
        if ($this->isNewRecord || self::isSuperadminUser()) {
            return;
        }
        if ($this->getOldAttribute('trang_thai') !== self::TT_HUYLICH) {
            return;
        }

        $lockedEqualFields = [
            'id_lich_goc',
            'loai_giao_vien',
            'id_giao_vien',
            'loai_khach_hang',
            'id_khach_hang',
            'id_xe',
            'hinh_thuc_thanh_toan',
            'trang_thai',
        ];
        foreach ($lockedEqualFields as $field) {
            if ((string)$this->$field !== (string)$this->getOldAttribute($field)) {
                $this->addError($attribute, 'Lịch thuê đã hủy: chỉ Superadmin mới có quyền sửa thông tin hoặc khôi phục trạng thái (bạn chỉ được sửa Ghi chú và Lý do hủy lịch).');
                return;
            }
        }

        if (abs((float)$this->don_gia - (float)$this->getOldAttribute('don_gia')) > 0.0001) {
            $this->addError($attribute, 'Lịch thuê đã hủy: chỉ Superadmin mới có quyền sửa đơn giá.');
            return;
        }

        if ($this->ngay_bat_dau && $this->gio_bat_dau !== null && $this->phut_bat_dau !== null) {
            $newStart = CustomFunc::createCustomStartDate($this->ngay_bat_dau, $this->gio_bat_dau, $this->phut_bat_dau);
            if ($newStart !== $this->getOldAttribute('thoi_gian_bat_dau')) {
                $this->addError($attribute, 'Lịch thuê đã hủy: chỉ Superadmin mới có quyền thay đổi thời gian thuê.');
                return;
            }
        }
        if ($this->ngay_ket_thuc && $this->gio_ket_thuc !== null && $this->phut_ket_thuc !== null) {
            $newEnd = CustomFunc::createCustomEndDate($this->ngay_ket_thuc, $this->gio_ket_thuc, $this->phut_ket_thuc);
            if ($newEnd !== $this->getOldAttribute('thoi_gian_ket_thuc')) {
                $this->addError($attribute, 'Lịch thuê đã hủy: chỉ Superadmin mới có quyền thay đổi thời gian thuê.');
                return;
            }
        }
    }
    
    /**
     * custom rule
     */
    public function validateThoiGianKetThuc($attribute, $params)
    {
        $this->thoi_gian_bat_dau = CustomFunc::createCustomStartDate($this->ngay_bat_dau, $this->gio_bat_dau, $this->phut_bat_dau);
        $this->thoi_gian_ket_thuc = CustomFunc::createCustomEndDate($this->ngay_ket_thuc, $this->gio_ket_thuc, $this->phut_ket_thuc);
        if ($this->thoi_gian_ket_thuc <= $this->thoi_gian_bat_dau) {
            $this->addError('ngay_ket_thuc', 'Thời gian kết thúc phải lớn hơn thời gian bắt đầu.');
        }
        
    }
    /**
     * custom rule
     */
    public function validateTimeConflict($attribute, $params)
    {
        if (in_array($this->trang_thai, self::getTrangThaiKhongChiemLich(), true)) {
            return;
        }
        $this->thoi_gian_bat_dau = CustomFunc::createCustomStartDate($this->ngay_bat_dau, $this->gio_bat_dau, $this->phut_bat_dau);
        $this->thoi_gian_ket_thuc = CustomFunc::createCustomEndDate($this->ngay_ket_thuc, $this->gio_ket_thuc, $this->phut_ket_thuc);
        /* if (!$this->thoi_gian_bat_dau || !$this->thoi_gian_ket_thuc) {
            return;
        } */
        
        // Lấy bản ghi chồng lấn (loại trừ lịch đã hủy, chờ đổi lịch, lịch gốc đã tách)
        $query = self::find()
        ->where(['id_xe' => $this->id_xe]) // kiểm tra theo xe (hoặc điều kiện khác)
        ->andWhere(['!=', 'id', $this->id ?? 0]) // tránh so với chính mình khi update
        ->andWhere(['or', ['trang_thai' => null], ['not in', 'trang_thai', self::getTrangThaiKhongChiemLich()]])
        ->andWhere([
            'and',
            ['<', 'thoi_gian_bat_dau', $this->thoi_gian_ket_thuc],
            ['>', 'thoi_gian_ket_thuc', $this->thoi_gian_bat_dau]
        ]);
        
        if ($query->exists()) {
            $this->addError('ngay_bat_dau', 'Khoảng thời gian bị trùng với lịch khác.');
            $this->addError('ngay_ket_thuc', 'Khoảng thời gian bị trùng với lịch khác.');
            $this->addError('id_xe', 'Khoảng thời gian bị trùng với lịch khác.');
        }
    }

    /**
     * Kiểm tra tổng giờ của các lịch tách con không vượt quá số giờ lịch gốc.
     */
    public function validateGioLichTachCon($attribute, $params)
    {
        if (!$this->isLichTachCon() || $this->trang_thai === self::TT_HUYLICH) {
            return;
        }
        $lichGoc = $this->lichGoc;
        if (!$lichGoc) {
            return;
        }
        $start = new \DateTime($this->thoi_gian_bat_dau);
        $end = new \DateTime($this->thoi_gian_ket_thuc);
        $interval = $start->diff($end);
        $currentHours = $interval->days * 24 + $interval->h + ($interval->i / 60);

        $otherHours = (float)(self::find()
            ->where(['id_lich_goc' => (int)$this->id_lich_goc])
            ->andWhere(['!=', 'id', (int)($this->id ?? 0)])
            ->andWhere(['or', ['trang_thai' => null], ['!=', 'trang_thai', self::TT_HUYLICH]])
            ->sum('so_gio') ?? 0);

        if (($otherHours + $currentHours) > ((float)$lichGoc->so_gio + 0.0001)) {
            $conLai = max(0, round((float)$lichGoc->so_gio - $otherHours, 2));
            $this->addError($attribute, "Tổng số giờ tách ({$currentHours}h) vượt quá quỹ giờ còn lại của lịch gốc ({$conLai}h / {$lichGoc->so_gio}h).");
        }
    }

    /**
     * Chỉ cho phép trạng thái Hủy lịch khi không còn lịch con hiệu lực và tổng thu/chi bằng 0.
     */
    public function validateTrangThaiHuyLich($attribute, $params)
    {
        if ($this->trang_thai === self::TT_HUYLICH && !$this->isNewRecord) {
            if ($this->hasLichTachConHieuLuc()) {
                $this->addError($attribute, 'Không thể hủy lịch gốc khi vẫn còn lịch tách con chưa hủy.');
                return;
            }
            if (!$this->isLichTachCon() && abs($this->getTongThuChi()) >= 0.0001) {
                $this->addError($attribute, 'Không thể hủy lịch khi tổng giá trị thu tiền (thu, chi) khác 0.');
            }
        }
    }

    /**
     * Chỉ cho phép chuyển sang Chờ đổi lịch đối với lịch gốc đã thanh toán hoặc lịch tách con có lịch gốc đã thanh toán.
     */
    public function validateTrangThaiChoDoiLich($attribute, $params)
    {
        if ($this->trang_thai === self::TT_CHODOILICH) {
            if ($this->isLichTachCon()) {
                if (!$this->lichGoc || !$this->lichGoc->isDaCoHoaDonThanhToan()) {
                    $this->addError($attribute, 'Chỉ áp dụng trạng thái Chờ đổi lịch cho lịch tách con có lịch gốc đã thanh toán.');
                }
            } elseif (!$this->isNewRecord && !$this->isDaCoHoaDonThanhToan()) {
                $this->addError($attribute, 'Chỉ áp dụng trạng thái Chờ đổi lịch cho lịch thuê đã có hóa đơn thanh toán.');
            }
        }
    }
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_lich_goc' => 'Lịch gốc',
            'loai_giao_vien' => 'Loại giáo viên',
            'id_giao_vien' => 'Giáo viên',
            'loai_khach_hang' => 'Loại khách hàng',
            'id_khach_hang' => 'Khách hàng',
            'id_xe' => 'Xe thuê',
            'thoi_gian_bat_dau' => 'Thời gian bắt đầu',
            'thoi_gian_ket_thuc' => 'Thời gian kết thúc',
            'so_gio' => 'Số giờ',
            'don_gia' => 'Đơn giá',
            'trang_thai' => 'Trạng thái',
            'ghi_chu' => 'Ghi chú',
            'ly_do_huy' => 'Lý do hủy lịch',
            'ly_do_doi_xe' => 'Lý do đổi xe',
            'hinh_thuc_thanh_toan' => 'Hình thức thanh toán',
            'nguoi_tao' => 'Người tạo',
            'thoi_gian_tao' => 'Thời gian tạo',
            'ngay_bat_dau' => 'Ngày BĐ',
            'gio_bat_dau' => 'Giờ',
            'phut_bat_dau' => 'Phút',
            'ngay_ket_thuc' => 'Ngày KT',
            'gio_ket_thuc' => 'Giờ',
            'phut_ket_thuc' => 'Phút',            
        ];
    }
    
    public function beforeSave($insert) {
        if (!$insert && $this->getOldAttribute('trang_thai') === self::TT_HUYLICH && !self::isSuperadminUser()) {
            $allowed = ['ghi_chu', 'ly_do_huy'];
            foreach ($this->attributes() as $attr) {
                if (!in_array($attr, $allowed, true)) {
                    $this->$attr = $this->getOldAttribute($attr);
                }
            }
            return parent::beforeSave($insert);
        }

        if ($this->isNewRecord) {
            $this->nguoi_tao = Yii::$app->user->identity->id;
            $this->thoi_gian_tao = date('Y-m-d H:i:s');
            if($this->trang_thai == null)
                $this->trang_thai = self::TT_LENLICH;
        }
        if($this->ngay_bat_dau && $this->gio_bat_dau && $this->phut_bat_dau){
            $this->thoi_gian_bat_dau = CustomFunc::createCustomStartDate($this->ngay_bat_dau, $this->gio_bat_dau, $this->phut_bat_dau);
        }
        if($this->ngay_ket_thuc && $this->gio_ket_thuc && $this->phut_ket_thuc){
            $this->thoi_gian_ket_thuc = CustomFunc::createCustomEndDate($this->ngay_ket_thuc, $this->gio_ket_thuc, $this->phut_ket_thuc);
        }
        
        $start = new \DateTime($this->thoi_gian_bat_dau);
        $end = new \DateTime($this->thoi_gian_ket_thuc);
        $interval = $start->diff($end);        
        $hours = $interval->days * 24 + $interval->h + ($interval->i / 60);
        $this->so_gio = $hours;
        
        $xe = Xe::findOne($this->id_xe);
        if($xe){
            if($this->don_gia === null || $this->don_gia === ''){
                $this->don_gia = $xe->getGiaXeThue();
            }
        }
        
        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function afterSave( $insert, $changedAttributes ){
        parent::afterSave($insert, $changedAttributes);
        History::addHistoryLichThue($this::MODEL_ID, $changedAttributes, $this, $insert);
    }
    
    
    public function afterFind()
    {
        parent::afterFind();
        $this->ngay_bat_dau = CustomFunc::convertYMDHISToDMY($this->thoi_gian_bat_dau);
        $this->gio_bat_dau = CustomFunc::convertYMDHISToH($this->thoi_gian_bat_dau);
        $this->phut_bat_dau = CustomFunc::convertYMDHISToI($this->thoi_gian_bat_dau);
        $this->ngay_ket_thuc = CustomFunc::convertYMDHISToDMY($this->thoi_gian_ket_thuc);
        $this->gio_ket_thuc = CustomFunc::convertYMDHISToH($this->thoi_gian_ket_thuc);
        $this->phut_ket_thuc = CustomFunc::convertYMDHISToI($this->thoi_gian_ket_thuc);
    }
    
    /* public function getNgay_bat_dau(){
        if($this->thoi_gian_bat_dau)
            return CustomFunc::convertYMDHISToDMY($this->thoi_gian_bat_dau);
        else 
            return NULL;
    }
    
    public function getGio_bat_dau(){
        if($this->thoi_gian_bat_dau)
            return CustomFunc::convertYMDHISToH($this->thoi_gian_bat_dau);
        else
            return NULL;
    }
    
    public function getPhut_bat_dau(){
        if($this->thoi_gian_bat_dau)
            return CustomFunc::convertYMDHISToI($this->thoi_gian_bat_dau);
        else
            return NULL;
    }
    
    public function getNgay_ket_thuc(){
        if($this->thoi_gian_ket_thuc)
            return CustomFunc::convertYMDHISToDMY($this->thoi_gian_ket_thuc);
        else 
            return NULL;
    }
    
    public function getGio_ket_thuc(){
        if($this->thoi_gian_ket_thuc)
            return CustomFunc::convertYMDHISToH($this->thoi_gian_ket_thuc);
        else
            return NULL;
    }
    
    public function getPhut_ket_thuc(){
        if($this->thoi_gian_ket_thuc)
            return CustomFunc::convertYMDHISToI($this->thoi_gian_ket_thuc);
        else
            return NULL;
    } */
    
    /**
     * Gets query for [[GiaoVien]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGiaoVien()
    {
        if($this->loai_giao_vien == self::GV_GIAOVIEN){
            return $this->hasOne(GiaoVien::class, ['id' => 'id_giao_vien']);
        } else if ($this->loai_giao_vien == self::GV_KHACHNGOAI){
            return $this->hasOne(KhachHang::class, ['id' => 'id_giao_vien']);
        } else{
            return null;
        }
    }
    /**
     * Gets query for [[KhachHang]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKhachHang()
    {
        if($this->loai_khach_hang == self::KH_HOCVIEN){
            return $this->hasOne(DangKyHv::class, ['id' => 'id_khach_hang']);
        } else if ($this->loai_khach_hang == self::KH_KHACHNGOAI){
            return $this->hasOne(KhachHang::class, ['id' => 'id_khach_hang']);
        } else{
            return null;
        }
    }
    
    /**
     * Gets query for [[PhieuThu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhieuThus()
    {
        return $this->hasMany(PhieuThu::class, ['id_lich_thue' => 'id']);
    }
    
    /**
     * Gets query for [[Xe]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getXe()
    {
        return $this->hasOne(Xe::class, ['id' => 'id_xe']);
    }
    
    /**
     * get tong tien cua 1 lich thue xe
     */
    public function getTongTien(){
        return $this->don_gia*$this->so_gio;
    }
    
    public function getTienDaNop(){//bao gom tong so tien nop am + duong
        return PhieuThu::find()->where(['id_lich_thue'=>$this->id])->sum('so_tien');
    }
    public function getTienDaNopDuong(){//bao gom tong so tien nop > 0
        return PhieuThu::find()->where(['id_lich_thue'=>$this->id])->andWhere('so_tien > 0')->sum('so_tien');
    }
    public function getTienDaNopDuongTM(){//bao gom tong so tien nop > 0
        return PhieuThu::find()->where(['id_lich_thue'=>$this->id, 'hinh_thuc_thanh_toan'=>'TM'])->andWhere('so_tien > 0')->sum('so_tien');
    }
    public function getTienDaNopDuongCK(){//bao gom tong so tien nop > 0
        return PhieuThu::find()->where(['id_lich_thue'=>$this->id, 'hinh_thuc_thanh_toan'=>'CK'])->andWhere('so_tien > 0')->sum('so_tien');
    }
    public function getTienDaNopAm(){//bao gom tong so tien nop < 0
        return PhieuThu::find()->where(['id_lich_thue'=>$this->id])->andWhere('so_tien < 0')->sum('so_tien');
    }

    /**
     * Tổng giá trị thu tiền (tổng thu dương + tổng chi âm).
     * @return float
     */
    public function getTongThuChi()
    {
        return (float)($this->tienDaNop ?? 0);
    }

    /**
     * Kiểm tra lịch thuê có đủ điều kiện hủy hay không (chưa hủy; nếu lịch gốc phải không còn lịch con hiệu lực và tổng thu/chi bằng 0).
     * @return bool
     */
    public function canHuyLich()
    {
        if ($this->trang_thai === self::TT_HUYLICH) {
            return false;
        }
        if ($this->isLichTachCon()) {
            return true;
        }
        return !$this->hasLichTachConHieuLuc() && abs($this->getTongThuChi()) < 0.0001;
    }

    /**
     * Quan hệ tới lịch gốc (nếu là lịch tách con).
     * @return \yii\db\ActiveQuery
     */
    public function getLichGoc()
    {
        return $this->hasOne(LichThue::class, ['id' => 'id_lich_goc']);
    }

    /**
     * Quan hệ tới danh sách lịch tách con (nếu là lịch gốc).
     * @return \yii\db\ActiveQuery
     */
    public function getLichTachs()
    {
        return $this->hasMany(LichThue::class, ['id_lich_goc' => 'id'])
            ->orderBy(['thoi_gian_bat_dau' => SORT_ASC, 'id' => SORT_ASC]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLichTachConHieuLucQuery()
    {
        return $this->getLichTachs()
            ->andWhere(['or', ['trang_thai' => null], ['!=', 'trang_thai', self::TT_HUYLICH]]);
    }

    /**
     * @return bool
     */
    public function hasLichTachConHieuLuc()
    {
        return $this->getLichTachConHieuLucQuery()->exists();
    }

    /**
     * Kiểm tra bản ghi có phải lịch tách con sinh ra từ 1 lịch gốc hay không.
     * @return bool
     */
    public function isLichTachCon()
    {
        return !empty($this->id_lich_goc);
    }

    /**
     * Kiểm tra lịch thuê đã có hóa đơn / phiếu thu thanh toán thực tế hay chưa.
     * @return bool
     */
    public function isDaCoHoaDonThanhToan()
    {
        if ($this->isLichTachCon()) {
            return false;
        }
        return $this->getPhieuThus()->exists() && ((float)$this->getTienDaThanhToan() > 0.0001 || $this->getTongThuChi() > 0.0001);
    }

    /**
     * Tổng số giờ đã tách sang các lịch con còn hiệu lực (không tính lịch con đã hủy).
     * @return float
     */
    public function getTongGioDaTach()
    {
        return round((float)($this->getLichTachConHieuLucQuery()->sum('so_gio') ?? 0), 4);
    }

    /**
     * Số giờ còn lại có thể tiếp tục tách từ lịch gốc.
     * @return float
     */
    public function getSoGioConLaiDeTach()
    {
        return max(0.0, round((float)$this->so_gio - $this->getTongGioDaTach(), 4));
    }

    /**
     * Có thể chuyển sang trạng thái Chờ đổi lịch hay không.
     * Áp dụng cho lịch gốc đã thanh toán đang ở trạng thái Xuất phiếu, hoặc lịch tách con đang Xuất phiếu có lịch gốc đã thanh toán.
     * @return bool
     */
    public function canChoDoiLich()
    {
        if ($this->trang_thai !== self::TT_XUATHOADON) {
            return false;
        }
        if ($this->isLichTachCon()) {
            return $this->lichGoc !== null && $this->lichGoc->isDaCoHoaDonThanhToan();
        }
        return $this->isDaCoHoaDonThanhToan();
    }

    /**
     * Có thể thực hiện Tách lịch hay không.
     * @return bool
     */
    public function canTachLich()
    {
        return !$this->isLichTachCon()
            && in_array($this->trang_thai, [self::TT_XUATHOADON, self::TT_CHODOILICH, self::TT_TACHLICH], true)
            && $this->isDaCoHoaDonThanhToan()
            && $this->getSoGioConLaiDeTach() > 0.0001;
    }
    public function getTienChietKhau(){//bao gom tong so tien da chiet khau
        return PhieuThu::find()->where(['id_lich_thue'=>$this->id])->sum('chiet_khau');
    }
    public function getTienDaThanhToan(){//bao gom so tien nop va chiet khau
        $tt = PhieuThu::find()->where(['id_lich_thue'=>$this->id])->sum('so_tien');
        $ck = PhieuThu::find()->where(['id_lich_thue'=>$this->id])->sum('chiet_khau');
        return $tt + $ck;
    }
    /**
     * tính tiền chưa thanh toán toàn thời gian
     * @return number
     */
    public function getTienChuaThanhToan(){ //chua thanh toan hoc phi - so tien nop - chiet khau
        $tt = PhieuThu::find()->where(['id_lich_thue'=>$this->id])->sum('so_tien');
        $ck = PhieuThu::find()->where(['id_lich_thue'=>$this->id])->sum('chiet_khau');
        return $this->tongTien - $tt - $ck;
    }
    /**
     * hiển thị trạng thái thanh toán dựa trên số tiền đã thanh toán
     */
    public function getTrangThaiThanhToan(){
        $trangThaiLabel = '';
        $tienChuaThanhToan = $this->tienChuaThanhToan;
        if($tienChuaThanhToan == 0)
            $trangThaiLabel = 'Đã thanh toán';
        else if($tienChuaThanhToan == $this->tongTien)
            $trangThaiLabel = 'Chưa thanh toán';
        else if($tienChuaThanhToan > 0 && $tienChuaThanhToan < $this->tongTien)
            $trangThaiLabel = 'Đã cọc';
        else if($tienChuaThanhToan  > $this->tongTien || $tienChuaThanhToan < 0)
            $trangThaiLabel = 'Thừa tiền';
        return $trangThaiLabel;
    }
    /**
     * hiển thị trạng thái thanh toán dựa trên số tiền đã thanh toán
     */
    public function getTrangThaiThanhToanWithBadge(){
        $trangThaiLabel = '';
        $tienChuaThanhToan = $this->tienChuaThanhToan;
        if($tienChuaThanhToan == 0)
            $trangThaiLabel = '<span class="badge bg-primary"> Đã thanh toán</span>&nbsp;' 
                . Html::img('/uploads/icons/smile.png', ['width'=>30]);
        else if($tienChuaThanhToan > 0 && $tienChuaThanhToan < $this->tongTien)
            $trangThaiLabel = '<span class="badge bg-info">Đã cọc</span>&nbsp;' 
                . Html::img('/uploads/icons/smile_1.png', ['width'=>30]);
        else if($tienChuaThanhToan == $this->tongTien)
            $trangThaiLabel = '<span class="badge bg-warning">Chưa thanh toán</span>&nbsp;'
                . Html::img('/uploads/icons/angry.png', ['width'=>30]);
       else if($tienChuaThanhToan  > $this->tongTien || $tienChuaThanhToan < 0)
            $trangThaiLabel = '<span class="badge bg-danger">Thừa tiền</span>&nbsp;'
                . Html::img('/uploads/icons/sad.png', ['width'=>30]);
        return $trangThaiLabel;
    }
    
    public function getNguoiTao(){
        return $this->hasOne(User::class, ['id' => 'nguoi_tao']);
    }
    
}
