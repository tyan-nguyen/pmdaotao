<?php

namespace app\modules\hocvien\models\base;

use app\custom\CustomFunc;
use app\modules\banhang\models\HoaDon;
use Yii;

use app\modules\hocvien\models\KhoaHoc;
use app\modules\hocvien\models\HangDaoTao;
use app\modules\hocvien\models\NopHocPhi;
use app\modules\khoahoc\models\NhomHoc;
use app\modules\user\models\User;
use app\modules\hocvien\models\HocPhi;
use yii\db\Expression;
use app\modules\giaovien\models\GiaoVien;
use app\modules\hocvien\models\ThayDoiHocPhi;
use app\modules\daotao\models\GvHv;
use app\modules\hocvien\models\BaoLuu;
use app\modules\hocvien\models\DoiSatHach;
use app\modules\danhmuc\models\DmXa;
use app\modules\danhmuc\models\DmTinh;
use app\modules\hocvien\models\DmLienKet;
use app\modules\hocvien\models\DmNhanHoSoHo;
use app\modules\user\models\History;

/**
 * This is the model class for table "hv_hoc_vien".
 *
 * @property int $id
 * @property int|null $id_khoa_hoc
 * @property int|null $id_hoc_phi
 * @property string $ho_ten
 * @property string $so_dien_thoai
 * @property string|null $so_cccd
 * @property string|null $ngay_het_han_cccd
 * @property string $trang_thai
 * @property int|null $nguoi_tao
 * @property string|null $thoi_gian_tao
 * @property int|null $gioi_tinh
 * @property string|null $dia_chi
 * @property string|null $dia_chi_chi_tiet
 * @property int|null $id_xa
 * @property int|null $id_tinh
 * @property string|null $ngay_sinh
 * @property string|null $nguoi_lap_phieu
 * @property int|null $ma_so_phieu
 * @property int|null $so_lan_in_phieu
 * @property int $id_hang
 * @property string|null $check_hoc_phi
 * @property int|null $id_nhom
 * @property string|null $loai_dang_ky
 * @property string|null $noi_dang_ky
 * @property int|null $nguoi_duyet
 * @property string|null $trang_thai_duyet
 * @property string|null $ghi_chu
 * @property string|null $thoi_gian_hoan_thanh_ho_so
 * @property int|null $co_ho_so_thue
 * @property int|null $da_nhan_ao
 * @property string|null $size
 * @property string|null $ngay_nhan_ao
 * @property int|null $nguoi_giao_ao
 * @property int|null $da_nhan_tai_lieu
 * @property string|null $ngay_nhan_tai_lieu
 * @property int|null $nguoi_giao_tai_lieu
 * @property int|null $id_giao_vien
 * @property int|null $huy_ho_so
 * @property string|null $thoi_gian_huy_ho_so
 * @property string|null $ly_do_huy_ho_so
 * @property string|null $loai_ly_do
 * @property float|null $le_phi
 * @property int|null $da_nop_du
 * @property string|null $label
 * @property int|null $id_lien_ket
 * @property string|null $ngay_lien_ket
 * @property int|null $id_nguoi_nhap_lien_ket
 * @property int|null $id_nhan_ho_so_ho
 * @property int|null $id_nguoi_nhap_nhan_ho_so_ho
 * @property string|null $ngay_nhap_ho_so_ho
 * @property string|null $ngay_cap_cmnd
 * @property string|null $noi_cap_cmnd
 * @property string|null $so_gplx_da_co
 * @property string|null $hang_gplx_da_co
 * @property string|null $ngay_tt_gplx
 * @property string|null $ngay_cap_gplx
 * @property string|null $ngay_hh_gplx
 * @property string|null $don_vi_cap_gplx
 *
 * @property GdGvHv[] $gdGvHvs
 * @property HvHangDaoTao $hang
 * @property HvHocPhi $hocPhi
 * @property HvHocVienBaoLuu[] $hvHocVienBaoLuus
 * @property HvHocVienDoiSatHach[] $hvHocVienDoiSatHaches
 * @property HvHocVienThayDoiHocPhi[] $hvHocVienThayDoiHocPhis
 * @property HvNopHocPhi[] $hvNopHocPhis
 * @property HvKhoaHoc $khoaHoc
 * @property HvNhom $nhom
 */
class HocVienBase extends \app\models\HvHocVien
{
    const MODEL_ID = 'hocvien';

    const NOIDANGKY_CS1 = 'CS1';
    const NOIDANGKY_CS2 = 'CS2';

    const NOIDANGKY_CS3 = 'CS3';
    const NOIDANGKY_CS4 = 'CS4';
    const NOIDANGKY_CS5 = 'CS5';
    const NOIDANGKY_CS6 = 'CS6';
    const NOIDANGKY_CS7 = 'CS7';
    const NOIDANGKY_CS8 = 'CS8';
    const NOIDANGKY_CS9 = 'CS9';
    const NOIDANGKY_CS10 = 'CS10';
    const NOIDANGKY_CS11 = 'CS11';
    const NOIDANGKY_CS12 = 'CS12';

