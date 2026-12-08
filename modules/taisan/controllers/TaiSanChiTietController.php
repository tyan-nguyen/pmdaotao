<?php

namespace app\modules\taisan\controllers;

use Yii;
use app\modules\taisan\models\LoaiTaiSan;
use app\modules\taisan\models\TaiSan;
use app\modules\taisan\models\TaiSanChiTiet;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * TaiSanChiTietController quản lý CRUD từng bản ghi chi tiết (cp_tai_san_chi_tiet)
 * ngay trên trang Xem Tài sản (tai-san/view).
 */
class TaiSanChiTietController extends Controller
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
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Trả về HTML bảng danh sách chi tiết của tài sản (dùng để reload qua AJAX).
     *
     * @param int $tai_san_id
     * @return string
     */
    public function actionList($tai_san_id)
    {
        $taiSan = $this->findTaiSan($tai_san_id);
        return $this->renderPartial('@app/modules/taisan/views/tai-san/_view_chi_tiet', [
            'model' => $taiSan,
        ]);
    }

    /**
     * Thêm mới 1 chi tiết cho tài sản.
     * Dropdown chi_tiet_id lọc đúng danh mục của loai_tai_san_id thuộc tài sản.
     *
     * @param int $tai_san_id
     * @return mixed
     */
    public function actionCreate($tai_san_id)
    {
        $request = Yii::$app->request;
        $taiSan = $this->findTaiSan($tai_san_id);
        $dropdownByNhom = LoaiTaiSan::getChiTietDropdownByNhom($taiSan->loai_tai_san_id);

        $model = new TaiSanChiTiet();
        $model->tai_san_id = $taiSan->id;
        $model->so_luong = 1;

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if (empty($dropdownByNhom)) {
                return [
                    'title' => 'Thêm chi tiết tài sản',
                    'content' => '<div class="alert alert-warning mb-0">Loại tài sản này chưa được cấu hình danh mục loại chi tiết nào. Vui lòng gán loại chi tiết cho loại tài sản trước.</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }

            if ($request->isGet) {
                return [
                    'title' => 'Thêm chi tiết cho: ' . Html::encode($taiSan->ten_tai_san),
                    'content' => $this->renderAjax('_form', [
                        'model' => $model,
                        'dropdownByNhom' => $dropdownByNhom,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => 'submit']),
                ];
            }

            if ($model->load($request->post())) {
                $model->tai_san_id = $taiSan->id;
                $validIds = LoaiTaiSan::getValidChiTietIdsByLoaiId($taiSan->loai_tai_san_id);
                if (!in_array((int)$model->chi_tiet_id, $validIds, true)) {
                    $model->addError('chi_tiet_id', 'Chi tiết được chọn không thuộc danh mục của loại tài sản này.');
                } elseif ($model->save()) {
                    return [
                        'forceClose' => true,
                        'tcontent' => 'Thêm chi tiết thành công!',
                    ];
                }
            }

            return [
                'title' => 'Thêm chi tiết cho: ' . Html::encode($taiSan->ten_tai_san),
                'content' => $this->renderAjax('_form', [
                    'model' => $model,
                    'dropdownByNhom' => $dropdownByNhom,
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                    Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => 'submit']),
            ];
        }

        if ($model->load($request->post())) {
            $model->tai_san_id = $taiSan->id;
            if ($model->save()) {
                return $this->redirect(['/taisan/tai-san/view', 'id' => $taiSan->id]);
            }
        }

        return $this->render('_form', [
            'model' => $model,
            'dropdownByNhom' => $dropdownByNhom,
        ]);
    }

    /**
     * Cập nhật 1 chi tiết của tài sản.
     *
     * @param int $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $taiSan = $model->taiSan;
        $dropdownByNhom = LoaiTaiSan::getChiTietDropdownByNhom($taiSan ? $taiSan->loai_tai_san_id : null);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => 'Cập nhật chi tiết tài sản',
                    'content' => $this->renderAjax('_form', [
                        'model' => $model,
                        'dropdownByNhom' => $dropdownByNhom,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => 'submit']),
                ];
            }

            if ($model->load($request->post())) {
                $validIds = LoaiTaiSan::getValidChiTietIdsByLoaiId($taiSan ? $taiSan->loai_tai_san_id : null);
                if (!empty($validIds) && !in_array((int)$model->chi_tiet_id, $validIds, true)) {
                    $model->addError('chi_tiet_id', 'Chi tiết được chọn không thuộc danh mục của loại tài sản này.');
                } elseif ($model->save()) {
                    return [
                        'forceClose' => true,
                        'tcontent' => 'Cập nhật chi tiết thành công!',
                    ];
                }
            }

            return [
                'title' => 'Cập nhật chi tiết tài sản',
                'content' => $this->renderAjax('_form', [
                    'model' => $model,
                    'dropdownByNhom' => $dropdownByNhom,
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                    Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => 'submit']),
            ];
        }

        if ($model->load($request->post()) && $model->save()) {
            return $this->redirect(['/taisan/tai-san/view', 'id' => $model->tai_san_id]);
        }

        return $this->render('_form', [
            'model' => $model,
            'dropdownByNhom' => $dropdownByNhom,
        ]);
    }

    /**
     * Xóa 1 chi tiết của tài sản.
     *
     * @param int $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $taiSanId = $model->tai_san_id;
        $model->delete();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'forceClose' => true,
                'tcontent' => 'Xóa chi tiết thành công!',
            ];
        }

        return $this->redirect(['/taisan/tai-san/view', 'id' => $taiSanId]);
    }

    /**
     * @param int $id
     * @return TaiSanChiTiet
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = TaiSanChiTiet::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Không tìm thấy chi tiết tài sản.');
    }

    /**
     * @param int $id
     * @return TaiSan
     * @throws NotFoundHttpException
     */
    protected function findTaiSan($id)
    {
        if (($model = TaiSan::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Không tìm thấy tài sản.');
    }
}
