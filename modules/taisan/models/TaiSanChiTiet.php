<?php

namespace app\modules\taisan\models;

use app\models\CpTaiSanChiTiet;
use Yii;

/**
 * Model quản lý chi tiết thông số gắn với từng tài sản (bảng cp_tai_san_chi_tiet).
 *
 * @property ChiTiet $chiTiet
 * @property TaiSan $taiSan
 */
class TaiSanChiTiet extends CpTaiSanChiTiet
{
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
            [['gia_tri', 'don_vi_tinh', 'ghi_chu'], 'trim'],
            [['so_luong'], 'number', 'min' => 0],
            [['thoi_gian_tao'], 'safe'],
            [['don_vi_tinh'], 'string', 'max' => 20],
            [['tai_san_id'], 'exist', 'skipOnError' => true, 'targetClass' => TaiSan::class, 'targetAttribute' => ['tai_san_id' => 'id']],
            [['chi_tiet_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChiTiet::class, 'targetAttribute' => ['chi_tiet_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tai_san_id' => 'Tài sản',
            'chi_tiet_id' => 'Chi tiết',
            'gia_tri' => 'Giá trị / Thông số',
            'so_luong' => 'Số lượng',
            'don_vi_tinh' => 'ĐVT',
            'ghi_chu' => 'Ghi chú',
            'nguoi_tao' => 'Người tạo',
            'thoi_gian_tao' => 'Thời gian tạo',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            if ($this->nguoi_tao === null && Yii::$app->has('user') && !Yii::$app->user->isGuest) {
                $this->nguoi_tao = Yii::$app->user->id;
            }
            if ($this->thoi_gian_tao === null) {
                $this->thoi_gian_tao = date('Y-m-d H:i:s');
            }
        }
        if ($this->so_luong === null || $this->so_luong === '') {
            $this->so_luong = 1;
        }
        return parent::beforeSave($insert);
    }

    /**
     * Gets query for [[ChiTiet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChiTiet()
    {
        return $this->hasOne(ChiTiet::class, ['id' => 'chi_tiet_id']);
    }

    /**
     * Gets query for [[TaiSan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaiSan()
    {
        return $this->hasOne(TaiSan::class, ['id' => 'tai_san_id']);
    }
}
