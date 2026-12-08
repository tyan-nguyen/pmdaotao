<?php

namespace app\modules\taisan\models;

use app\models\CpLoaiTaiSan;
use Yii;
use yii\helpers\ArrayHelper;

class LoaiTaiSan extends CpLoaiTaiSan
{
    /**
     * Danh sách ID loại chi tiết được chọn trên form.
     */
    public $loaiChiTietIds = [];
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ghi_chu', 'nguoi_tao'], 'default', 'value' => null],
            [['ten'], 'required'],
            [['ghi_chu'], 'string'],
            [['thoi_gian_tao'], 'safe'],
            [['nguoi_tao'], 'integer'],
            [['ten'], 'string', 'max' => 255],
            // Thuộc tính dùng cho checkbox.
            [['loaiChiTietIds'], 'safe'],
            // Kiểm tra từng ID có tồn tại trong bảng loai_chi_tiet.
            [
                'loaiChiTietIds',
                'each',
                'rule' => [
                    'exist',
                    'targetClass' => LoaiChiTiet::class,
                    'targetAttribute' => 'id',
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten' => 'Tên',
            'ghi_chu' => 'Ghi chú',
            'thoi_gian_tao' => 'Thời gian tạo',
            'nguoi_tao' => 'Người tạo',
            'loaiChiTietIds' => 'Danh sách loại chi tiết',
        ];
    }
    //hàm beforeSave, set nguoi_tao
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->nguoi_tao = Yii::$app->user->id;
            $this->thoi_gian_tao = date('Y-m-d H:i:s');
        }
        return parent::beforeSave($insert);
    }

    /**
     * Gets query for [[TaiSans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaiSans()
    {
        return $this->hasMany(TaiSan::class, ['loai_tai_san_id' => 'id']);
    }
    /**
     * Gets query for [[LoaiTaiSanHasLoaiChiTiets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoaiTaiSanHasLoaiChiTiets()
    {
        return $this->hasMany(LoaiTaiSanHasLoaiChiTiet::class, ['loai_tai_san_id' => 'id']);
    }

    /**
     * Quan hệ nhiều-nhiều đến bảng loai_chi_tiet.
     */
    public function getLoaiChiTiets()
    {
        return $this->hasMany(
            LoaiChiTiet::class,
            ['id' => 'loai_chi_tiet_id']
        )->via('loaiTaiSanHasLoaiChiTiets');
    }

    //get list danh muc tai san để điền vào dropdown
    public static function getList()
    {
        return \yii\helpers\ArrayHelper::map(self::find()->all(), 'id', function ($model) {
            return '+ ' . $model->ten;
        });
    }

    /**
     * Danh sách dùng cho checkboxList.
     */
    public static function getListLoaiChiTiet()
    {
        return ArrayHelper::map(
            LoaiChiTiet::find()
                ->orderBy(['ten_loai' => SORT_ASC])
                ->all(),
            'id',
            'ten_loai'
        );
    }

    /**
     * Nạp các ID đã được liên kết khi cập nhật.
     */
    public function loadLoaiChiTietIds()
    {
        if ($this->isNewRecord) {
            $this->loaiChiTietIds = [];
            return;
        }

        $this->loaiChiTietIds = LoaiTaiSanHasLoaiChiTiet::find()
            ->select('loai_chi_tiet_id')
            ->where(['loai_tai_san_id' => $this->id])
            ->column();
    }

    /**
     * Đồng bộ danh sách loại chi tiết.
     */
    public function syncLoaiChiTiet()
    {
        $selectedIds = array_values(array_unique(array_filter(
            array_map('intval', (array) $this->loaiChiTietIds)
        )));

        $currentIds = LoaiTaiSanHasLoaiChiTiet::find()
            ->select('loai_chi_tiet_id')
            ->where(['loai_tai_san_id' => $this->id])
            ->column();

        $currentIds = array_map('intval', $currentIds);

        // Các ID mới được check.
        $insertIds = array_diff($selectedIds, $currentIds);

        // Các ID vừa bị uncheck.
        $deleteIds = array_diff($currentIds, $selectedIds);

        if (!empty($deleteIds)) {
            LoaiTaiSanHasLoaiChiTiet::deleteAll([
                'and',
                ['loai_tai_san_id' => $this->id],
                ['loai_chi_tiet_id' => $deleteIds],
            ]);
        }

        if (!empty($insertIds)) {
            $rows = [];
            $userId = Yii::$app->user->id ?? null;
            $now = date('Y-m-d H:i:s');

            foreach ($insertIds as $loaiChiTietId) {
                $rows[] = [
                    $this->id,
                    $loaiChiTietId,
                    $userId,
                    $now,
                ];
            }

            Yii::$app->db->createCommand()->batchInsert(
                LoaiTaiSanHasLoaiChiTiet::tableName(),
                [
                    'loai_tai_san_id',
                    'loai_chi_tiet_id',
                    'nguoi_tao',
                    'thoi_gian_tao',
                ],
                $rows
            )->execute();
        }

        return true;
    }

    /**
     * Lấy danh sách ID các loại chi tiết thuộc loại tài sản.
     *
     * @param int|null $loaiTaiSanId
     * @return int[]
     */
    public static function getLoaiChiTietIdsByLoaiTaiSan($loaiTaiSanId)
    {
        if (empty($loaiTaiSanId)) {
            return [];
        }

        return array_map('intval', LoaiTaiSanHasLoaiChiTiet::find()
            ->select('loai_chi_tiet_id')
            ->where(['loai_tai_san_id' => (int)$loaiTaiSanId])
            ->column());
    }

    /**
     * Lấy danh sách ChiTiet thuộc một loại tài sản.
     *
     * @param int|null $loaiTaiSanId
     * @param bool $onlyDefault Chỉ lấy các chi tiết có default_in_parent = 1
     * @return ChiTiet[]
     */
    public static function getDanhSachChiTietByLoaiId($loaiTaiSanId, $onlyDefault = false)
    {
        $loaiChiTietIds = self::getLoaiChiTietIdsByLoaiTaiSan($loaiTaiSanId);
        if (empty($loaiChiTietIds)) {
            return [];
        }

        $query = ChiTiet::find()
            ->with(['nhomChiTiet', 'loaiChiTiet'])
            ->where(['loai_chi_tiet_id' => $loaiChiTietIds]);

        if ($onlyDefault) {
            $query->andWhere(['default_in_parent' => 1]);
        }

        return $query
            ->orderBy(['nhom_chi_tiet_id' => SORT_ASC, 'id' => SORT_ASC])
            ->all();
    }

    /**
     * Lấy danh sách ChiTiet dạng mảng optgroup theo Nhóm chi tiết để dùng cho dropdown.
     *
     * @param int|null $loaiTaiSanId
     * @return array
     */
    public static function getChiTietDropdownByNhom($loaiTaiSanId)
    {
        $list = self::getDanhSachChiTietByLoaiId($loaiTaiSanId, false);
        $grouped = [];
        foreach ($list as $item) {
            $groupName = $item->nhomChiTiet ? $item->nhomChiTiet->ten_nhom : 'Khác';
            $grouped[$groupName][$item->id] = $item->ten_chi_tiet;
        }
        return $grouped;
    }

    /**
     * Lấy danh sách ID các cp_chi_tiet hợp lệ thuộc loại tài sản.
     *
     * @param int|null $loaiTaiSanId
     * @return int[]
     */
    public static function getValidChiTietIdsByLoaiId($loaiTaiSanId)
    {
        $loaiChiTietIds = self::getLoaiChiTietIdsByLoaiTaiSan($loaiTaiSanId);
        if (empty($loaiChiTietIds)) {
            return [];
        }

        return array_map('intval', ChiTiet::find()
            ->select('id')
            ->where(['loai_chi_tiet_id' => $loaiChiTietIds])
            ->column());
    }
}
