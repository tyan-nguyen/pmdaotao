<?php

namespace app\modules\xang\models\base;

use Yii;
use app\models\PtxXeDoXang;
use app\models\PtxXe;
use app\modules\xang\models\CayXang;
use app\modules\xang\models\NhatKyKhoXang;
use app\modules\user\models\User;
use app\custom\CustomFunc;

/**
 * Base model for DoXang
 */
class DoXangBase extends PtxXeDoXang
{
    const TT_DA_XAC_NHAN = 'DA_XAC_NHAN';
    const TT_KHONG_XAC_NHAN = 'KHONG_XAC_NHAN';

    /**
     * Danh mục trạng thái xác nhận
     */
    public static function getDmTrangThaiXacNhan()
    {
        return [
            self::TT_DA_XAC_NHAN => 'Đã xác nhận',
            self::TT_KHONG_XAC_NHAN => 'Không xác nhận',
        ];
    }

    /**
     * Label trạng thái xác nhận
     */
    public static function getTrangThaiLabel($val)
    {
        if ($val === self::TT_DA_XAC_NHAN) {
            return 'Đã xác nhận';
        } elseif ($val === self::TT_KHONG_XAC_NHAN) {
            return 'Không xác nhận';
        }
        return 'Chờ xác nhận';
    }

    /**
     * Badge HTML trạng thái xác nhận
     */
    public static function getTrangThaiBadge($val)
    {
        if ($val === self::TT_DA_XAC_NHAN) {
            return '<span class="badge bg-success"><i class="fa fa-check me-1"></i>Đã xác nhận</span>';
        } elseif ($val === self::TT_KHONG_XAC_NHAN) {
            return '<span class="badge bg-danger"><i class="fa fa-times me-1"></i>Không xác nhận</span>';
        }
        return '<span class="badge bg-warning text-dark"><i class="fa fa-clock-o me-1"></i>Chờ xác nhận</span>';
    }

