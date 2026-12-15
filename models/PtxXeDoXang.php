<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ptx_xe_do_xang".
 *
 * @property int $id
 * @property int|null $so_phieu
 * @property int|null $nam
 * @property string|null $ma_phieu
 * @property int $id_cay_xang
 * @property int $id_xe
 * @property int $id_nhan_vien
 * @property string|null $thoi_gian_thuc_hien
 * @property int $nguoi_truc
 * @property float $so_lit
 * @property string|null $ghi_chu
 * @property string|null $thoi_gian_tao
 * @property int|null $nguoi_tao
 * @property string|null $trang_thai_xac_nhan
 * @property int|null $id_nhan_vien_xac_nhan
 * @property string|null $thoi_gian_xac_nhan
 * @property string|null $noi_dung_xac_nhan
 * @property string|null $link_capture
 * @property string|null $link_capture_2
 *
 * @property PtxXeCayXang $cayXang
 * @property PtxXe $xe
 * @property User $nhanVien
 * @property User $nguoiTruc
 * @property User $nhanVienXacNhan
 */
class PtxXeDoXang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ptx_xe_do_xang';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cay_xang', 'id_xe', 'id_nhan_vien', 'nguoi_truc', 'so_lit'], 'required'],
            [['id_cay_xang', 'id_xe', 'id_nhan_vien', 'nguoi_truc', 'nguoi_tao', 'id_nhan_vien_xac_nhan', 'so_phieu', 'nam'], 'integer'],
            [['so_lit'], 'number', 'min' => 0.01],
            [['thoi_gian_thuc_hien', 'thoi_gian_tao', 'thoi_gian_xac_nhan'], 'safe'],
            [['ghi_chu', 'noi_dung_xac_nhan'], 'string'],
            [['trang_thai_xac_nhan', 'ma_phieu'], 'string', 'max' => 20],
            [['link_capture', 'link_capture_2'], 'string', 'max' => 250],
            [['id_cay_xang'], 'exist', 'skipOnError' => true, 'targetClass' => PtxXeCayXang::class, 'targetAttribute' => ['id_cay_xang' => 'id']],
            [['id_xe'], 'exist', 'skipOnError' => true, 'targetClass' => PtxXe::class, 'targetAttribute' => ['id_xe' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'so_phieu' => 'Số phiếu',
            'nam' => 'Năm',
            'ma_phieu' => 'Mã phiếu',
            'id_cay_xang' => 'Cây xăng',
            'id_xe' => 'Xe',
            'id_nhan_vien' => 'Giáo viên/Nhân viên',
            'thoi_gian_thuc_hien' => 'Thời gian thực hiện',
            'nguoi_truc' => 'Nhân viên trực',
            'so_lit' => 'Số lít',
            'ghi_chu' => 'Ghi chú',
            'thoi_gian_tao' => 'Thời gian tạo',
            'nguoi_tao' => 'Người tạo',
            'trang_thai_xac_nhan' => 'Trạng thái xác nhận',
            'id_nhan_vien_xac_nhan' => 'Người xác nhận',
            'thoi_gian_xac_nhan' => 'Thời gian xác nhận',
            'noi_dung_xac_nhan' => 'Nội dung xác nhận',
            'link_capture' => 'Ảnh chụp camera 1',
            'link_capture_2' => 'Ảnh chụp camera 2',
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

    /**
     * Gets query for [[Xe]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getXe()
    {
        return $this->hasOne(PtxXe::class, ['id' => 'id_xe']);
    }
}
