<?php

namespace app\modules\xang\models\base;

use Yii;
use app\models\PtxXeCayXang;
use app\modules\xang\models\DoXang;
use app\modules\user\models\User;

/**
 * Base model for CayXang
 */
class CayXangBase extends PtxXeCayXang
{
    const NL_XANG = 'XANG';
    const NL_DAU = 'DAU';

    /**
     * Danh mục loại nhiên liệu
     * @return array
     */
    public static function getDmLoaiNhienLieu()
    {
        return [
            self::NL_XANG => 'Xăng',
            self::NL_DAU => 'Dầu (DO)',
        ];
    }

    /**
     * Nhãn hiển thị loại nhiên liệu
     * @param string $val
     * @return string
     */
    public static function getLoaiNhienLieuLabel($val)
    {
        $dm = self::getDmLoaiNhienLieu();
        return $dm[$val] ?? ($val ?: 'Chưa xác định');
    }

    /**
     * Badge HTML loại nhiên liệu
     * @param string $val
     * @return string
     */
    public static function getLoaiNhienLieuBadge($val)
    {
        if ($val === self::NL_DAU) {
            return '<span class="badge bg-warning text-dark"><i class="fa fa-tint me-1"></i>Dầu</span>';
        }
        return '<span class="badge bg-primary"><i class="fa fa-tint me-1"></i>Xăng</span>';
    }

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->thoi_gian_tao = date('Y-m-d H:i:s');
            if (Yii::$app->user && !Yii::$app->user->isGuest) {
                $this->nguoi_tao = Yii::$app->user->id;
            }
        }
        return parent::beforeSave($insert);
    }

    /**
     * Gets query for [[DoXangs]].
     */
    public function getDoXangs()
    {
        return $this->hasMany(DoXang::class, ['id_cay_xang' => 'id']);
    }

    /**
     * Gets query for [[NguoiTao]].
     */
    public function getNguoiTao()
    {
        return $this->hasOne(User::class, ['id' => 'nguoi_tao']);
    }
}