    const HUY_BATKHAKHANG = 'BATKHAKHANG';
    const HUY_KHACHQUAN = 'KHACHQUAN';
    const HUY_CHUQUAN = 'CHUQUAN';

    const LOAI_HOC_VIEN_XE_MAY = [7, 8, 9, 10]; // A và A1

    public $tongtiennop; //virtual attribute select when report
    //dành cho thay đổi hạng
    public $so_tien;
    public $thoi_gian_thay_doi;
    /**
     * danh muc nhom co so (tra vinh/ben tre)
     */
    public static function getNhomCoSo($val)
    {
        if (in_array($val, [
            self::NOIDANGKY_CS1,
            self::NOIDANGKY_CS2,
            self::NOIDANGKY_CS3,
            self::NOIDANGKY_CS4,
            self::NOIDANGKY_CS6,
            self::NOIDANGKY_CS7,
            self::NOIDANGKY_CS8,
            self::NOIDANGKY_CS11
        ])) {
            return 'TRAVINH';
        } else if (in_array($val, [
            self::NOIDANGKY_CS5,
            self::NOIDANGKY_CS9,
            self::NOIDANGKY_CS10,
            self::NOIDANGKY_CS12
        ])) {
            return 'BENTRE';
        } else {
            return '';
        }
    }
    /**
     * Danh muc noi dang ky
     * @return string[]
     */
    public static function getDmNoiDangKy()
    {
        return [
            self::NOIDANGKY_CS1 => 'CS1 - VP Nguyễn Trình',
            self::NOIDANGKY_CS2 => 'CS2 - TL Nguyễn Trình',
            self::NOIDANGKY_CS3 => 'CS3 - CN Càng Long',
            self::NOIDANGKY_CS4 => 'CS4 - CN Duyên Hải',
            self::NOIDANGKY_CS5 => 'CS5 - CN Chợ Lách',
            self::NOIDANGKY_CS6 => 'CS6 - CN Trà Cú',
            self::NOIDANGKY_CS7 => 'CS7 - CN Cầu Kè',
            self::NOIDANGKY_CS8 => 'CS8 - CN Tiểu Cần',
            self::NOIDANGKY_CS9 => 'CS9 - CN Mỏ Cày Nam',
            self::NOIDANGKY_CS10 => 'CS10 - CN Mỏ Cày Bắc',
            self::NOIDANGKY_CS11 => 'CS11 - CN Cầu Ngang',
            self::NOIDANGKY_CS12 => 'CS12 - CN Ba Tri',
        ];
    }
    /**
     * Danh muc noi dang ky short
     * @return string[]
     */
    public static function getDmNoiDangKyShort()
    {
        return [
            self::NOIDANGKY_CS1 => 'VP Nguyễn Trình',
            self::NOIDANGKY_CS2 => 'TL Nguyễn Trình',
            self::NOIDANGKY_CS3 => 'CN Càng Long',
            self::NOIDANGKY_CS4 => 'CN Duyên Hải',
            self::NOIDANGKY_CS5 => 'CN Chợ Lách',
            self::NOIDANGKY_CS6 => 'CN Trà Cú',
            self::NOIDANGKY_CS7 => 'CN Cầu Kè',
            self::NOIDANGKY_CS8 => 'CN Tiểu Cần',
            self::NOIDANGKY_CS9 => 'CN Mỏ Cày Nam',
            self::NOIDANGKY_CS10 => 'CN Mỏ Cày Bắc',
            self::NOIDANGKY_CS11 => 'CN Cầu Ngang',
            self::NOIDANGKY_CS12 => 'CN Ba Tri',
        ];
    }
    /**
     * Danh muc trang thai label
     * @param int $val
     * @return string
     */
    public function getLabelNoiDangKy($val = NULL)
    {
        if ($val == NULL) {
            $val = $this->noi_dang_ky;
        }
        switch ($val) {
            case self::NOIDANGKY_CS1:
                $label = "VP Nguyễn Trình";
                break;
            case self::NOIDANGKY_CS2:
                $label = "TL Nguyễn Trình";
                break;
            case self::NOIDANGKY_CS3:
                $label = "CN Càng Long";
                break;
            case self::NOIDANGKY_CS4:
                $label = "CN Duyên Hải";
                break;
            case self::NOIDANGKY_CS5:
                $label = "CN Chợ Lách";
                break;
            case self::NOIDANGKY_CS6:
                $label = "CN Trà Cú";
                break;
            case self::NOIDANGKY_CS7:
                $label = "CN Cầu Kè";
                break;
            case self::NOIDANGKY_CS8:
                $label = "CN Tiểu Cần";
                break;
            case self::NOIDANGKY_CS9:
                $label = "CN Mỏ Cày Nam";
                break;
            case self::NOIDANGKY_CS10:
                $label = "CN Mỏ Cày Bắc";
                break;
            case self::NOIDANGKY_CS11:
                $label = "CN Cầu Ngang";
                break;
            case self::NOIDANGKY_CS12:
                $label = "CN Ba Tri";
                break;
            default:
                $label = '';
        }
        return $label;
    }

