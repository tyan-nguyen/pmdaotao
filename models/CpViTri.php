<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cp_vi_tri".
 *
 * @property int $id
 * @property string $ten_vi_tri
 * @property int|null $chi_nhanh_id
 * @property string|null $toa_do
 * @property string|null $ghi_chu
 * @property string|null $thoi_gian_tao
 * @property int|null $nguoi_tao
 *
 * @property CpChiNhanh $chiNhanh
 * @property CpTaiSan[] $cpTaiSans
 */
class CpViTri extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cp_vi_tri';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['chi_nhanh_id', 'toa_do', 'ghi_chu', 'nguoi_tao'], 'default', 'value' => null],
            [['ten_vi_tri'], 'required'],
            [['chi_nhanh_id', 'nguoi_tao'], 'integer'],
            [['ghi_chu'], 'string'],
            [['thoi_gian_tao'], 'safe'],
            [['ten_vi_tri'], 'string', 'max' => 255],
            [['toa_do'], 'string', 'max' => 100],
            [['chi_nhanh_id'], 'exist', 'skipOnError' => true, 'targetClass' => CpChiNhanh::class, 'targetAttribute' => ['chi_nhanh_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten_vi_tri' => 'Ten Vi Tri',
            'chi_nhanh_id' => 'Chi Nhanh ID',
            'toa_do' => 'Toa Do',
            'ghi_chu' => 'Ghi Chu',
            'thoi_gian_tao' => 'Thoi Gian Tao',
            'nguoi_tao' => 'Nguoi Tao',
        ];
    }

    /**
     * Gets query for [[ChiNhanh]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChiNhanh()
    {
        return $this->hasOne(CpChiNhanh::class, ['id' => 'chi_nhanh_id']);
    }

    /**
     * Gets query for [[CpTaiSans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCpTaiSans()
    {
        return $this->hasMany(CpTaiSan::class, ['vi_tri_id' => 'id']);
    }
}
