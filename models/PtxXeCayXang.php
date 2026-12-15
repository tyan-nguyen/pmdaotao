<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ptx_xe_cay_xang".
 *
 * @property int $id
 * @property string $ma_cay_xang
 * @property string $ten_cay_xang
 * @property float $so_luong_ton
 * @property float|null $dung_tich_chua
 * @property string|null $loai_nhien_lieu
 * @property string|null $ghi_chu
 * @property string|null $link_api_capture
 * @property string|null $link_api_capture_2
 * @property string|null $thoi_gian_tao
 * @property int|null $nguoi_tao
 *
 * @property PtxXeDoXang[] $ptxXeDoXangs
 */
class PtxXeCayXang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ptx_xe_cay_xang';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ma_cay_xang', 'ten_cay_xang', 'loai_nhien_lieu'], 'required'],
            [['ghi_chu'], 'string'],
            [['thoi_gian_tao'], 'safe'],
            [['nguoi_tao'], 'integer'],
            [['so_luong_ton', 'dung_tich_chua'], 'number'],
            [['so_luong_ton'], 'default', 'value' => 0.00],
            [['ma_cay_xang', 'loai_nhien_lieu'], 'string', 'max' => 20],
            [['loai_nhien_lieu'], 'default', 'value' => 'XANG'],
            [['ten_cay_xang'], 'string', 'max' => 100],
            [['link_api_capture', 'link_api_capture_2'], 'string', 'max' => 250],
            [['link_api_capture_2'], 'default', 'value' => null],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ma_cay_xang' => 'Mã cây xăng',
            'ten_cay_xang' => 'Tên cây xăng',
            'so_luong_ton' => 'Số lượng tồn (lít)',
            'dung_tich_chua' => 'Dung tích bồn (lít)',
            'loai_nhien_lieu' => 'Loại nhiên liệu',
            'ghi_chu' => 'Ghi chú',
            'link_api_capture' => 'Link API chụp ảnh 1',
            'link_api_capture_2' => 'Link API chụp ảnh 2',
            'thoi_gian_tao' => 'Thời gian tạo',
            'nguoi_tao' => 'Người tạo',
        ];
    }

    /**
     * Gets query for [[PtxXeDoXangs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPtxXeDoXangs()
    {
        return $this->hasMany(PtxXeDoXang::class, ['id_cay_xang' => 'id']);
    }
}

