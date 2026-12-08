<?php

namespace app\modules\taisan\models;

use app\models\CpChiTiet;
use Yii;

/**
 * This is the model class for table "cp_chi_tiet".
 *
 * @property int $id
 * @property int $loai_chi_tiet_id
 * @property int $nhom_chi_tiet_id
 * @property string $ten_chi_tiet
 * @property string|null $ghi_chu
 * @property int $default_in_parent
 * @property int|null $nguoi_tao
 * @property string|null $thoi_gian_tao
 *
 * @property CpLoaiChiTiet $loaiChiTietTiet
 * @property CpNhomChiTiet $nhomChiTiet
 */
class ChiTiet extends CpChiTiet
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ghi_chu', 'nguoi_tao', 'thoi_gian_tao'], 'default', 'value' => null],
            [['loai_chi_tiet_id', 'nhom_chi_tiet_id', 'ten_chi_tiet', 'default_in_parent'], 'required'],
            [['loai_chi_tiet_id', 'nhom_chi_tiet_id', 'default_in_parent', 'nguoi_tao'], 'integer'],
            [['ghi_chu'], 'string'],
            [['thoi_gian_tao'], 'safe'],
            [['ten_chi_tiet'], 'string', 'max' => 200],
            [['loai_chi_tiet_id'], 'exist', 'skipOnError' => true, 'targetClass' => LoaiChiTiet::class, 'targetAttribute' => ['loai_chi_tiet_id' => 'id']],
            [['nhom_chi_tiet_id'], 'exist', 'skipOnError' => true, 'targetClass' => NhomChiTiet::class, 'targetAttribute' => ['nhom_chi_tiet_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'loai_chi_tiet_id' => 'Loại chi tiết',
            'nhom_chi_tiet_id' => 'Nhóm chi tiết',
            'ten_chi_tiet' => 'Tên chi tiết',
            'ghi_chu' => 'Ghi chú',
            'default_in_parent' => 'Mặc định hiển thị',
            'nguoi_tao' => 'Người tạo',
            'thoi_gian_tao' => 'Thoi Gian Tao',
        ];
    }

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->nguoi_tao = Yii::$app->user->id;
            $this->thoi_gian_tao = date('Y-m-d H:i:s');
        }
        return parent::beforeSave($insert);
    }

    /**
     * Gets query for [[LoaiChiTietTiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoaiChiTiet()
    {
        return $this->hasOne(LoaiChiTiet::class, ['id' => 'loai_chi_tiet_id']);
    }

    /**
     * Gets query for [[NhomChiTiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNhomChiTiet()
    {
        return $this->hasOne(NhomChiTiet::class, ['id' => 'nhom_chi_tiet_id']);
    }
}
