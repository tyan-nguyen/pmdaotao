<?php

namespace app\modules\taisan\models;

use app\models\CpNhomChiTiet;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "cp_nhom_chi_tiet".
 *
 * @property int $id
 * @property string $ten_nhom
 * @property int|null $nguoi_tao
 * @property string|null $thoi_gian_tao
 *
 * @property CpChiTiet[] $cpChiTiets
 */
class NhomChiTiet extends CpNhomChiTiet
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nguoi_tao', 'thoi_gian_tao'], 'default', 'value' => null],
            [['ten_nhom'], 'required'],
            [['nguoi_tao'], 'integer'],
            [['thoi_gian_tao'], 'safe'],
            [['ten_nhom'], 'string', 'max' => 200],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten_nhom' => 'Tên nhóm chi tiết',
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
     * Gets query for [[CpChiTiets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCpChiTiets()
    {
        return $this->hasMany(ChiTiet::class, ['nhom_chi_tiet_id' => 'id']);
    }
    /** get list */
    public static function getList()
    {
        $data = self::find()->all();
        return ArrayHelper::map($data, 'id', 'ten_nhom');
    }
}