    /**
     * Định dạng hiển thị số lít (2 chữ số thập phân)
     * @return string
     */
    public function getSoLitFormat()
    {
        return $this->so_lit !== null ? number_format((float)$this->so_lit, 2) . ' lít' : '';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            ['id_xe', 'validateLoaiNhienLieu'],
        ]);
    }

    /**
     * Kiểm tra loại nhiên liệu của xe và cây xăng:
     * Nếu xe có thông tin loai_nhien_lieu thì phải trùng khớp với loai_nhien_lieu của cây xăng được chọn.
     */
    public function validateLoaiNhienLieu($attribute, $params)
    {
        if ($this->id_xe && $this->id_cay_xang) {
            $xe = PtxXe::findOne($this->id_xe);
            $cayXang = CayXang::findOne($this->id_cay_xang);

            if ($xe && !empty($xe->loai_nhien_lieu) && $cayXang && !empty($cayXang->loai_nhien_lieu)) {
                if ($xe->loai_nhien_lieu !== $cayXang->loai_nhien_lieu) {
                    $tenNlXe = $xe->loai_nhien_lieu === 'DAU' ? 'Dầu (DO)' : 'Xăng';
                    $tenNlCayXang = $cayXang->loai_nhien_lieu === 'DAU' ? 'Dầu (DO)' : 'Xăng';
                    $this->addError(
                        'id_xe',
                        "Không thể lưu: Xe [{$xe->bien_so_xe}] sử dụng nhiên liệu [{$tenNlXe}], không khớp với cây xăng [{$cayXang->ten_cay_xang}] cung cấp [{$tenNlCayXang}]!"
                    );
                }
            }
        }
    }

    /**
     * Tạo mã phiếu theo quy tắc PXD<2 số cuối năm><so_phieu padding 0 đủ tối thiểu 4 ký tự>
     * Ví dụ: năm 2026, số phiếu 1 => PXD260001; số phiếu 10 => PXD260010; số phiếu 111 => PXD260111
     * @param int $nam
     * @param int $soPhieu
     * @return string
     */
    public static function taoMaPhieu($nam, $soPhieu)
    {
        $nam2So = substr((string)$nam, -2);
        return sprintf('PXD%02d%04d', (int)$nam2So, (int)$soPhieu);
    }

    public function beforeSave($insert)
    {
        // Chuyển đổi định dạng thời gian thực hiện nếu người dùng nhập dạng dd/mm/yyyy HH:ii
        if (!empty($this->thoi_gian_thuc_hien) && strpos($this->thoi_gian_thuc_hien, '/') !== false) {
            $this->thoi_gian_thuc_hien = CustomFunc::convertDMYHISToYMDHIS($this->thoi_gian_thuc_hien);
        }

        if ($this->isNewRecord) {
            $this->thoi_gian_tao = date('Y-m-d H:i:s');
            if (Yii::$app->user && !Yii::$app->user->isGuest) {
                $this->nguoi_tao = Yii::$app->user->id;
            }
        }

        // Tự động xác định năm nếu chưa có
        if (empty($this->nam)) {
            $this->nam = !empty($this->thoi_gian_thuc_hien) 
                ? (int)date('Y', strtotime($this->thoi_gian_thuc_hien)) 
                : (int)date('Y');
        }

        // Tự động sinh số phiếu nếu chưa có (khi tạo mới hoặc so_phieu = 0)
        if (empty($this->so_phieu)) {
            $maxSoPhieu = (int)self::find()->where(['nam' => $this->nam])->max('so_phieu');
            $this->so_phieu = $maxSoPhieu + 1;
        }

        // Tự động tạo mã phiếu nếu chưa có
        if (empty($this->ma_phieu)) {
            $this->ma_phieu = self::taoMaPhieu($this->nam, $this->so_phieu);
        }

        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            // PHƯƠNG ÁN 1: Lập phiếu mới (xăng đã bơm vào xe) => Trừ tồn kho bồn ngay theo thời gian thực
            if ($this->trang_thai_xac_nhan !== self::TT_KHONG_XAC_NHAN) {
                $this->truTonKho();
            }
        } else {
            // Cập nhật phiếu cũ: Kiểm tra thay đổi trạng thái xác nhận
            $trangThaiCu = array_key_exists('trang_thai_xac_nhan', $changedAttributes) 
                ? $changedAttributes['trang_thai_xac_nhan'] 
                : $this->trang_thai_xac_nhan;
            $trangThaiMoi = $this->trang_thai_xac_nhan;

            // 1. Tài xế từ chối xác nhận (trước đó chưa từ chối) => Hoàn trả lại tồn kho
            if ($trangThaiMoi === self::TT_KHONG_XAC_NHAN && $trangThaiCu !== self::TT_KHONG_XAC_NHAN) {
                $this->hoanTraTonKho();
            }
            // 2. Tài xế xác nhận lại sau khi từng từ chối => Trừ lại kho
            elseif ($trangThaiMoi === self::TT_DA_XAC_NHAN && $trangThaiCu === self::TT_KHONG_XAC_NHAN) {
                $this->truTonKho();
            }
            // 3. Tài xế bấm xác nhận từ trạng thái Chờ xác nhận => Cập nhật ghi chú log "Đã ký nhận" (kho đã trừ từ lúc bơm)
            elseif ($trangThaiMoi === self::TT_DA_XAC_NHAN && $trangThaiCu !== self::TT_DA_XAC_NHAN) {
                $this->capNhatLogKhiXacNhan();
            }
        }
    }

    public function beforeDelete()
    {
        // Khi xóa phiếu đổ xăng: Nếu phiếu chưa bị từ chối (tức là đã trừ kho) thì hoàn trả lại kho
        if ($this->trang_thai_xac_nhan !== self::TT_KHONG_XAC_NHAN) {
            $this->hoanTraTonKho();
        }

        return parent::beforeDelete();
    }

    /**
     * Trừ tồn kho cây xăng khi phiếu được lập (xăng đã bơm) hoặc khi xác nhận lại
     */
    public function truTonKho()
    {
        if (empty($this->so_lit) || empty($this->id_cay_xang)) {
            return false;
        }

        // Tránh trừ trùng nếu đã có log xuất kho của phiếu này
        $existLog = NhatKyKhoXang::find()->where([
            'id_cay_xang' => $this->id_cay_xang,
            'loai_thao_tac' => NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG,
            'ma_chung_tu' => $this->ma_phieu,
        ])->exists();

        if ($existLog) {
            return false;
        }

        $cayXang = CayXang::findOne($this->id_cay_xang);
        if (!$cayXang) {
            return false;
        }

        $soTonTruoc = (float)$cayXang->so_luong_ton;
        $soLitXuat = (float)$this->so_lit;
        $soTonSau = $soTonTruoc - $soLitXuat;

        $cayXang->so_luong_ton = $soTonSau;
        $cayXang->save(false);

        $nhatKy = new NhatKyKhoXang();
        $nhatKy->id_cay_xang = $cayXang->id;
        $nhatKy->loai_thao_tac = NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG;
        $nhatKy->thoi_gian_thuc_hien = $this->thoi_gian_thuc_hien ?: date('Y-m-d H:i:s');
        $nhatKy->so_ton_truoc = $soTonTruoc;
        $nhatKy->so_lit_thay_doi = -$soLitXuat;
        $nhatKy->so_ton_sau = $soTonSau;
        $nhatKy->ma_chung_tu = $this->ma_phieu;
        $nhatKy->nguoi_thuc_hien = $this->id_nhan_vien;
        $statusText = $this->trang_thai_xac_nhan === self::TT_DA_XAC_NHAN ? 'Đã ký nhận' : 'Chờ tài xế ký nhận';
        $nhatKy->ghi_chu = 'Đổ xăng xe ' . ($this->xe ? $this->xe->bien_so_xe : '') . ' (' . $statusText . ')' . ($this->ghi_chu ? ' - ' . $this->ghi_chu : '');
        return $nhatKy->save(false);
    }

    /**
     * Cập nhật ghi chú và người thực hiện trong nhật ký kho khi tài xế ký nhận
     */
    public function capNhatLogKhiXacNhan()
    {
        $log = NhatKyKhoXang::find()->where([
            'id_cay_xang' => $this->id_cay_xang,
            'loai_thao_tac' => NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG,
            'ma_chung_tu' => $this->ma_phieu,
        ])->orderBy(['id' => SORT_DESC])->one();

        if ($log) {
            $timeXn = $this->thoi_gian_xac_nhan ? date('d/m/Y H:i', strtotime($this->thoi_gian_xac_nhan)) : date('d/m/Y H:i');
            $nguoiXn = $this->nhanVienXacNhan ? $this->nhanVienXacNhan->ho_ten : ($this->nhanVien ? $this->nhanVien->ho_ten : '');
            $log->ghi_chu = 'Đổ xăng xe ' . ($this->xe ? $this->xe->bien_so_xe : '') . ' (Đã ký nhận lúc ' . $timeXn . ($nguoiXn ? ' bởi ' . $nguoiXn : '') . ')' . ($this->ghi_chu ? ' - ' . $this->ghi_chu : '');
            if ($this->id_nhan_vien_xac_nhan) {
                $log->nguoi_thuc_hien = $this->id_nhan_vien_xac_nhan;
            }
            $log->save(false);
        } else {
            // Nếu vì lý do nào đó chưa có log xuất thì tạo mới
            $this->truTonKho();
        }
    }

    /**
     * Hoàn trả tồn kho cây xăng khi phiếu bị từ chối hoặc bị xóa
     */
    public function hoanTraTonKho()
    {
        if (empty($this->so_lit) || empty($this->id_cay_xang)) {
            return false;
        }

        // Tìm log xuất kho đã trừ của phiếu này
        $log = NhatKyKhoXang::find()->where([
            'id_cay_xang' => $this->id_cay_xang,
            'loai_thao_tac' => NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG,
            'ma_chung_tu' => $this->ma_phieu,
        ])->orderBy(['id' => SORT_DESC])->one();

        if ($log) {
            $cayXang = CayXang::findOne($this->id_cay_xang);
            if ($cayXang) {
                $cayXang->so_luong_ton = (float)$cayXang->so_luong_ton + (float)$this->so_lit;
                $cayXang->save(false);
            }
            $log->delete();
            return true;
        }

        return false;
    }

    /**
     * Gets query for [[CayXang]].
     */
    public function getCayXang()
    {
        return $this->hasOne(CayXang::class, ['id' => 'id_cay_xang']);
    }

    /**
     * Gets query for [[Xe]].
     */
    public function getXe()
    {
        return $this->hasOne(PtxXe::class, ['id' => 'id_xe']);
    }

    /**
     * Gets query for [[NhanVien]] (tài xế).
     */
    public function getNhanVien()
    {
        return $this->hasOne(User::class, ['id' => 'id_nhan_vien']);
    }

    /**
     * Gets query for [[NguoiTruc]].
     */
    public function getNguoiTruc()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_truc']);
    }

    /**
     * Gets query for [[NhanVienXacNhan]].
     */
    public function getNhanVienXacNhan()
    {
        return $this->hasOne(User::class, ['id' => 'id_nhan_vien_xac_nhan']);
    }

    /**
     * Gets query for [[NguoiTao]].
     */
    public function getNguoiTao()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_tao']);
    }
}

