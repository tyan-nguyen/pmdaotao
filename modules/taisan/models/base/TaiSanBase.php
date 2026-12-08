<?php

namespace app\modules\taisan\models\base;

use app\custom\CustomFunc;
use app\models\CpTaiSan;
use app\modules\nhanvien\models\NhanVien;
use app\modules\nhanvien\models\PhongBan;
use app\modules\taisan\models\DanhMucTaiSan;
use app\modules\taisan\models\DmDonVi;
use app\modules\taisan\models\LoaiTaiSan;
use app\modules\taisan\models\TaiSan;
use app\modules\taisan\models\TaiSanChiTiet;
use app\modules\taisan\models\ViTri;
use app\modules\thuexe\models\Xe;
use app\modules\user\models\History;
use yii\helpers\ArrayHelper;
use Yii;

class TaiSanBase extends CpTaiSan
{
    const MODEL_ID = 'taisan';
    const QR_FOLDER = '/uploads/qrtaisan/';

    const NGUON_PTX_XE = 'PTX_XE';

    const TT_MOI = 'MOI';
    const TT_DANG_SU_DUNG = 'DANG_SU_DUNG';
    const TT_HONG = 'HONG';
    const TT_THANH_LY = 'THANH_LY';

    /**
     * Danh mục trạng thái tài sản mặc định
     * @return array
     */
    public static function getDmTrangThai()
    {
        return [
            self::TT_MOI => 'Mới',
            self::TT_DANG_SU_DUNG => 'Đang sử dụng',
            self::TT_HONG => 'Đã hỏng',
            self::TT_THANH_LY => 'Đã thanh lý',
        ];
    }

    /**
     * Lấy tên hiển thị trạng thái tài sản
     * @param string|null $val
     * @return string
     */
    public static function getTrangThaiLabel($val)
    {
        $list = self::getDmTrangThai();
        return $list[$val] ?? (string)$val;
    }

