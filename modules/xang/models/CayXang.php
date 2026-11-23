<?php

namespace app\modules\xang\models;

use Yii;
use app\modules\xang\models\base\CayXangBase;
use yii\helpers\ArrayHelper;

/**
 * CayXang model
 */
class CayXang extends CayXangBase
{
    /**
     * Lấy danh sách cây xăng dạng map [id => ten_cay_xang]
     * @return array
     */
    public static function getListCayXang()
    {
        $list = self::find()->orderBy(['ten_cay_xang' => SORT_ASC])->all();
        return ArrayHelper::map($list, 'id', function ($model) {
            $fuel = $model->loai_nhien_lieu === self::NL_DAU ? 'Dầu' : 'Xăng';
            return $model->ten_cay_xang . ' (' . $model->ma_cay_xang . ' - ' . $fuel . ')';
        });
    }
}

