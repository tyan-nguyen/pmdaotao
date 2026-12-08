<?php

namespace app\modules\taisan\models;

use app\models\CpChiNhanh;
use app\models\CpViTri;
use Yii;
use yii\helpers\ArrayHelper;

class ViTri extends CpViTri
{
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
            [['ten_vi_tri', 'toa_do', 'ghi_chu'], 'trim'],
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
            'ten_vi_tri' => 'Tên vị trí',
            'chi_nhanh_id' => 'Chi nhánh',
            'toa_do' => 'Tọa độ (lat, lng)',
            'ghi_chu' => 'Ghi chú',
            'thoi_gian_tao' => 'Thời gian tạo',
            'nguoi_tao' => 'Người tạo',
        ];
    }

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
        return parent::beforeSave($insert);
    }

    /**
     * Gets query for [[TaiSans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaiSans()
    {
        return $this->hasMany(TaiSan::class, ['vi_tri_id' => 'id']);
    }

    /**
     * Danh sách vị trí cho dropdown / Select2.
     *
     * @return array
     */
    public static function getList()
    {
        return ArrayHelper::map(
            self::find()->orderBy(['ten_vi_tri' => SORT_ASC])->all(),
            'id',
            function ($model) {
                return '+ ' . $model->ten_vi_tri . ($model->toa_do ? ' (' . $model->toa_do . ')' : '');
            }
        );
    }

    /**
     * Danh sách chi nhánh cho dropdown.
     *
     * @return array
     */
    public static function getListChiNhanh()
    {
        return ArrayHelper::map(
            CpChiNhanh::find()->orderBy(['ten' => SORT_ASC])->all(),
            'id',
            'ten'
        );
    }
}
