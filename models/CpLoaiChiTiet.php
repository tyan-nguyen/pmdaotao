<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cp_loai_chi_tiet".
 *
 * @property int $id
 * @property string $ten_loai
 * @property int|null $nguoi_tao
 * @property string|null $thoi_gian_tao
 *
 * @property CpChiTiet[] $cpChiTiets
 * @property CpLoaiTaiSanHasLoaiChiTiet[] $cpLoaiTaiSanHasLoaiChiTiets
 */
class CpLoaiChiTiet extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cp_loai_chi_tiet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nguoi_tao', 'thoi_gian_tao'], 'default', 'value' => null],
            [['ten_loai'], 'required'],
            [['nguoi_tao'], 'integer'],
            [['thoi_gian_tao'], 'safe'],
            [['ten_loai'], 'string', 'max' => 200],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten_loai' => 'Ten Loai',
            'nguoi_tao' => 'Nguoi Tao',
            'thoi_gian_tao' => 'Thoi Gian Tao',
        ];
    }

    /**
     * Gets query for [[CpChiTiets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCpChiTiets()
    {
        return $this->hasMany(CpChiTiet::class, ['loai_chi_tiet_id' => 'id']);
    }

    /**
     * Gets query for [[CpLoaiTaiSanHasLoaiChiTiets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCpLoaiTaiSanHasLoaiChiTiets()
    {
        return $this->hasMany(CpLoaiTaiSanHasLoaiChiTiet::class, ['loai_chi_tiet_id' => 'id']);
    }

}
