<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cp_loai_tai_san_has_loai_chi_tiet".
 *
 * @property int $id
 * @property int $loai_tai_san_id
 * @property int $loai_chi_tiet_id
 * @property int|null $nguoi_tao
 * @property string|null $thoi_gian_tao
 *
 * @property CpLoaiChiTiet $loaiChiTiet
 * @property CpLoaiTaiSan $loaiTaiSan
 */
class CpLoaiTaiSanHasLoaiChiTiet extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cp_loai_tai_san_has_loai_chi_tiet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nguoi_tao', 'thoi_gian_tao'], 'default', 'value' => null],
            [['loai_tai_san_id', 'loai_chi_tiet_id'], 'required'],
            [['loai_tai_san_id', 'loai_chi_tiet_id', 'nguoi_tao'], 'integer'],
            [['thoi_gian_tao'], 'safe'],
            [['loai_chi_tiet_id'], 'exist', 'skipOnError' => true, 'targetClass' => CpLoaiChiTiet::class, 'targetAttribute' => ['loai_chi_tiet_id' => 'id']],
            [['loai_tai_san_id'], 'exist', 'skipOnError' => true, 'targetClass' => CpLoaiTaiSan::class, 'targetAttribute' => ['loai_tai_san_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'loai_tai_san_id' => 'Loai Tai San ID',
            'loai_chi_tiet_id' => 'Loai Chi Tiet ID',
            'nguoi_tao' => 'Nguoi Tao',
            'thoi_gian_tao' => 'Thoi Gian Tao',
        ];
    }

    /**
     * Gets query for [[LoaiChiTiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoaiChiTiet()
    {
        return $this->hasOne(CpLoaiChiTiet::class, ['id' => 'loai_chi_tiet_id']);
    }

    /**
     * Gets query for [[LoaiTaiSan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoaiTaiSan()
    {
        return $this->hasOne(CpLoaiTaiSan::class, ['id' => 'loai_tai_san_id']);
    }

}
