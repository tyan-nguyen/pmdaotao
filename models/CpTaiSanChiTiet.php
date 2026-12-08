<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cp_tai_san_chi_tiet".
 *
 * @property int $id
 * @property int $tai_san_id
 * @property int $chi_tiet_id
 * @property string $gia_tri
 * @property float|null $so_luong
 * @property string|null $don_vi_tinh
 * @property string|null $ghi_chu
 * @property int|null $nguoi_tao
 * @property string|null $thoi_gian_tao
 *
 * @property CpChiTiet $chiTiet
 * @property CpTaiSan $taiSan
 */
class CpTaiSanChiTiet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cp_tai_san_chi_tiet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['don_vi_tinh', 'ghi_chu', 'nguoi_tao', 'thoi_gian_tao'], 'default', 'value' => null],
            [['so_luong'], 'default', 'value' => 1],
            [['tai_san_id', 'chi_tiet_id', 'gia_tri'], 'required'],
            [['tai_san_id', 'chi_tiet_id', 'nguoi_tao'], 'integer'],
            [['gia_tri', 'ghi_chu'], 'string'],
            [['so_luong'], 'number'],
            [['thoi_gian_tao'], 'safe'],
            [['don_vi_tinh'], 'string', 'max' => 20],
            [['tai_san_id'], 'exist', 'skipOnError' => true, 'targetClass' => CpTaiSan::class, 'targetAttribute' => ['tai_san_id' => 'id']],
            [['chi_tiet_id'], 'exist', 'skipOnError' => true, 'targetClass' => CpChiTiet::class, 'targetAttribute' => ['chi_tiet_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tai_san_id' => 'Tai San ID',
            'chi_tiet_id' => 'Chi Tiet ID',
            'gia_tri' => 'Gia Tri',
            'so_luong' => 'So Luong',
            'don_vi_tinh' => 'Don Vi Tinh',
            'ghi_chu' => 'Ghi Chu',
            'nguoi_tao' => 'Nguoi Tao',
            'thoi_gian_tao' => 'Thoi Gian Tao',
        ];
    }

    /**
     * Gets query for [[ChiTiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChiTiet()
    {
        return $this->hasOne(CpChiTiet::class, ['id' => 'chi_tiet_id']);
    }

    /**
     * Gets query for [[TaiSan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaiSan()
    {
        return $this->hasOne(CpTaiSan::class, ['id' => 'tai_san_id']);
    }
}