    /**
     * Danh muc trang thai label
     * @param int $val
     * @return string
     */
    public static function getLabelNoiDangKyOther($val = NULL)
    {
        switch ($val) {
            case self::NOIDANGKY_CS1:
                $label = "VP Nguyễn Trình";
                break;
            case self::NOIDANGKY_CS2:
                $label = "TL Nguyễn Trình";
                break;
            case self::NOIDANGKY_CS3:
                $label = "CN Càng Long";
                break;
            case self::NOIDANGKY_CS4:
                $label = "CN Duyên Hải";
                break;
            case self::NOIDANGKY_CS5:
                $label = "CN Chợ Lách";
                break;
            case self::NOIDANGKY_CS6:
                $label = "CN Trà Cú";
                break;
            case self::NOIDANGKY_CS7:
                $label = "CN Cầu Kè";
                break;
            case self::NOIDANGKY_CS8:
                $label = "CN Tiểu Cần";
                break;
            case self::NOIDANGKY_CS9:
                $label = "CN Mỏ Cày Nam";
                break;
            case self::NOIDANGKY_CS10:
                $label = "CN Mỏ Cày Bắc";
                break;
            case self::NOIDANGKY_CS11:
                $label = "CN Cầu Ngang";
                break;
            case self::NOIDANGKY_CS12:
                $label = "CN Ba Tri";
                break;
            default:
                $label = '';
        }
        return $label;
    }

    /**
     * Danh muc trang thai label
     * @param int $val
     * @return string
     */
    public static function getLabelNoiDangKyBadge($val = NULL)
    {
        switch ($val) {
            case self::NOIDANGKY_CS1:
                $label = '<span class="badge bg-primary">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS2:
                $label = '<span class="badge bg-info">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS3:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS4:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS5:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS6:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS7:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS8:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS9:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS10:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS11:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            case self::NOIDANGKY_CS12:
                $label = '<span class="badge bg-warning">' . $val . '</span> ';
                break;
            default:
                $label = '';
        }
        return $label;
    }

    /**
     * Danh muc ly do huy ho so
     * @return string[]
     */
    public static function getDmLyDoHuy()
    {
        return [
            self::HUY_BATKHAKHANG => 'Bất khả kháng',
            self::HUY_KHACHQUAN => 'Khách quan',
            self::HUY_CHUQUAN => 'Chủ quan',
        ];
    }
    /**
     * Danh muc ly do huy ho so label
     * @return string[]
     */
    public static function getDmLyDoHuyLablel($val = NULL)
    {
        switch ($val) {
            case self::HUY_BATKHAKHANG:
                $label = 'Bất khả kháng';
                break;
            case self::HUY_KHACHQUAN:
                $label = 'Khách quan';
                break;
            case self::HUY_CHUQUAN:
                $label = 'Chủ quan';
                break;
            default:
                $label = '';
        }
        return $label;
    }
    /**
     * Lấy lệ phí theo lý do
     * @return string[]
     */
    public static function getLePhiHuyHoSo($lydo)
    {
        switch ($lydo) {
            case self::HUY_BATKHAKHANG:
                $lePhi = 0;
                break;
            case self::HUY_KHACHQUAN:
                $lePhi = 1000000;
                break;
            case self::HUY_CHUQUAN:
                $lePhi = 2000000;
                break;
            default:
                $lePhi = 0;
        }
        return $lePhi;
    }

    /**
     * Danh muc noi cap cccd
     * @return string[]
     */
    public static function getDmNoiCapCccd()
    {
        return [
            '00' => 'Cục QLHC',
            'other' => 'Khác/Không xác định'
        ];
    }
    /**
     * Danh muc noi cap cccd label
     * @return string[]
     */
    public static function getNoiCapCccdLablel($val = NULL)
    {
        switch ($val) {
            case '00':
                $label = 'Cục QLHC';
                break;
            case 'other':
                $label = 'Khác/Không xác định';
                break;
            default:
                $label = '';
        }
        return $label;
    }

