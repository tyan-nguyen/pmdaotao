<?php

namespace app\modules\xang\models\base;

use Yii;
use app\models\PtxXeNhatKyKhoXang;
use app\modules\xang\models\CayXang;
use app\modules\user\models\User;
use app\custom\CustomFunc;

/**
 * Base model for NhatKyKhoXang
 */
class NhatKyKhoXangBase extends PtxXeNhatKyKhoXang
{
    const THAO_TAC_NHAP_KHO = 'NHAP_KHO';
    const THAO_TAC_KIEM_KE = 'KIEM_KE';
    const THAO_TAC_XUAT_DO_XANG = 'XUAT_DO_XANG';

    /**
     * Danh mục loại thao tác
     * @return array
     */
    public static function getDmLoaiThaoTac()
    {
        return [
            self::THAO_TAC_NHAP_KHO => 'Nhập kho',
            self::THAO_TAC_KIEM_KE => 'Kiểm kê kho',
            self::THAO_TAC_XUAT_DO_XANG => 'Xuất đổ xăng',
        ];
    }

    /**
     * Label loại thao tác
     * @param string $val
     * @return string
     */
    public static function getLoaiThaoTacLabel($val)
    {
        $dm = self::getDmLoaiThaoTac();
        return $dm[$val] ?? ($val ?: 'Chưa xác định');
    }

    /**
     * Badge HTML loại thao tác
     * @param string $val
     * @return string
     */
    public static function getLoaiThaoTacBadge($val)
    {
        switch ($val) {
            case self::THAO_TAC_NHAP_KHO:
                return '<span class="badge bg-success"><i class="fa fa-arrow-down me-1"></i>Nhập kho</span>';
            case self::THAO_TAC_KIEM_KE:
                return '<span class="badge bg-warning text-dark"><i class="fa fa-balance-scale me-1"></i>Kiểm kê</span>';
            case self::THAO_TAC_XUAT_DO_XANG:
                return '<span class="badge bg-info"><i class="fa fa-arrow-up me-1"></i>Xuất đổ xăng</span>';
            default:
                return '<span class="badge bg-secondary">' . htmlspecialchars($val) . '</span>';
        }
    }

    /**
     * Định dạng số tồn trước
     */
    public function getSoTonTruocFormat()
    {
        return number_format((float)$this->so_ton_truoc, 2) . ' lít';
    }

    /**
     * Định dạng số lít biến động kèm dấu +/-
     */
    public function getSoLitThayDoiFormat()
    {
        $val = (float)$this->so_lit_thay_doi;
        if ($val > 0) {
            return '<span class="text-success fw-bold">+' . number_format($val, 2) . '</span>';
        } elseif ($val < 0) {
            return '<span class="text-danger fw-bold">' . number_format($val, 2) . '</span>';
        }
        return '<span class="text-muted">0.00</span>';
    }

    /**
     * Định dạng số tồn sau
     */
    public function getSoTonSauFormat()
    {
        return '<span class="fw-bold">' . number_format((float)$this->so_ton_sau, 2) . '</span>';
    }

    public function beforeSave($insert)
    {
        if (!empty($this->thoi_gian_thuc_hien) && strpos($this->thoi_gian_thuc_hien, '/') !== false) {
            $this->thoi_gian_thuc_hien = CustomFunc::convertDMYHISToYMDHIS($this->thoi_gian_thuc_hien);
        }

        if ($this->isNewRecord) {
            $this->thoi_gian_tao = date('Y-m-d H:i:s');
            if (Yii::$app->user && !Yii::$app->user->isGuest) {
                $this->nguoi_tao = Yii::$app->user->id;
            }
        }

        return parent::beforeSave($insert);
    }

    /**
     * Gets query for [[CayXang]].
     */
    public function getCayXang()
    {
        return $this->hasOne(CayXang::class, ['id' => 'id_cay_xang']);
    }

    /**
     * Gets query for [[NguoiThucHien]].
     */
    public function getNguoiThucHien()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_thuc_hien']);
    }

    /**
     * Gets query for [[NguoiTao]].
     */
    public function getNguoiTao()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_tao']);
    }
}
