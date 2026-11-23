<?php

namespace app\modules\xang\controllers;

use Yii;
use app\modules\xang\models\DoXang;
use app\modules\xang\models\search\XacNhanDoXangSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\Html;

/**
 * XacNhanController phục vụ cho nhân viên có tài khoản tự xác nhận hoặc từ chối các lượt đổ xăng của chính mình
 */
class XacNhanController extends Controller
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
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'xac-nhan' => ['POST'],
                    'tu-choi' => ['GET', 'POST'],
                ],
            ],
        ];
    }

    /**
     * Danh sách các lượt đổ xăng của chính nhân viên đang đăng nhập
     */
    public function actionIndex()
    {
        $searchModel = new XacNhanDoXangSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Xem chi tiết lượt đổ xăng
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Chi tiết lượt đổ xăng #" . $model->id,
                'content' => $this->renderAjax('view', [
                    'model' => $model,
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
            ];
        } else {
            return $this->render('view', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Hành động XÁC NHẬN ĐÃ ĐỔ XĂNG
     * Tự động kiểm tra chụp bù ảnh nếu thiếu, cập nhật DA_XAC_NHAN, thời gian, người xác nhận
     */
    public function actionXacNhan($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $model = $this->findModel($id);

        // Kiểm tra quyền: Chỉ chính nhân viên trong lượt đổ xăng mới được xác nhận
        $userId = Yii::$app->user->id;
        if ($model->id_nhan_vien != $userId) {
            throw new ForbiddenHttpException('Bạn không có quyền xác nhận lượt đổ xăng của người khác.');
        }

        // Kiểm tra nếu chưa có ảnh hoặc file ảnh không tồn tại thì mới chụp lại từ API
        $model->kiemTraVaChupLaiAnh();

        // Cập nhật trạng thái xác nhận
        $model->trang_thai_xac_nhan = DoXang::TT_DA_XAC_NHAN;
        $model->id_nhan_vien_xac_nhan = $userId;
        $model->thoi_gian_xac_nhan = date('Y-m-d H:i:s');
        $model->noi_dung_xac_nhan = null;

        if ($model->save(false)) {
            return [
                'forceReload' => '#crud-datatable-pjax',
                'title' => "Xác nhận thành công",
                'content' => '<span class="text-success"><i class="fa fa-check-circle fa-2x align-middle me-2"></i> Bạn đã xác nhận thành công lượt đổ xăng này!</span>',
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
            ];
        }

        return [
            'forceReload' => '#crud-datatable-pjax',
            'title' => "Lỗi",
            'content' => '<span class="text-danger">Không thể lưu trạng thái xác nhận. Vui lòng thử lại!</span>',
            'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
        ];
    }

    /**
     * Hành động TỪ CHỐI / KHÔNG XÁC NHẬN
     * Hiển thị popup modal cho nhập noi_dung_xac_nhan và cập nhật KHONG_XAC_NHAN
     */
    public function actionTuChoi($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        // Kiểm tra quyền
        $userId = Yii::$app->user->id;
        if ($model->id_nhan_vien != $userId) {
            throw new ForbiddenHttpException('Bạn không có quyền từ chối lượt đổ xăng của người khác.');
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Từ chối xác nhận lượt đổ xăng #" . $model->id,
                    'content' => $this->renderAjax('_form_tu_choi', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Hủy bỏ', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('<i class="fa fa-paper-plane me-1"></i> Gửi từ chối', ['class' => 'btn btn-danger', 'type' => "submit"])
                ];
            } else if ($request->isPost) {
                $noiDung = $request->post('noi_dung_xac_nhan');

                $model->trang_thai_xac_nhan = DoXang::TT_KHONG_XAC_NHAN;
                $model->id_nhan_vien_xac_nhan = $userId;
                $model->thoi_gian_xac_nhan = date('Y-m-d H:i:s');
                $model->noi_dung_xac_nhan = $noiDung;

                if ($model->save(false)) {
                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => "Từ chối xác nhận",
                        'content' => '<span class="text-danger"><i class="fa fa-info-circle fa-2x align-middle me-2"></i> Bạn đã từ chối xác nhận lượt đổ xăng này.</span>',
                        'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
                    ];
                }
            }
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the DoXang model based on its primary key value.
     * @param integer $id
     * @return DoXang the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = DoXang::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('Trang yêu cầu không tồn tại.');
        }
    }
}

