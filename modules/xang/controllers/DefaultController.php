<?php

namespace app\modules\xang\controllers;

use Yii;
use yii\web\Controller;
use app\modules\xang\models\CayXang;
use app\modules\xang\models\DoXang;

/**
 * Default controller for the `xang` module
 */
class DefaultController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'ghost-access' => [
                'class' => 'webvimark\modules\UserManagement\components\GhostAccessControl',
            ],
        ];
    }

    /**
     * Renders the dashboard index view for the module
     * @return string
     */
    public function actionIndex()
    {
        $userId = (Yii::$app->user && !Yii::$app->user->isGuest) ? Yii::$app->user->id : 0;

        $countCayXang = CayXang::find()->count();
        $countDoXangHomNay = DoXang::find()
            ->where(['>=', 'thoi_gian_thuc_hien', date('Y-m-d 00:00:00')])
            ->count();
        $countChoXacNhanCuaToi = DoXang::find()
            ->where(['id_nhan_vien' => $userId, 'trang_thai_xac_nhan' => null])
            ->count();
        $countDaXacNhanThangNay = DoXang::find()
            ->where(['trang_thai_xac_nhan' => DoXang::TT_DA_XAC_NHAN])
            ->andWhere(['>=', 'thoi_gian_thuc_hien', date('Y-m-01 00:00:00')])
            ->count();

        return $this->render('index', [
            'countCayXang' => $countCayXang,
            'countDoXangHomNay' => $countDoXangHomNay,
            'countChoXacNhanCuaToi' => $countChoXacNhanCuaToi,
            'countDaXacNhanThangNay' => $countDaXacNhanThangNay,
        ]);
    }
}
