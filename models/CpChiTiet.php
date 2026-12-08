<?php

namespace app\models;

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
class CpChiTiet extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cp_chi_tiet';
    }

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
            [['loai_chi_tiet_id'], 'exist', 'skipOnError' => true, 'targetClass' => CpLoaiChiTiet::class, 'targetAttribute' => ['loai_chi_tiet_id' => 'id']],
            [['nhom_chi_tiet_id'], 'exist', 'skipOnError' => true, 'targetClass' => CpNhomChiTiet::class, 'targetAttribute' => ['nhom_chi_tiet_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'loai_chi_tiet_id' => 'Loai Chi Tiet Tiet ID',
            'nhom_chi_tiet_id' => 'Nhom Chi Tiet ID',
            'ten_chi_tiet' => 'Ten Chi Tiet',
            'ghi_chu' => 'Ghi Chu',
            'default_in_parent' => 'Default In Parent',
            'nguoi_tao' => 'Nguoi Tao',
            'thoi_gian_tao' => 'Thoi Gian Tao',
        ];
    }

    /**
     * Gets query for [[LoaiChiTietTiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoaiChiTietTiet()
    {
        return $this->hasOne(CpLoaiChiTiet::class, ['id' => 'loai_chi_tiet_id']);
    }

    /**
     * Gets query for [[NhomChiTiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNhomChiTiet()
    {
        return $this->hasOne(CpNhomChiTiet::class, ['id' => 'nhom_chi_tiet_id']);
    }
}
