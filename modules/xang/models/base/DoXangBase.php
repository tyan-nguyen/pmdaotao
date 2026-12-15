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
     * Kiểm tra phiếu đã được giáo viên/tài xế xác nhận chưa
     * @return bool
     */
    public function isDaXacNhan()
    {
        return $this->trang_thai_xac_nhan === self::TT_DA_XAC_NHAN;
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
     * Kiểm tra quyền sửa các trường ảnh hưởng tồn kho (Trụ xăng, Số lít)
     * @return bool
     */
    public function canEditKhoFields()
    {
        return $this->isNewRecord || !$this->isDaXacNhan() || self::isSuperadminUser();
    }

    /**
     * Kiểm tra quyền xóa phiếu đổ xăng
     * @return bool
     */
    public function canDelete()
    {
        return !$this->isDaXacNhan() || self::isSuperadminUser();
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            ['id_xe', 'validateLoaiNhienLieu'],
            [['id_cay_xang', 'so_lit'], 'validateQuyenSuaTruongKho'],
        ]);
    }

    /**
     * Khóa sửa Trụ xăng và Số lít đối với người dùng không phải Superadmin khi phiếu đã DA_XAC_NHAN
     */
    public function validateQuyenSuaTruongKho($attribute, $params)
    {
        if ($this->isNewRecord || self::isSuperadminUser()) {
            return;
        }

        if ($this->getOldAttribute('trang_thai_xac_nhan') !== self::TT_DA_XAC_NHAN) {
            return;
        }

        if ($attribute === 'id_cay_xang' && (int)$this->id_cay_xang !== (int)$this->getOldAttribute('id_cay_xang')) {
            $this->addError('id_cay_xang', 'Phiếu đã xác nhận: chỉ Superadmin mới có quyền thay đổi trụ xăng/dầu.');
        }

        if ($attribute === 'so_lit' && abs((float)$this->so_lit - (float)$this->getOldAttribute('so_lit')) > 0.0001) {
            $this->addError('so_lit', 'Phiếu đã xác nhận: chỉ Superadmin mới có quyền thay đổi số lít.');
        }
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

        // Bảo vệ tầng model: phiếu đã xác nhận thì user không phải Superadmin không được đổi Trụ xăng / Số lít
        if (!$insert && $this->getOldAttribute('trang_thai_xac_nhan') === self::TT_DA_XAC_NHAN && !self::isSuperadminUser()) {
            $this->id_cay_xang = $this->getOldAttribute('id_cay_xang');
            $this->so_lit = $this->getOldAttribute('so_lit');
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
            return;
        }

        // Cập nhật phiếu cũ: Xác định trạng thái, trụ xăng và số lít trước/sau khi lưu
        $trangThaiCu = array_key_exists('trang_thai_xac_nhan', $changedAttributes)
            ? $changedAttributes['trang_thai_xac_nhan']
            : $this->trang_thai_xac_nhan;
        $trangThaiMoi = $this->trang_thai_xac_nhan;

        $oldCayXangId = array_key_exists('id_cay_xang', $changedAttributes)
            ? (int)$changedAttributes['id_cay_xang']
            : (int)$this->id_cay_xang;
        $newCayXangId = (int)$this->id_cay_xang;

        $oldSoLit = array_key_exists('so_lit', $changedAttributes)
            ? (float)$changedAttributes['so_lit']
            : (float)$this->so_lit;
        $newSoLit = (float)$this->so_lit;

        // 1. Tài xế từ chối xác nhận (trước đó chưa từ chối) => Hoàn trả lại tồn kho của trụ/số lít cũ
        if ($trangThaiMoi === self::TT_KHONG_XAC_NHAN && $trangThaiCu !== self::TT_KHONG_XAC_NHAN) {
            $this->hoanTraTonKho($oldCayXangId, $oldSoLit);
        }
        // 2. Tài xế xác nhận lại sau khi từng từ chối => Trừ lại kho theo thông tin hiện tại
        elseif ($trangThaiMoi === self::TT_DA_XAC_NHAN && $trangThaiCu === self::TT_KHONG_XAC_NHAN) {
            $this->truTonKho();
        }
        // 3. Tài xế bấm xác nhận từ trạng thái Chờ xác nhận => Đồng bộ nếu có thay đổi kho + cập nhật ghi chú log "Đã ký nhận"
        elseif ($trangThaiMoi === self::TT_DA_XAC_NHAN && $trangThaiCu !== self::TT_DA_XAC_NHAN) {
            $this->dongBoTonKhoKhiCapNhat($oldCayXangId, $oldSoLit, $newCayXangId, $newSoLit, $changedAttributes);
            $this->capNhatLogKhiXacNhan();
        }
        // 4. Cập nhật phiếu đang hiệu lực (Chờ xác nhận hoặc Đã xác nhận): tự động bù tồn kho và nhật ký kho nếu thay đổi
        elseif ($trangThaiCu !== self::TT_KHONG_XAC_NHAN && $trangThaiMoi !== self::TT_KHONG_XAC_NHAN) {
            $this->dongBoTonKhoKhiCapNhat($oldCayXangId, $oldSoLit, $newCayXangId, $newSoLit, $changedAttributes);
        }
    }

    public function beforeDelete()
    {
        if (Yii::$app instanceof \yii\web\Application && !$this->canDelete()) {
            $this->addError('trang_thai_xac_nhan', 'Phiếu đã xác nhận: chỉ Superadmin mới có quyền xóa.');
            return false;
        }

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
     * Đồng bộ tồn kho và nhật ký kho khi cập nhật phiếu đang hiệu lực (đổi trụ xăng, đổi số lít hoặc thông tin liên quan)
     */
    protected function dongBoTonKhoKhiCapNhat($oldCayXangId, $oldSoLit, $newCayXangId, $newSoLit, array $changedAttributes = [])
    {
        $nguoiThaoTac = (Yii::$app->has('user') && !Yii::$app->user->isGuest)
            ? Yii::$app->user->id
            : $this->id_nhan_vien;

        // Trường hợp 1: Đổi trụ xăng/dầu
        if ($oldCayXangId !== $newCayXangId) {
            $oldLogs = NhatKyKhoXang::find()->where([
                'id_cay_xang' => $oldCayXangId,
                'loai_thao_tac' => NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG,
                'ma_chung_tu' => $this->ma_phieu,
            ])->all();

            if (!empty($oldLogs)) {
                $oldCayXang = CayXang::findOne($oldCayXangId);
                $newCayXang = CayXang::findOne($newCayXangId);
                $maTransfer = $this->ma_phieu . ' (CHUYỂN)';
                if (mb_strlen($maTransfer) > 50) {
                    $maTransfer = mb_substr($maTransfer, 0, 50);
                }

                // Đổi mã chứng từ log cũ ở trụ cũ để giữ lịch sử nhưng không cản truTonKho() nếu sau này chuyển lại
                NhatKyKhoXang::updateAll(
                    ['ma_chung_tu' => $maTransfer],
                    [
                        'id_cay_xang' => $oldCayXangId,
                        'loai_thao_tac' => NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG,
                        'ma_chung_tu' => $this->ma_phieu,
                    ]
                );

                if ($oldCayXang && $oldSoLit > 0) {
                    $soTonTruoc = (float)$oldCayXang->so_luong_ton;
                    $soTonSau = $soTonTruoc + $oldSoLit;
                    $oldCayXang->so_luong_ton = $soTonSau;
                    $oldCayXang->save(false);

                    $nhatKyHoan = new NhatKyKhoXang();
                    $nhatKyHoan->id_cay_xang = $oldCayXang->id;
                    $nhatKyHoan->loai_thao_tac = NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG;
                    $nhatKyHoan->thoi_gian_thuc_hien = date('Y-m-d H:i:s');
                    $nhatKyHoan->so_ton_truoc = $soTonTruoc;
                    $nhatKyHoan->so_lit_thay_doi = $oldSoLit;
                    $nhatKyHoan->so_ton_sau = $soTonSau;
                    $nhatKyHoan->ma_chung_tu = $maTransfer;
                    $nhatKyHoan->nguoi_thuc_hien = $nguoiThaoTac;
                    $nhatKyHoan->ghi_chu = 'Hoàn tồn kho do chuyển phiếu ' . $this->ma_phieu
                        . ($newCayXang ? ' sang ' . $newCayXang->ten_cay_xang : '');
                    $nhatKyHoan->save(false);
                }
            }

            $this->truTonKho();
            return;
        }

        // Trường hợp 2: Cùng trụ xăng nhưng thay đổi số lít => Tính chênh lệch và ghi nhật ký điều chỉnh
        $chenhLech = $newSoLit - $oldSoLit;
        if (abs($chenhLech) > 0.0001) {
            $existLog = NhatKyKhoXang::find()->where([
                'id_cay_xang' => $this->id_cay_xang,
                'loai_thao_tac' => NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG,
                'ma_chung_tu' => $this->ma_phieu,
            ])->exists();

            if (!$existLog) {
                $this->truTonKho();
                return;
            }

            $cayXang = CayXang::findOne($this->id_cay_xang);
            if ($cayXang) {
                $soTonTruoc = (float)$cayXang->so_luong_ton;
                $soTonSau = $soTonTruoc - $chenhLech;
                $cayXang->so_luong_ton = $soTonSau;
                $cayXang->save(false);

                $nhatKy = new NhatKyKhoXang();
                $nhatKy->id_cay_xang = $cayXang->id;
                $nhatKy->loai_thao_tac = NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG;
                $nhatKy->thoi_gian_thuc_hien = date('Y-m-d H:i:s');
                $nhatKy->so_ton_truoc = $soTonTruoc;
                $nhatKy->so_lit_thay_doi = -$chenhLech;
                $nhatKy->so_ton_sau = $soTonSau;
                $nhatKy->ma_chung_tu = $this->ma_phieu;
                $nhatKy->nguoi_thuc_hien = $nguoiThaoTac;
                $nhatKy->ghi_chu = sprintf(
                    'Điều chỉnh số lít phiếu %s xe %s (%s -> %s lít)%s',
                    $this->ma_phieu,
                    $this->xe ? $this->xe->bien_so_xe : '',
                    number_format($oldSoLit, 2),
                    number_format($newSoLit, 2),
                    $this->ghi_chu ? ' - ' . $this->ghi_chu : ''
                );
                $nhatKy->save(false);
            }
        }

        // Trường hợp 3: Chỉ thay đổi các trường không ảnh hưởng số lượng tồn kho (Xe, Thời gian, Ghi chú, Người đổ)
        if (
            array_key_exists('id_xe', $changedAttributes)
            || array_key_exists('ghi_chu', $changedAttributes)
            || array_key_exists('thoi_gian_thuc_hien', $changedAttributes)
        ) {
            $primaryLog = NhatKyKhoXang::find()->where([
                'id_cay_xang' => $this->id_cay_xang,
                'loai_thao_tac' => NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG,
                'ma_chung_tu' => $this->ma_phieu,
            ])->orderBy(['id' => SORT_ASC])->one();

            if ($primaryLog) {
                if ($this->trang_thai_xac_nhan === self::TT_DA_XAC_NHAN) {
                    $timeXn = $this->thoi_gian_xac_nhan ? date('d/m/Y H:i', strtotime($this->thoi_gian_xac_nhan)) : date('d/m/Y H:i');
                    $nguoiXn = $this->nhanVienXacNhan ? $this->nhanVienXacNhan->ho_ten : ($this->nhanVien ? $this->nhanVien->ho_ten : '');
                    $statusText = 'Đã ký nhận lúc ' . $timeXn . ($nguoiXn ? ' bởi ' . $nguoiXn : '');
                } else {
                    $statusText = 'Chờ tài xế ký nhận';
                }

                $primaryLog->thoi_gian_thuc_hien = $this->thoi_gian_thuc_hien ?: $primaryLog->thoi_gian_thuc_hien;
                $primaryLog->ghi_chu = 'Đổ xăng xe ' . ($this->xe ? $this->xe->bien_so_xe : '')
                    . ' (' . $statusText . ')'
                    . ($this->ghi_chu ? ' - ' . $this->ghi_chu : '');
                $primaryLog->save(false);
            }
        }
    }

    /**
     * Hoàn trả tồn kho cây xăng khi phiếu bị từ chối hoặc bị xóa
     * @param int|null $cayXangId
     * @param float|null $soLit
     * @return bool
     */
    public function hoanTraTonKho($cayXangId = null, $soLit = null)
    {
        $targetCayXangId = $cayXangId ?: $this->id_cay_xang;
        $targetSoLit = $soLit !== null ? (float)$soLit : (float)$this->so_lit;

        if ($targetSoLit <= 0 || empty($targetCayXangId)) {
            return false;
        }

        $conditions = [
            'id_cay_xang' => $targetCayXangId,
            'loai_thao_tac' => NhatKyKhoXang::THAO_TAC_XUAT_DO_XANG,
            'ma_chung_tu' => $this->ma_phieu,
        ];

        // Tìm log xuất kho đã trừ của phiếu này (bao gồm cả log điều chỉnh nếu có)
        if (NhatKyKhoXang::find()->where($conditions)->exists()) {
            $cayXang = CayXang::findOne($targetCayXangId);
            if ($cayXang) {
                $cayXang->so_luong_ton = (float)$cayXang->so_luong_ton + $targetSoLit;
                $cayXang->save(false);
            }
            NhatKyKhoXang::deleteAll($conditions);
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