    /**
     * Lấy badge HTML cho trạng thái tài sản
     * @param string|null $val
     * @return string
     */
    public static function getTrangThaiBadge($val)
    {
        if (empty($val)) {
            return '';
        }
        $badges = [
            self::TT_MOI => '<span class="badge bg-info">Mới</span>',
            self::TT_DANG_SU_DUNG => '<span class="badge bg-success">Đang sử dụng</span>',
            self::TT_HONG => '<span class="badge bg-warning text-dark">Đã hỏng</span>',
            self::TT_THANH_LY => '<span class="badge bg-secondary">Đã thanh lý</span>',
        ];
        return $badges[$val] ?? '<span class="badge bg-light text-dark border">' . htmlspecialchars((string)$val) . '</span>';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parent_id', 'nguon_du_lieu', 'ref_id', 'loai_tai_san_id', 'danh_muc_id', 'model', 'serial', 'so_tien', 'nha_cung_cap_id', 'so_hoa_don', 'so_hop_dong', 'ngay_mua', 'thoi_han_bao_hanh', 'ghi_chu_bao_hanh', 'vi_tri_id', 'toa_do', 'phong_ban_id', 'nguoi_chiu_trach_nhiem_id', 'muc_dich_su_dung', 'ngay_dua_vao_su_dung', 'trang_thai', 'ghi_chu'], 'default', 'value' => null],
            [['ma_tai_san', 'ten_tai_san'], 'required'],
            [['ma_tai_san', 'ten_tai_san', 'toa_do'], 'trim'],
            [[
                'parent_id',
                'ref_id',
                'loai_tai_san_id',
                'danh_muc_id',
                'nha_cung_cap_id',
                'vi_tri_id',
                'phong_ban_id',
                'nguoi_chiu_trach_nhiem_id',
                'nguoi_tao'
            ], 'integer'],
            [['so_tien'], 'number'],
            [['ngay_mua', 'thoi_han_bao_hanh', 'ngay_dua_vao_su_dung', 'thoi_gian_tao'], 'safe'],
            [['ghi_chu_bao_hanh', 'muc_dich_su_dung', 'ghi_chu'], 'string'],
            [['ma_tai_san', 'autoid', 'toa_do'], 'string', 'max' => 100],
            [['ten_tai_san', 'model', 'serial'], 'string', 'max' => 255],
            [['so_hoa_don', 'so_hop_dong'], 'string', 'max' => 200],
            [['nguon_du_lieu', 'trang_thai'], 'string', 'max' => 50],
            [['ma_tai_san'], 'unique', 'message' => 'Mã tài sản "{value}" đã tồn tại trong hệ thống.'],
            [['autoid'], 'unique'],
            [['nguon_du_lieu', 'ref_id'], 'unique', 'targetAttribute' => ['nguon_du_lieu', 'ref_id']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => TaiSan::class, 'targetAttribute' => ['parent_id' => 'id']],
            [['parent_id'], 'validateParentId'],
            [['loai_tai_san_id'], 'exist', 'skipOnError' => true, 'targetClass' => LoaiTaiSan::class, 'targetAttribute' => ['loai_tai_san_id' => 'id']],
            [['danh_muc_id'], 'exist', 'skipOnError' => true, 'targetClass' => DanhMucTaiSan::class, 'targetAttribute' => ['danh_muc_id' => 'id']],
            [['nha_cung_cap_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmDonVi::class, 'targetAttribute' => ['nha_cung_cap_id' => 'id']],
            [['vi_tri_id'], 'exist', 'skipOnError' => true, 'targetClass' => ViTri::class, 'targetAttribute' => ['vi_tri_id' => 'id']],
            [['phong_ban_id'], 'exist', 'skipOnError' => true, 'targetClass' => PhongBan::class, 'targetAttribute' => ['phong_ban_id' => 'id']],
            [['nguoi_chiu_trach_nhiem_id'], 'exist', 'skipOnError' => true, 'targetClass' => NhanVien::class, 'targetAttribute' => ['nguoi_chiu_trach_nhiem_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'parent_id' => 'Thuộc tài sản chính',
            'nguon_du_lieu' => 'Nguồn dữ liệu',
            'ref_id' => 'ID tham chiếu',
            'autoid' => 'Code',
            'ma_tai_san' => 'Mã tài sản',
            'ten_tai_san' => 'Tên tài sản',
            'loai_tai_san_id' => 'Loại tài sản',
            'danh_muc_id' => 'Danh mục',
            'model' => 'Model',
            'serial' => 'Số serial',
            'so_tien' => 'Số tiền',
            'nha_cung_cap_id' => 'Nhà cung cấp',
            'so_hoa_don' => 'Số hóa đơn',
            'so_hop_dong' => 'Số hợp đồng',
            'ngay_mua' => 'Ngày mua',
            'thoi_han_bao_hanh' => 'Thời hạn bảo hành',
            'ghi_chu_bao_hanh' => 'Ghi chú bảo hành',
            'vi_tri_id' => 'Vị trí',
            'toa_do' => 'Tọa độ bản đồ',
            'phong_ban_id' => 'Phòng ban',
            'nguoi_chiu_trach_nhiem_id' => 'Người chịu trách nhiệm',
            'muc_dich_su_dung' => 'Mục đích sử dụng',
            'ngay_dua_vao_su_dung' => 'Ngày đưa vào sử dụng',
            'trang_thai' => 'Trạng thái',
            'ghi_chu' => 'Ghi chú',
            'thoi_gian_tao' => 'Thời gian tạo',
            'nguoi_tao' => 'Người tạo',
        ];
    }

    public static function generateCode()
    {
        $autoid = null;
        do {
            /*  $autoid = 'TS'
                . date('YmdHis')
                . rand(100, 999); */
            $autoid = 'Ts' . \Yii::$app->security->generateRandomString(8);
        } while (self::find()->where(['autoid' => $autoid])->exists());

        return $autoid;
    }

    /**
     * Tự sinh mã tài sản ngẫu nhiên gồm đúng 8 ký tự chữ hoa và số, không trùng trong DB.
     * @return string
     */
    public static function generateMaTaiSan()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ0123456789';
        $len = strlen($chars);
        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $chars[random_int(0, $len - 1)];
            }
        } while (self::find()->where(['ma_tai_san' => $code])->exists());

        return $code;
    }