    /**
     * Danh muc noi cap gplx
     * @return string[]
     */
    public static function getDmNoiCapGplx()
    {
        return [
            '84' => 'Trà Vinh',
            '86' => 'Vĩnh Long',
            '83' => 'Bến Tre',
            '00' => 'Tổng cục đường bộ Việt Nam',
            '99' => 'Cục Cảnh sát giao thông',
            '01' => 'Hà Nội',
            '02' => 'Hà Giang',
            '04' => 'Cao Bằng',
            '06' => 'Bắc Kạn',
            '08' => 'Tuyên Quang',
            '10' => 'Lào Cai',
            '11' => 'Điện Biên',
            '12' => 'Lai Châu',
            '14' => 'Sơn La',
            '15' => 'Yên Bái',
            '17' => 'Hoà Bình',
            '19' => 'Thái Nguyên',
            '20' => 'Lạng Sơn',
            '22' => 'Quảng Ninh',
            '24' => 'Bắc Giang',
            '25' => 'Phú Thọ',
            '26' => 'Vĩnh Phúc',
            '27' => 'Bắc Ninh',
            '30' => 'Hải Dương',
            '31' => 'Hải Phòng',
            '33' => 'Hưng Yên',
            '34' => 'Thái Bình',
            '35' => 'Hà Nam',
            '36' => 'Nam Định',
            '37' => 'Ninh Bình',
            '38' => 'Thanh Hóa',
            '40' => 'Nghệ An',
            '42' => 'Hà Tĩnh',
            '44' => 'Quảng Bình',
            '45' => 'Quảng Trị',
            '46' => 'Thừa Thiên Huế',
            '48' => 'Đà Nẵng',
            '49' => 'Quảng Nam',
            '51' => 'Quảng Ngãi',
            '52' => 'Bình Định',
            '54' => 'Phú Yên',
            '56' => 'Khánh Hoà',
            '58' => 'Ninh Thuận',
            '60' => 'Bình Thuận',
            '62' => 'Kon Tum',
            '64' => 'Gia Lai',
            '66' => 'Đắc Lắk',
            '67' => 'Đắk Nông',
            '68' => 'Lâm Đồng',
            '70' => 'Bình Phước',
            '72' => 'Tây Ninh',
            '74' => 'Bình Dương',
            '75' => 'Đồng Nai',
            '77' => 'Bà Rịa - Vũng Tàu',
            '79' => 'Hồ Chí Minh',
            '80' => 'Long An',
            '82' => 'Tiền Giang',
            '87' => 'Đồng Tháp',
            '89' => 'An Giang',
            '91' => 'Kiên Giang',
            '92' => 'Cần Thơ',
            '93' => 'Hậu Giang',
            '94' => 'Sóc Trăng',
            '95' => 'Bạc Liêu',
            '96' => 'Cà Mau',

        ];
    }

