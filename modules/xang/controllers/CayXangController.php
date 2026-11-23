<?php

namespace app\modules\xang\controllers;

use Yii;
use app\modules\xang\models\CayXang;
use app\modules\xang\models\search\CayXangSearch;
use app\modules\xang\models\NhatKyKhoXang;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\Html;

/**
 * CayXangController implements the CRUD actions for CayXang model.
 */
class CayXangController extends Controller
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
                    'delete' => ['POST'],
                    'bulkdelete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all CayXang models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CayXangSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single CayXang model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Chi tiết Cây xăng: " . $this->findModel($id)->ten_cay_xang,
                'content' => $this->renderAjax('view', [
                    'model' => $this->findModel($id),
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                    Html::a('Sửa', ['update', 'id' => $id], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
            ];
        } else {
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        }
    }

    /**
     * Creates a new CayXang model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new CayXang();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Thêm mới Cây xăng",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Thêm mới Cây xăng",
                    'content' => '<span class="text-success"><i class="fa fa-check-circle"></i> Thêm mới cây xăng thành công!</span>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::a('Tạo tiếp', ['create'], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
                ];
            } else {
                return [
                    'title' => "Thêm mới Cây xăng",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }
        } else {
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }
    }

    /**
     * Updates an existing CayXang model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Cập nhật Cây xăng: " . $model->ten_cay_xang,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu thay đổi', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Cây xăng: " . $model->ten_cay_xang,
                    'content' => $this->renderAjax('view', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::a('Sửa', ['update', 'id' => $id], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
                ];
            } else {
                return [
                    'title' => "Cập nhật Cây xăng: " . $model->ten_cay_xang,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu thay đổi', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }
        } else {
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }
    }

    /**
     * Delete an existing CayXang model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        // Kiểm tra xem cây xăng có đang được sử dụng trong bảng ptx_xe_do_xang hay không
        if ($model->getDoXangs()->exists()) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => "Không thể xóa Cây xăng",
                    'content' => '<div class="text-danger"><i class="fa fa-exclamation-triangle fa-2x align-middle me-2"></i> Cây xăng <strong>' . Html::encode($model->ten_cay_xang) . '</strong> đang có dữ liệu trong nhật ký đổ xăng nên không thể xóa, vui lòng kiểm tra lại!</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                Yii::$app->session->setFlash('error', 'Cây xăng đang có dữ liệu trong nhật ký đổ xăng nên không thể xóa!');
                return $this->redirect(['index']);
            }
        }

        try {
            $model->delete();
        } catch (\Exception $e) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => "Lỗi xóa dữ liệu",
                    'content' => '<div class="text-danger"><i class="fa fa-exclamation-triangle fa-2x align-middle me-2"></i> Không thể xóa cây xăng này do liên kết dữ liệu ràng buộc.</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
                ];
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax'];
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Delete multiple existing CayXang model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @return mixed
     */
    public function actionBulkdelete()
    {
        $request = Yii::$app->request;
        $pks = explode(',', $request->post('pks'));
        $inUseNames = [];

        // Kiểm tra xem có cây xăng nào đang được sử dụng trong bảng ptx_xe_do_xang không
        foreach ($pks as $pk) {
            $model = $this->findModel($pk);
            if ($model && $model->getDoXangs()->exists()) {
                $inUseNames[] = $model->ten_cay_xang;
            }
        }

        if (!empty($inUseNames)) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => "Không thể xóa Cây xăng",
                    'content' => '<div class="text-danger"><i class="fa fa-exclamation-triangle fa-2x align-middle me-2"></i> Các cây xăng sau đang có dữ liệu trong nhật ký đổ xăng nên không thể xóa:<br><strong>' . Html::encode(implode(', ', $inUseNames)) . '</strong></div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                Yii::$app->session->setFlash('error', 'Một số cây xăng đang có dữ liệu trong nhật ký đổ xăng nên không thể xóa: ' . implode(', ', $inUseNames));
                return $this->redirect(['index']);
            }
        }

        foreach ($pks as $pk) {
            $model = $this->findModel($pk);
            if ($model) {
                try {
                    $model->delete();
                } catch (\Exception $e) {
                    // bỏ qua lỗi
                }
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax'];
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Nhập kho xăng/dầu cho cây xăng
     * @param integer $id
     * @return mixed
     */
    public function actionNhapKho($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $nhatKy = new NhatKyKhoXang();
        $nhatKy->id_cay_xang = $model->id;
        $nhatKy->loai_thao_tac = NhatKyKhoXang::THAO_TAC_NHAP_KHO;
        $nhatKy->thoi_gian_thuc_hien = date('Y-m-d H:i:s');
        $nhatKy->so_ton_truoc = (float)$model->so_luong_ton;

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Nhập kho xăng/dầu: " . Html::encode($model->ten_cay_xang),
                    'content' => $this->renderAjax('_formNhapKho', [
                        'model' => $model,
                        'nhatKy' => $nhatKy,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('<i class="fa fa-save me-1"></i>Xác nhận Nhập kho', ['class' => 'btn btn-success', 'type' => "submit", 'form' => 'form-nhap-kho'])
                ];
            } elseif ($nhatKy->load($request->post())) {
                $soLitNhap = (float)$nhatKy->so_lit_thay_doi;
                if ($soLitNhap <= 0) {
                    $nhatKy->addError('so_lit_thay_doi', 'Số lít nhập kho phải lớn hơn 0.');
                    return [
                        'title' => "Nhập kho xăng/dầu: " . Html::encode($model->ten_cay_xang),
                        'content' => $this->renderAjax('_formNhapKho', [
                            'model' => $model,
                            'nhatKy' => $nhatKy,
                        ]),
                        'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                            Html::button('<i class="fa fa-save me-1"></i>Xác nhận Nhập kho', ['class' => 'btn btn-success', 'type' => "submit", 'form' => 'form-nhap-kho'])
                    ];
                }

                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $model->refresh();
                    $soTonTruoc = (float)$model->so_luong_ton;
                    $soTonSau = $soTonTruoc + $soLitNhap;

                    $nhatKy->so_ton_truoc = $soTonTruoc;
                    $nhatKy->so_lit_thay_doi = $soLitNhap;
                    $nhatKy->so_ton_sau = $soTonSau;

                    $model->so_luong_ton = $soTonSau;
                    $model->save(false);
                    $nhatKy->save(false);

                    $transaction->commit();

                    return [
                        'forceClose' => true,
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => 'Nhập kho thành công',
                        'content' => '<div class="alert alert-success mb-0"><i class="fa fa-check-circle me-1"></i>Đã nhập thành công <strong>' . number_format($soLitNhap, 2) . ' lít</strong> vào cây xăng <strong>' . Html::encode($model->ten_cay_xang) . '</strong>.<br>Tồn kho mới: <strong class="text-primary">' . number_format($soTonSau, 2) . ' lít</strong>.</div>',
                        'footer' => Html::button('Đóng lại', ['class' => 'btn btn-secondary', 'data-bs-dismiss' => 'modal'])
                    ];
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    return [
                        'title' => "Lỗi thực hiện",
                        'content' => '<div class="alert alert-danger">' . Html::encode($e->getMessage()) . '</div>',
                        'footer' => Html::button('Đóng lại', ['class' => 'btn btn-secondary', 'data-bs-dismiss' => 'modal'])
                    ];
                }
            }
        }
        return $this->redirect(['index']);
    }

    /**
     * Kiểm kê kho xăng/dầu cho cây xăng (set lại giá trị tổng)
     * @param integer $id
     * @return mixed
     */
    public function actionKiemKe($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $nhatKy = new NhatKyKhoXang();
        $nhatKy->id_cay_xang = $model->id;
        $nhatKy->loai_thao_tac = NhatKyKhoXang::THAO_TAC_KIEM_KE;
        $nhatKy->thoi_gian_thuc_hien = date('Y-m-d H:i:s');
        $nhatKy->so_ton_truoc = (float)$model->so_luong_ton;

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Kiểm kê kho xăng/dầu: " . Html::encode($model->ten_cay_xang),
                    'content' => $this->renderAjax('_formKiemKe', [
                        'model' => $model,
                        'nhatKy' => $nhatKy,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('<i class="fa fa-save me-1"></i>Xác nhận Cập nhật Kiểm kê', ['class' => 'btn btn-warning text-dark', 'type' => "submit", 'form' => 'form-kiem-ke'])
                ];
            } elseif ($nhatKy->load($request->post())) {
                $rawThucTe = $request->post('so_ton_thuc_te');
                $soThucTe = (float)$rawThucTe;

                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $model->refresh();
                    $soTonTruoc = (float)$model->so_luong_ton;
                    $chenhLech = $soThucTe - $soTonTruoc;

                    $nhatKy->so_ton_truoc = $soTonTruoc;
                    $nhatKy->so_lit_thay_doi = $chenhLech;
                    $nhatKy->so_ton_sau = $soThucTe;

                    // Set lại giá trị tồn kho tổng của cây xăng
                    $model->so_luong_ton = $soThucTe;
                    $model->save(false);
                    $nhatKy->save(false);

                    $transaction->commit();

                    $chenhLechText = ($chenhLech >= 0 ? '+' : '') . number_format($chenhLech, 2) . ' lít';
                    return [
                        'forceClose' => true,
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => 'Kiểm kê kho thành công',
                        'content' => '<div class="alert alert-success mb-0"><i class="fa fa-check-circle me-1"></i>Đã cập nhật kiểm kê cây xăng <strong>' . Html::encode($model->ten_cay_xang) . '</strong>.<br>Tồn sổ sách trước: <strong>' . number_format($soTonTruoc, 2) . ' l</strong> | Chênh lệch: <strong>' . $chenhLechText . '</strong><br>Tổng tồn kho mới: <strong class="text-primary">' . number_format($soThucTe, 2) . ' lít</strong>.</div>',
                        'footer' => Html::button('Đóng lại', ['class' => 'btn btn-secondary', 'data-bs-dismiss' => 'modal'])
                    ];
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    return [
                        'title' => "Lỗi thực hiện",
                        'content' => '<div class="alert alert-danger">' . Html::encode($e->getMessage()) . '</div>',
                        'footer' => Html::button('Đóng lại', ['class' => 'btn btn-secondary', 'data-bs-dismiss' => 'modal'])
                    ];
                }
            }
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the CayXang model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CayXang the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = CayXang::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('Trang yêu cầu không tồn tại.');
        }
    }
}