    /**
     * Chuẩn hóa ngày dd/mm/yyyy hoặc Y-m-d sang Y-m-d để lưu MySQL DATE (rỗng trả về null).
     * @param string|null $dateStr
     * @return string|null
     */
    public static function normalizeDateForDb($dateStr)
    {
        if ($dateStr === null) {
            return null;
        }
        $dateStr = trim((string)$dateStr);
        if ($dateStr === '') {
            return null;
        }
        $dt = \DateTime::createFromFormat('d/m/Y', $dateStr);
        if ($dt && $dt->format('d/m/Y') === $dateStr) {
            return $dt->format('Y-m-d');
        }
        $dtYmd = \DateTime::createFromFormat('Y-m-d', $dateStr);
        if ($dtYmd && $dtYmd->format('Y-m-d') === $dateStr) {
            return $dtYmd->format('Y-m-d');
        }
        $converted = CustomFunc::convertDMYToYMD($dateStr);
        return $converted !== '' ? $converted : null;
    }

    //hàm beforeSave, set nguoi_tao và chuẩn hóa dữ liệu
    public function beforeSave($insert)
    {
        if ($this->autoid == null) {
            $this->autoid = self::generateCode();
        }
        if ($this->isNewRecord && ($this->ma_tai_san === null || trim((string)$this->ma_tai_san) === '')) {
            $this->ma_tai_san = self::generateMaTaiSan();
        }
        if ($this->isNewRecord) {
            if ($this->nguoi_tao === null && Yii::$app->has('user') && !Yii::$app->user->isGuest) {
                $this->nguoi_tao = Yii::$app->user->id;
            }
            if ($this->thoi_gian_tao === null) {
                $this->thoi_gian_tao = date('Y-m-d H:i:s');
            }
        }

        $this->ngay_mua = self::normalizeDateForDb($this->ngay_mua);
        $this->thoi_han_bao_hanh = self::normalizeDateForDb($this->thoi_han_bao_hanh);
        $this->ngay_dua_vao_su_dung = self::normalizeDateForDb($this->ngay_dua_vao_su_dung);

        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        History::addHistoryTaiSan($this::MODEL_ID, $changedAttributes, $this, $insert);

        //create qr code
        if (empty($this->autoid)) {
            return;
        }

        $qrFile = Yii::getAlias('@webroot') . self::QR_FOLDER . $this->autoid . '.png';

        // Chỉ xử lý khi thêm mới hoặc mã biển số có thay đổi
        if (!$insert && !array_key_exists('autoid', $changedAttributes) && file_exists($qrFile)) {
            return;
        }
        // Chưa có file QR thì mới tạo
        if (!file_exists($qrFile)) {
            CustomFunc::createQRcode(self::QR_FOLDER, $this->autoid);
        }
    }