    /**
     * Danh muc noi cap gplx label
     * @param string|null $val
     * @return string
     */
    public static function getNoiCapGPLXLabel($val = NULL)
    {
        $list = self::getDmNoiCapGplx();
        return isset($list[$val]) ? $list[$val] : '';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            /*[['id_hang', 'ho_ten', 'so_cccd','id_hang'], 'required'],*/
            [['id_hang', 'ho_ten', 'noi_dang_ky', 'gioi_tinh', 'so_dien_thoai', 'ngay_sinh', 'so_cccd', 'id_xa', 'id_tinh'], 'required'],
            [['id_khoa_hoc', 'id_hoc_phi', 'nguoi_tao', 'gioi_tinh', 'id_hang', 'id_nhom', 'nguoi_duyet', 'ma_so_phieu', 'so_lan_in_phieu', 'co_ho_so_thue', 'da_nhan_ao', 'id_giao_vien', 'huy_ho_so', 'da_nhan_tai_lieu', 'da_nop_du', 'nguoi_giao_ao', 'nguoi_giao_tai_lieu', 'id_xa', 'id_tinh', 'id_lien_ket', 'id_nguoi_nhap_lien_ket', 'id_nhan_ho_so_ho', 'id_nguoi_nhap_nhan_ho_so_ho'], 'integer'],
            [['thoi_gian_tao', 'thoi_gian_hoan_thanh_ho_so', 'thoi_gian_huy_ho_so', 'ngay_sinh', 'ngay_het_han_cccd', 'ngay_nhan_ho_so_ho', 'ngay_cap_cmnd', 'ngay_tt_gplx', 'ngay_cap_gplx', 'ngay_hh_gplx'], 'safe'],
            [['ho_ten', 'so_dien_thoai', 'so_cccd', 'trang_thai', 'dia_chi', 'dia_chi_chi_tiet', 'trang_thai_duyet'], 'string', 'max' => 255],
            [['check_hoc_phi'], 'string', 'max' => 25],
            [['nguoi_lap_phieu'], 'string', 'max' => 55],
            [['noi_dang_ky', 'size'], 'string', 'max' => 50],
            [['loai_ly_do', 'label', 'noi_cap_cmnd', 'so_gplx_da_co'], 'string', 'max' => 20],
            [['hang_gplx_da_co', 'don_vi_cap_gplx'], 'string', 'max' => 10],
            [['loai_dang_ky'], 'string', 'max' => 15],
            [['tongtiennop', 'le_phi'], 'number'], //virtual attribute select when report
            [['id_khoa_hoc'], 'exist', 'skipOnError' => true, 'targetClass' => KhoaHoc::class, 'targetAttribute' => ['id_khoa_hoc' => 'id']],
            [['id_nhom'], 'exist', 'skipOnError' => true, 'targetClass' => NhomHoc::class, 'targetAttribute' => ['id_nhom' => 'id']],
            [['ghi_chu', 'ngay_nhan_ao', 'ngay_nhan_tai_lieu', 'ly_do_huy_ho_so', 'so_tien', 'thoi_gian_thay_doi', 'ngay_lien_ket'], 'safe'],
            [['da_nhan_tai_lieu'], 'required', 'requiredValue' => 1, 'message' => 'Bạn phải chọn đã nhận tài liệu', 'on' => 'nhantailieu'],
            [['ngay_nhan_tai_lieu'], 'required', 'on' => 'nhantailieu'],
            [['da_nhan_ao'], 'required', 'requiredValue' => 1, 'message' => 'Bạn phải chọn đã nhận áo', 'on' => 'nhanao'],
            [['size', 'ngay_nhan_ao'], 'required', 'on' => 'nhanao'],
            [['id_xa', 'id_tinh'], 'required', 'on' => ['chuanhoadiachi', 'nhaphosomoi']],
            [['ngay_sinh'], 'validateDu18Tuoi', 'skipOnEmpty' => true, 'on' => 'nhaphosomoi'],
            //[['id_giao_vien'], 'required', 'on'=>'phan-cong-giao-vien'], //on phan cong giao vien phu trach cho hoc vien
        ];
    }
    //validate ngày sinh đủ 18 tuổi chưa (check hạng A,A1)
    public function validateDu18Tuoi($attribute, $params)
    {
        if ($this->$attribute) {
            $birthDate = \DateTime::createFromFormat('d/m/Y', $this->$attribute);
            if ($birthDate) {
                $now = new \DateTime();
                $age = $now->diff($birthDate)->y;
                if ($birthDate->modify('+18 years') > $now) {
                    $this->addError($attribute, 'Học viên chưa đủ 18 tuổi tính đến thời điểm hiện tại.');
                }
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
            'id_khoa_hoc' => 'Khóa học',
            'id_hang' => 'Hạng đào tạo ',
            'id_hoc_phi' => 'Học phí',
            'ho_ten' => 'Họ tên',
            'ngay_sinh' => 'Ngày sinh',
            'so_dien_thoai' => 'Số điện thoại',
            'so_cccd' => 'Số Căn cước công dân',
            'gioi_tinh' => 'Giới tính',
            'dia_chi' => 'Địa chỉ',
            'dia_chi_chi_tiet' => 'Địa chỉ',
            'id_xa' => 'Xã/Phường',
            'id_tinh' => 'Tỉnh/Thành',
            'trang_thai' => 'Trạng thái',
            'nguoi_tao' => 'Người tạo',
            'thoi_gian_tao' => 'Thời gian tạo',
            'nguoi_lap_phieu' => 'Người lặp phiếu',
            'check_hoc_phi' => 'Học phí',
            'id_nhom' => 'Nhóm',
            'loai_dang_ky' => 'Loại hình đăng ký',
            'nguoi_duyet' => 'Người duyệt',
            'trang_thai_duyet' => 'Trạng thái duyệt',
            'ngay_het_han_cccd' => 'Ngày hết hạn CCCD',
            'noi_dang_ky' => 'Nơi đăng ký',
            'ma_so_phieu' => 'Mã số phiếu',
            'so_lan_in_phieu' => 'Số lần in phiếu',
            'ghi_chu' => 'Ghi chú',
            'thoi_gian_hoan_thanh_ho_so' => 'Thời gian hoàn thành hồ sơ',
            'co_ho_so_thue' => 'Có hồ sơ thuế',
            'da_nhan_ao' => 'Đã nhận áo',
            'size' => 'Size',
            'ngay_nhan_ao' => 'Ngày nhận áo',
            'nguoi_giao_ao' => 'Người giao áo',
            'da_nhan_tai_lieu' => 'Đã nhận tài liệu',
            'ngay_nhan_tai_lieu' => 'Ngày nhận tài liệu',
            'nguoi_giao_tai_lieu' => 'Người giao tài liệu',
            'id_giao_vien' => 'Giáo viên phụ trách',
            'huy_ho_so' => 'Hủy hồ sơ',
            'thoi_gian_huy_ho_so' => 'Thời gian hủy hồ sơ',
            'ly_do_huy_ho_so' => 'Lý do hủy',
            'loai_ly_do' => 'Loại lý do',
            'le_phi' => 'Lệ phí',
            'da_nop_du' => 'Đã nộp đủ',
            'label' => 'Gán Nhãn',
            'id_lien_ket' => 'Liên kết',
            'ngay_lien_ket' => 'Ngày liên kết',
            'id_nguoi_nhap_lien_ket' => 'Người nhập liên kết',
            'id_nhan_ho_so_ho' => 'Nhận HS hộ',
            'id_nguoi_nhap_nhan_ho_so_ho' => 'Người nhập nhận HS hộ',
            'ngay_nhap_ho_so_ho' => 'Ngày nhập HS hộ',
            'ngay_cap_cmnd' => 'Ngày cấp',
            'noi_cap_cmnd' => 'Nơi cấp',
            'so_gplx_da_co' => 'Số GPLX đã có',
            'hang_gplx_da_co' => 'Hạng GPLX đã có',
            'ngay_tt_gplx' => 'Ngày TT GPLX',
            'ngay_cap_gplx' => 'Ngày cấp GPLX',
            'ngay_hh_gplx' => 'Ngày Hết hạn GPLX',
            'don_vi_cap_gplx' => 'Đơn vị cấp GPLX',
        ];
    }

    /**
     * Gets query for [[HvHoSoHocViens]].
     *
     * @return \yii\db\ActiveQuery
     */


    /**
     * Gets query for [[HvNopHocPhis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHvNopHocPhis()
    {
        return $this->hasMany(NopHocPhi::class, ['id_hoc_vien' => 'id']);
    }
    /**
     * query first nop hoc phi >=50%
     * @return \yii\db\ActiveQuery
     */
    /* public function getHvNopHocPhi50()
    {
        return $this->hasOne(NopHocPhi::class, ['id_hoc_vien' => 'id'])->alias('hvhp')
            ->onCondition(new \yii\db\Expression('
                EXISTS (
                    SELECT 1 FROM hv_hoc_phi, hv_hoc_vien 
                    WHERE hv_hoc_phi.id = hv_hoc_vien.id_hoc_phi
                      AND hvhp.so_tien_con_lai <= hv_hoc_phi.hoc_phi/2
                )
            '));
    } */

    /**
     * Gets query for [[KhoaHoc]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNguoiGiaoAo()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_giao_ao']);
    }
    public function getNguoiGiaoTaiLieu()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_giao_tai_lieu']);
    }
    public function getKhoaHoc()
    {
        return $this->hasOne(KhoaHoc::class, ['id' => 'id_khoa_hoc']);
    }
    public function getHocPhi()
    {
        return $this->hasOne(HocPhi::class, ['id' => 'id_hoc_phi']);
    }
    public function getHangDaoTao()
    {
        return $this->hasOne(HangDaoTao::class, ['id' => 'id_hang']);
    }
    public function getGiaoVien()
    {
        return $this->hasOne(GiaoVien::class, ['id' => 'id_giao_vien']);
    }
    public function getGiaoVienDay()
    {
        return $this->hasMany(GvHv::class, ['id_hoc_vien' => 'id']);
    }
    public function getNhom()
    {
        return $this->hasOne(NhomHoc::class, ['id' => 'id_nhom']);
    }
    public function getXa()
    {
        return $this->hasOne(DmXa::class, ['id' => 'id_xa']);
    }
    public function getTinh()
    {
        return $this->hasOne(DmTinh::class, ['id' => 'id_tinh']);
    }
    public function getLienKet()
    {
        return $this->hasOne(DmLienKet::class, ['id' => 'id_lien_ket']);
    }
    public function getNhanHoSoHo()
    {
        return $this->hasOne(DmNhanHoSoHo::class, ['id' => 'id_nhan_ho_so_ho']);
    }
    public function getNgaySinh()
    {
        return CustomFunc::convertYMDToDMY($this->ngay_sinh);
    }
    public function getNgayHetHanCccd()
    {
        return CustomFunc::convertYMDToDMY($this->ngay_het_han_cccd);
    }
    /**
     * lấy địa chỉ động theo dia_chi_chi_tiet, id_xa va id_tinh
     */
    public function getDiaChiText()
    {
        if ($this->id_tinh != null && $this->id_xa != null) {
            return ($this->dia_chi_chi_tiet ? ($this->dia_chi_chi_tiet . ', ') : '') .
                ($this->xa ? ($this->xa->ten_xa_full . ', ') : '') .
                ($this->tinh ? $this->tinh->ten_tinh_full : '');
        } else {
            return '';
        }
    }
    /**
     * lấy địa chỉ, nếu có id_xa thì lấy diaChiText, hoac cu thi lay truong dia_chi
     */
    public function getDiaChi()
    {
        if ($this->id_xa) {
            return $this->diaChiText;
        } else {
            return $this->dia_chi;
        }
    }

    /**
     * lấy địa chỉ động theo id_xa va id_tinh
     */
    public function getDiaChiXaTinhText()
    {
        if ($this->id_tinh != null && $this->id_xa != null) {
            return ($this->xa ? ($this->xa->ten_xa_full . ', ') : '') .
                ($this->tinh ? $this->tinh->ten_tinh_full : '');
        } else {
            return '';
        }
    }

    public function getMaSoPhieu()
    {
        $hocVien = self::findOne($this->id);
        if ($hocVien && !empty($hocVien->ma_so_phieu) && $hocVien->ma_so_phieu != 0) {
            return $hocVien->ma_so_phieu;
        }

        $maxMaSoPhieu = self::find()->select('MAX(ma_so_phieu)')->scalar();
        $newMaSoPhieu = $maxMaSoPhieu ? $maxMaSoPhieu + 1 : 1;

        if ($hocVien) {
            $hocVien->ma_so_phieu = $newMaSoPhieu;
            $hocVien->save(false);
        }

        return $newMaSoPhieu;
    }

    /**
     * phần chỉnh sửa học phí - hạng đào tạo
     */
    //get học phí thực tế theo bảng thay đổi học phí, học phí thực tế = học phí ban đầu + sum tất cả thay đổi học phí của học viên
    public function getTienHocPhi()
    {
        if ($this->thayDoiHangs != null) {
            return $this->hocPhi->hoc_phi + $this->getThayDoiHangs()->sum('so_tien');
        } else {
            return $this->hocPhi->hoc_phi;
        }
    }
    //get học phí thực tế theo bảng thay đổi học phí tìm theo thời gian,
    //học phí thực tế = học phí ban đầu + sum tất cả thay đổi học phí trong khoảng thời gian của học viên (<= mốc thời gian)
    public function getTienHocPhiTheoThoiGian($endTime)
    {
        $thayDoiHangs = $this->getThayDoiHangs()->andWhere("thoi_gian_thay_doi <= '" . $endTime . "' ");
        // $thayDoiHangs = ThayDoiHocPhi::find()->where(['id_hoc_vien'=>$this->id])->andWhere("thoi _gian_tao >= '".$endTime."' ");
        if ($thayDoiHangs != null) {
            return $this->hocPhi->hoc_phi + $thayDoiHangs->sum('so_tien');
        } else {
            return $this->hocPhi->hoc_phi;
        }
    }
    //get list thay doi
    public function getThayDoiHangs()
    {
        return $this->hasMany(ThayDoiHocPhi::class, ['id_hoc_vien' => 'id']);
    }
    //get list bao luu
    public function getBaoLuus()
    {
        return $this->hasMany(BaoLuu::class, ['id_hoc_vien' => 'id']);
    }
    //get list bao luu
    public function getDoiNgaySatHachs()
    {
        return $this->hasMany(DoiSatHach::class, ['id_hoc_vien' => 'id']);
    }
    /**
     * kết thúc phần chỉnh sửa học phí - hạng đào tạo
     */

    //lấy ngày hoàn thành hồ sơ, query lấy ngày nộp tiền 50% hoặc 100% đầu tiên
    public function getNgayHoanThanhHoSo()
    {
        $nopTien = NopHocPhi::find()->alias('t2')
            ->joinWith(['hocVien as hv', 'hocVien.hocPhi as hp'])
            ->where(['id_hoc_vien' => $this->id])
            ->andWhere('t2.so_tien_con_lai <= hp.hoc_phi/2')->one(); //còn lại <= 50% học phí là ok
        return $nopTien == null ? '' : CustomFunc::convertYMDHISToDMY($nopTien->thoi_gian_tao);
    }
    public function getNguoiTao()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_tao']);
    }
    public function getNguoiLienKet()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_lien_ket']);
    }
    public function getNguoiNhapNhanHoSoHo()
    {
        return $this->hasOne(User::class, ['id' => 'id_nguoi_nhap_nhan_ho_so_ho']);
    }
    public function getTienDaNop()
    { //bao gom tong so tien nop am + duong
        return NopHocPhi::find()->where(['id_hoc_vien' => $this->id])->sum('so_tien_nop');
    }
    public function getTienDaNopDuong()
    { //bao gom tong so tien nop > 0
        return NopHocPhi::find()->where(['id_hoc_vien' => $this->id])->andWhere('so_tien_nop > 0')->sum('so_tien_nop');
    }
    public function getTienDaNopDuongTM()
    { //bao gom tong so tien nop > 0
        return NopHocPhi::find()->where(['id_hoc_vien' => $this->id, 'hinh_thuc_thanh_toan' => 'TM'])->andWhere('so_tien_nop > 0')->sum('so_tien_nop');
    }
    public function getTienDaNopDuongCK()
    { //bao gom tong so tien nop > 0
        return NopHocPhi::find()->where(['id_hoc_vien' => $this->id, 'hinh_thuc_thanh_toan' => 'CK'])->andWhere('so_tien_nop > 0')->sum('so_tien_nop');
    }
    public function getTienDaNopAm()
    { //bao gom tong so tien nop > 0
        return NopHocPhi::find()->where(['id_hoc_vien' => $this->id])->andWhere('so_tien_nop < 0')->sum('so_tien_nop');
    }
    public function getTienChietKhau()
    { //bao gom tong so tien da chiet khau
        return NopHocPhi::find()->where(['id_hoc_vien' => $this->id])->sum('chiet_khau');
    }
    public function getTienDaThanhToan()
    { //bao gom so tien nop va chiet khau
        $tt = NopHocPhi::find()->where(['id_hoc_vien' => $this->id])->sum('so_tien_nop');
        $ck = NopHocPhi::find()->where(['id_hoc_vien' => $this->id])->sum('chiet_khau');
        return $tt + $ck;
    }
    /**
     * tính tiền chưa thanh toán toàn thời gian
     * @return number
     */
    public function getTienChuaThanhToan()
    { //chua thanh toan hoc phi - so tien nop - chiet khau
        $tt = NopHocPhi::find()->where(['id_hoc_vien' => $this->id])->sum('so_tien_nop');
        $ck = NopHocPhi::find()->where(['id_hoc_vien' => $this->id])->sum('chiet_khau');
        //return $this->hocPhi->hoc_phi - $tt - $ck;
        return $this->tienHocPhi - $tt - $ck;
    }

    /**
     * Tính tiền học phí chưa thanh toán từ lúc đầu tới mốc thời gian
     * chua thanh toan hoc phi - so tien nop - chiet khau (tinh tu dau toi moc thoi gian)
     * datime: $endtime Y-m-d H:i:s
     * @return number
     */
    public function getTienChuaThanhToanByEndTime($endtime)
    {
        $tt = NopHocPhi::find()
            /* ->andFilterWhere(['<=', 'thoi_gian_tao', new Expression("STR_TO_DATE('".$endtime."','%Y-%m-%d %H:%i:%s')")]) */

            ->where(['id_hoc_vien' => $this->id]);

        //->andFilterWhere(['<=', 'thoi_gian_tao', $endtime])
        if ($endtime != NULL) {
            $tt = $tt->andWhere("thoi_gian_tao <= '" . $endtime . "'");
        }
        $tt = $tt->sum('so_tien_nop');
        $ck = NopHocPhi::find()
            /* ->andFilterWhere(['<=', 'thoi_gian_tao', new Expression("STR_TO_DATE('".$endtime."','%Y-%m-%d %H:%i:%s')")]) */

            ->where(['id_hoc_vien' => $this->id]);
        //  ->andFilterWhere(['<=', 'thoi_gian_tao', $endtime])
        if ($endtime != NULL) {
            $ck = $ck->andWhere("thoi_gian_tao <= '" . $endtime . "'");
        }
        $ck = $ck->sum('chiet_khau');
        //return $this->hocPhi->hoc_phi - $tt - $ck;

        $tienHocPhi = $this->tienHocPhi;
        if ($endtime != NULL) {
            $tienHocPhi = $this->getTienHocPhiTheoThoiGian($endtime);
        }
        return $tienHocPhi - $tt - $ck;
    }

    /**
     * check hạng A, A1, chưa có thu hộ thì true, ngược lại đã có thì false
     */
    public function checkThuHo()
    {
        $hp = NopHocPhi::find()->where(['id_hoc_vien' => $this->id, 'co_thu_ho' => 1])->one();
        if ($hp != null)
            return false;
        else
            return true;
    }
    /**
     * check hạng A, A1, chưa có thu hộ thì true, ngược lại đã có thì false
     */
    public function tongTienThuHo()
    {
        return NopHocPhi::find()->where(['id_hoc_vien' => $this->id, 'co_thu_ho' => 1])->sum('so_tien_thu_ho');
    }

    /**
     * {@inheritdoc}
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        History::addHistoryHocVien($this::MODEL_ID, $changedAttributes, $this, $insert);
    }

    //get số lần đóng tiền lệ phí
    public function getMuaHangs()
    {
        $listMuaHang = null;
        //search in ban hang
        $banHangs = HoaDon::find()->where(['loai_khach_hang' => HoaDon::LOAI_HOCVIEN])
            ->andWhere('id_khach_hang =:id_hoc_vien', [':id_hoc_vien' => $this->id])
            ->andWhere('trang_thai =:trang_thai', [':trang_thai' => HoaDon::TRANGTHAI_DA_TT])
            //->andWhere('loai_hang_hoa =:id_loai', [':id_loai' => 11])
            ->andWhere(['<>', 'loai_hang_hoa', 11]) //11 là thu hộ lệ phí
            ->all();
        foreach ($banHangs as $banHang) {
            $user = User::findOne($banHang->nguoi_tao);
            $listMuaHang[] = [
                'type' => $banHang->loaiHangHoa->ten_loai_hang_hoa,
                'id' => $banHang->id,
                'so_tien' => $banHang->tongTien,
                'hinh_thuc' => $banHang->hinh_thuc_thanh_toan,
                'ghi_chu' => $banHang->ghi_chu,
                'thoi_gian' => CustomFunc::convertYMDHISToDMYHI($banHang->ngay_xuat),
                'nguoi_thu' => $user->shortName,
            ];
        }
        return $listMuaHang;
    }

    /**
     * Gets query for [[HocVienGplxs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHocVienGplxs()
    {
        return $this->hasMany(\app\modules\hocvien\models\HocVienGplx::class, ['id_hoc_vien' => 'id'])->orderBy(['stt' => SORT_ASC, 'id' => SORT_ASC]);
    }
}
