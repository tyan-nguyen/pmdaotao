<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ptx_xe_nhat_ky_kho_xang".
 *
 * @property int $id
 * @property int $id_cay_xang
 * @property string $loai_thao_tac
 * @property string $thoi_gian_thuc_hien
 * @property float $so_ton_truoc
 * @property float $so_lit_thay_doi
 * @property float $so_ton_sau
 * @property string|null $ma_chung_tu
 * @property int|null $nguoi_thuc_hien
 * @property string|null $ghi_chu
 * @property string $thoi_gian_tao
 * @property int|null $nguoi_tao
 *
 * @property PtxXeCayXang $cayXang
 * @property User $nguoiThucHien
 * @property User $nguoiTao
 */
class PtxXeNhatKyKhoXang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ptx_xe_nhat_ky_kho_xang';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cay_xang', 'loai_thao_tac', 'thoi_gian_thuc_hien'], 'required'],
            [['id_cay_xang', 'nguoi_thuc_hien', 'nguoi_tao'], 'integer'],
            [['so_ton_truoc', 'so_lit_thay_doi', 'so_ton_sau'], 'number'],
            [['thoi_gian_thuc_hien', 'thoi_gian_tao'], 'safe'],
            [['ghi_chu'], 'string'],
            [['loai_thao_tac'], 'string', 'max' => 20],
            [['ma_chung_tu'], 'string', 'max' => 50],
            [['id_cay_xang'], 'exist', 'skipOnError' => true, 'targetClass' => PtxXeCayXang::class, 'targetAttribute' => ['id_cay_xang' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_cay_xang' => 'Cây xăng',
            'loai_thao_tac' => 'Loại thao tác',
            'thoi_gian_thuc_hien' => 'Thời gian thực hiện',
            'so_ton_truoc' => 'Tồn trước (lít)',
            'so_lit_thay_doi' => 'Số lít biến động',
            'so_ton_sau' => 'Tồn sau (lít)',
            'ma_chung_tu' => 'Số chứng từ / Hóa đơn',
            'nguoi_thuc_hien' => 'Người thực hiện',
            'ghi_chu' => 'Ghi chú',
            'thoi_gian_tao' => 'Thời gian tạo',
            'nguoi_tao' => 'Người tạo',
        ];
    }

    /**
     * Gets query for [[CayXang]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCayXang()
    {
        return $this->hasOne(PtxXeCayXang::class, ['id' => 'id_cay_xang']);
    }
}

