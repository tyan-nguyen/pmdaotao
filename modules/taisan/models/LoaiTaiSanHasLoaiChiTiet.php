<?php

namespace app\modules\taisan\models;

use app\models\CpLoaiTaiSanHasLoaiChiTiet;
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
 * @property LoaiChiTiet $loaiChiTiet
 * @property LoaiTaiSan $loaiTaiSan
 */
class LoaiTaiSanHasLoaiChiTiet extends CpLoaiTaiSanHasLoaiChiTiet
{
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
            [['loai_chi_tiet_id'], 'exist', 'skipOnError' => true, 'targetClass' => LoaiChiTiet::class, 'targetAttribute' => ['loai_chi_tiet_id' => 'id']],
            [['loai_tai_san_id'], 'exist', 'skipOnError' => true, 'targetClass' => LoaiTaiSan::class, 'targetAttribute' => ['loai_tai_san_id' => 'id']],
            [
                ['loai_tai_san_id', 'loai_chi_tiet_id'],
                'unique',
                'targetAttribute' => [
                    'loai_tai_san_id',
                    'loai_chi_tiet_id',
                ],
                'message' => 'Loại chi tiết này đã được gán cho loại tài sản.',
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
            'loai_tai_san_id' => 'Loại tài sản',
            'loai_chi_tiet_id' => 'Loại chi tiết',
            'nguoi_tao' => 'Người tạo',
            'thoi_gian_tao' => 'Thời gian tạo',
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
     * Gets query for [[LoaiChiTiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoaiChiTiet()
    {
        return $this->hasOne(LoaiChiTiet::class, ['id' => 'loai_chi_tiet_id']);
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
}