    /**
     * xoa file QR code
     */
    private function deleleQr()
    {
        $filePath = Yii::getAlias('@webroot') . $this::QR_FOLDER . $this->autoid . '.png';
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
    /**
     * {@inheritdoc}
     * xoa file anh, tai lieu, lich su sau khi xoa du lieu
     */
    public function afterDelete()
    {
        //xoa qr
        $this->deleleQr();
        return parent::afterDelete();
    }

    public function getQrLink()
    {
        $filePath = Yii::getAlias('@webroot') . $this::QR_FOLDER . $this->autoid . '.png';
        $fileWeb = Yii::getAlias('@web') . $this::QR_FOLDER . $this->autoid . '.png';
        return file_exists($filePath) ? $fileWeb : '';
    }

    /**
     * Gets query for [[CpTaiSanTags]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCpTaiSanTags()
    {
        return $this->hasMany(CpTaiSanTag::class, ['tai_san_id' => 'id']);
    }

    /**
     * Gets query for [[DanhMuc]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDanhMuc()
    {
        return $this->hasOne(DanhMucTaiSan::class, ['id' => 'danh_muc_id']);
    }

    /**
     * Gets query for [[LoaiTaiSan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoaiTaiSan()
    {
        return $this->hasOne(LoaiTaiSan::class, ['id' => 'loai_tai_san_id']);
    }

    /**
     * Gets query for [[NguoiChiuTrachNhiem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNguoiChiuTrachNhiem()
    {
        return $this->hasOne(NhanVien::class, ['id' => 'nguoi_chiu_trach_nhiem_id']);
    }

    /**
     * Gets query for [[NhaCungCap]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNhaCungCap()
    {
        return $this->hasOne(DmDonVi::class, ['id' => 'nha_cung_cap_id']);
    }

    /**
     * Gets query for [[PhongBan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhongBan()
    {
        return $this->hasOne(PhongBan::class, ['id' => 'phong_ban_id']);
    }

    /**
     * Gets query for [[ViTri]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getViTri()
    {
        return $this->hasOne(ViTri::class, ['id' => 'vi_tri_id']);
    }

    /**
     * Gets query for [[TaiSanChiTiets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaiSanChiTiets()
    {
        return $this->hasMany(TaiSanChiTiet::class, ['tai_san_id' => 'id'])
            ->with(['chiTiet.nhomChiTiet', 'chiTiet.loaiChiTiet'])
            ->orderBy(['id' => SORT_ASC]);
    }

    /**
     * Đồng bộ danh sách chi tiết từ form Tài sản vào bảng cp_tai_san_chi_tiet.
     * - Chỉ lưu các dòng có nhập gia_tri.
     * - Cho phép nhiều dòng cùng chi_tiet_id trên cùng 1 tài sản.
     * - Tự động xóa các chi tiết cũ không còn thuộc loại tài sản mới khi đổi loai_tai_san_id.
     *
     * @param array $items
     * @return bool
     */
    public function syncChiTietFromForm(array $items)
    {
        $validChiTietIds = LoaiTaiSan::getValidChiTietIdsByLoaiId($this->loai_tai_san_id);

        // Nếu loại tài sản chưa chọn hoặc không có danh mục chi tiết nào -> xóa sạch chi tiết cũ
        if (empty($validChiTietIds)) {
            TaiSanChiTiet::deleteAll(['tai_san_id' => $this->id]);
            return true;
        }

        // Xóa các bản ghi cũ không còn thuộc danh mục của loại tài sản mới
        TaiSanChiTiet::deleteAll([
            'and',
            ['tai_san_id' => $this->id],
            ['not in', 'chi_tiet_id', $validChiTietIds],
        ]);

        $existingIds = array_map('intval', TaiSanChiTiet::find()
            ->select('id')
            ->where(['tai_san_id' => $this->id])
            ->column());

        $keptIds = [];

        foreach ($items as $row) {
            if (!is_array($row)) {
                continue;
            }
            $rowId = (isset($row['id']) && is_numeric($row['id']) && (int)$row['id'] > 0) ? (int)$row['id'] : null;
            $chiTietId = isset($row['chi_tiet_id']) ? (int)$row['chi_tiet_id'] : 0;
            $giaTri = isset($row['gia_tri']) ? trim((string)$row['gia_tri']) : '';
            $soLuong = (isset($row['so_luong']) && $row['so_luong'] !== '') ? (float)$row['so_luong'] : 1;
            $donViTinh = (isset($row['don_vi_tinh']) && trim((string)$row['don_vi_tinh']) !== '') ? trim((string)$row['don_vi_tinh']) : null;
            $ghiChu = (isset($row['ghi_chu']) && trim((string)$row['ghi_chu']) !== '') ? trim((string)$row['ghi_chu']) : null;

            // Bỏ qua nếu chi_tiet_id không hợp lệ hoặc không nhập giá trị
            if ($chiTietId <= 0 || !in_array($chiTietId, $validChiTietIds, true) || $giaTri === '') {
                continue;
            }

            if ($rowId !== null && in_array($rowId, $existingIds, true)) {
                $detailModel = TaiSanChiTiet::findOne(['id' => $rowId, 'tai_san_id' => $this->id]);
                if ($detailModel) {
                    $detailModel->chi_tiet_id = $chiTietId;
                    $detailModel->gia_tri = $giaTri;
                    $detailModel->so_luong = $soLuong;
                    $detailModel->don_vi_tinh = $donViTinh;
                    $detailModel->ghi_chu = $ghiChu;
                    if (!$detailModel->save()) {
                        return false;
                    }
                    $keptIds[] = $detailModel->id;
                }
            } else {
                $detailModel = new TaiSanChiTiet();
                $detailModel->tai_san_id = $this->id;
                $detailModel->chi_tiet_id = $chiTietId;
                $detailModel->gia_tri = $giaTri;
                $detailModel->so_luong = $soLuong;
                $detailModel->don_vi_tinh = $donViTinh;
                $detailModel->ghi_chu = $ghiChu;
                if (!$detailModel->save()) {
                    return false;
                }
                $keptIds[] = $detailModel->id;
            }
        }

        // Xóa các bản ghi cũ đã bị người dùng xóa dòng hoặc xóa trống giá trị trên form
        $deleteIds = array_diff($existingIds, $keptIds);
        if (!empty($deleteIds)) {
            TaiSanChiTiet::deleteAll([
                'and',
                ['tai_san_id' => $this->id],
                ['id' => $deleteIds],
            ]);
        }

        return true;
    }

    /**
     * Lấy tọa độ hiển thị của tài sản (ưu tiên tọa độ của vị trí danh mục, fallback về toa_do riêng).
     * @return string|null
     */
    public function getToaDoHienThi()
    {
        if ($this->viTri && !empty($this->viTri->toa_do)) {
            return trim((string)$this->viTri->toa_do);
        }
        if (!empty($this->toa_do)) {
            return trim((string)$this->toa_do);
        }
        return null;
    }

    /**
     * Phân tích tọa độ hiển thị thành [lat, lng] hợp lệ.
     * @return array|null ['lat' => float, 'lng' => float, 'raw' => string]
     */
    public function getToaDoCoords()
    {
        $raw = $this->getToaDoHienThi();
        if (empty($raw) || strpos($raw, ',') === false) {
            return null;
        }
        $parts = array_map('trim', explode(',', $raw));
        if (count($parts) !== 2 || !is_numeric($parts[0]) || !is_numeric($parts[1])) {
            return null;
        }
        return [
            'lat' => (float)$parts[0],
            'lng' => (float)$parts[1],
            'raw' => $raw,
        ];
    }

    /**
     * Lấy tên vị trí hiển thị (từ danh mục cp_vi_tri hoặc nhãn ngoài danh mục).
     * @return string
     */
    public function getTenViTriHienThi()
    {
        if ($this->viTri) {
            return (string)$this->viTri->ten_vi_tri;
        }
        if (!empty($this->toa_do)) {
            return 'Tọa độ ' . trim((string)$this->toa_do);
        }
        return '';
    }
    public function getTenViTriHienThiView()
    {
        if ($this->viTri) {
            return (string)$this->viTri->ten_vi_tri;
        }

        return '';
    }

    /**
     * Kiểm tra vòng lặp khi gán parent_id cho tài sản.
     */
    public function validateParentId($attribute)
    {
        if (empty($this->$attribute)) {
            return;
        }
        $parentId = (int)$this->$attribute;
        if (!$this->isNewRecord && $parentId === (int)$this->id) {
            $this->addError($attribute, 'Không thể chọn chính tài sản này làm tài sản cha.');
            return;
        }

        // Duyệt ngược chuỗi tổ tiên để tránh vòng lặp nhiều cấp (A -> B -> C -> A)
        if (!$this->isNewRecord) {
            $visited = [(int)$this->id];
            $curId = $parentId;
            while ($curId > 0) {
                if (in_array($curId, $visited, true)) {
                    $this->addError($attribute, 'Liên kết tài sản cha - con tạo thành vòng lặp không hợp lệ.');
                    return;
                }
                $visited[] = $curId;
                $curId = (int)self::find()->select('parent_id')->where(['id' => $curId])->scalar();
            }
        }
    }

    /**
     * Quan hệ tới Tài sản cha.
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(TaiSan::class, ['id' => 'parent_id']);
    }

    /**
     * Quan hệ tới danh sách Tài sản con (thành phần).
     * @return \yii\db\ActiveQuery
     */
    public function getChildren()
    {
        return $this->hasMany(TaiSan::class, ['parent_id' => 'id'])->orderBy(['id' => SORT_ASC]);
    }

    /**
     * Quan hệ tới bảng ptx_xe (nếu tài sản đồng bộ từ module Quản lý xe).
     * @return \yii\db\ActiveQuery
     */
    public function getXe()
    {
        return $this->hasOne(Xe::class, ['id' => 'ref_id']);
    }

    /**
     * Kiểm tra tài sản có phải đại diện đồng bộ từ bảng ptx_xe hay không.
     * @return bool
     */
    public function isFromXe()
    {
        return $this->nguon_du_lieu === self::NGUON_PTX_XE && !empty($this->ref_id);
    }

    /**
     * Lấy danh sách ID các tài sản con/cháu (descendants) để loại trừ khi chọn Tài sản cha.
     * @param int $rootId
     * @return int[]
     */
    public static function getDescendantIds($rootId)
    {
        $result = [];
        $queue = [(int)$rootId];
        while (!empty($queue)) {
            $childIds = self::find()->select('id')->where(['parent_id' => $queue])->column();
            $childIds = array_map('intval', $childIds);
            $newIds = array_diff($childIds, $result, [(int)$rootId]);
            if (empty($newIds)) {
                break;
            }
            $result = array_merge($result, $newIds);
            $queue = $newIds;
        }
        return $result;
    }

    /**
     * Danh sách tài sản có thể chọn làm Tài sản cha trong Select2.
     * @param int|null $excludeId
     * @return array
     */
    public static function getListParentCandidates($excludeId = null)
    {
        $query = self::find()->orderBy(['ten_tai_san' => SORT_ASC]);
        if (!empty($excludeId)) {
            $excludeIds = array_merge([(int)$excludeId], self::getDescendantIds((int)$excludeId));
            $query->andWhere(['not in', 'id', $excludeIds]);
        }
        return ArrayHelper::map($query->all(), 'id', function ($m) {
            return ($m->ma_tai_san ? "[{$m->ma_tai_san}] " : '') . $m->ten_tai_san;
        });
    }

    /**
     * Danh sách tài sản độc lập (chưa có cha) có thể gắn làm tài sản con cho $parentId.
     * @param int $parentId
     * @return array
     */
    public static function getListAttachableCandidates($parentId)
    {
        $excludeIds = [(int)$parentId];
        $curId = (int)self::find()->select('parent_id')->where(['id' => (int)$parentId])->scalar();
        while ($curId > 0 && !in_array($curId, $excludeIds, true)) {
            $excludeIds[] = $curId;
            $curId = (int)self::find()->select('parent_id')->where(['id' => $curId])->scalar();
        }

        $items = self::find()
            ->where(['parent_id' => null])
            ->andWhere(['not in', 'id', $excludeIds])
            ->orderBy(['ten_tai_san' => SORT_ASC])
            ->all();

        return ArrayHelper::map($items, 'id', function ($m) {
            return ($m->ma_tai_san ? "[{$m->ma_tai_san}] " : '') . $m->ten_tai_san;
        });
    }

    /**
     * Tìm hoặc tạo loại tài sản mặc định "Phương tiện / Xe" để gán khi đồng bộ từ ptx_xe.
     * @return int|null
     */
    public static function getOrCreateLoaiTaiSanXeId()
    {
        $loai = LoaiTaiSan::find()
            ->where(['or', ['ten' => 'Phương tiện / Xe'], ['like', 'ten', 'Xe']])
            ->orderBy(['id' => SORT_ASC])
            ->one();

        if (!$loai) {
            $loai = new LoaiTaiSan();
            $loai->ten = 'Phương tiện / Xe';
            $loai->ghi_chu = 'Loại tài sản tự động tạo để đồng bộ phương tiện từ Quản lý Xe (ptx_xe)';
            if (!$loai->save(false)) {
                return null;
            }
        }
        return (int)$loai->id;
    }

    /**
     * Đồng bộ 1 bản ghi Xe (ptx_xe) sang cp_tai_san theo cơ chế an toàn (idempotent, 1-1).
     *
     * @param Xe $xe
     * @return array ['status' => 'created'|'updated'|'error', 'model' => TaiSan|null]
     */
    public static function syncFromXe(Xe $xe)
    {
        $taiSan = TaiSan::findOne([
            'nguon_du_lieu' => self::NGUON_PTX_XE,
            'ref_id' => (int)$xe->id,
        ]);

        $isNew = ($taiSan === null);
        if ($isNew) {
            $taiSan = new TaiSan();
            $taiSan->nguon_du_lieu = self::NGUON_PTX_XE;
            $taiSan->ref_id = (int)$xe->id;
            $taiSan->loai_tai_san_id = self::getOrCreateLoaiTaiSanXeId();

            $baseCode = !empty($xe->ma_bien_so)
                ? preg_replace('/[^A-Za-z0-9]/', '', strtoupper($xe->ma_bien_so))
                : 'XE-' . $xe->id;
            $candidate = substr($baseCode, 0, 90);
            if (TaiSan::find()->where(['ma_tai_san' => $candidate])->exists()) {
                $candidate = substr($baseCode, 0, 80) . '-' . $xe->id;
            }
            if (TaiSan::find()->where(['ma_tai_san' => $candidate])->exists()) {
                $candidate = self::generateMaTaiSan();
            }
            $taiSan->ma_tai_san = $candidate;
        } elseif (empty($taiSan->loai_tai_san_id)) {
            $taiSan->loai_tai_san_id = self::getOrCreateLoaiTaiSanXeId();
        }

        $tenXe = trim('Xe ' . ($xe->bien_so_xe ?: '#' . $xe->id));
        $taiSan->ten_tai_san = $tenXe;
        $taiSan->model = $xe->hieu_xe ?: null;
        $taiSan->serial = $xe->so_khung ?: ($xe->so_may ?: null);
        $taiSan->so_tien = $xe->so_tien !== null ? (float)$xe->so_tien : null;
        $taiSan->so_hoa_don = $xe->so_hoa_don ?: null;
        $taiSan->so_hop_dong = $xe->so_hop_dong ?: null;

        if ($xe->tinh_trang_xe === Xe::XE_HUHONG || $xe->trang_thai === 'Không khả dụng') {
            $taiSan->trang_thai = self::TT_HONG;
        } else {
            $taiSan->trang_thai = self::TT_DANG_SU_DUNG;
        }

        if ($isNew && !empty($xe->ghi_chu)) {
            $taiSan->ghi_chu = $xe->ghi_chu;
        }

        if ($taiSan->save()) {
            return [
                'status' => $isNew ? 'created' : 'updated',
                'model' => $taiSan,
            ];
        }

        return [
            'status' => 'error',
            'model' => $taiSan,
        ];
    }

    /**
     * Đồng bộ hàng loạt toàn bộ xe trong ptx_xe sang cp_tai_san.
     *
     * @return array ['total' => int, 'created' => int, 'updated' => int, 'errors' => int]
     */
    public static function syncAllFromXe()
    {
        $xes = Xe::find()->orderBy(['id' => SORT_ASC])->all();
        $stats = [
            'total' => count($xes),
            'created' => 0,
            'updated' => 0,
            'errors' => 0,
        ];

        foreach ($xes as $xe) {
            $res = self::syncFromXe($xe);
            if ($res['status'] === 'created') {
                $stats['created']++;
            } elseif ($res['status'] === 'updated') {
                $stats['updated']++;
            } else {
                $stats['errors']++;
            }
        }

        return $stats;
    }
}
