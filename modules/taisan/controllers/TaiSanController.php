<?php

namespace app\modules\taisan\controllers;

use Yii;
use app\modules\taisan\models\LoaiTaiSan;
use app\modules\taisan\models\TaiSan;
use app\modules\taisan\models\TaiSanChiTiet;
use app\modules\taisan\models\search\TaiSanSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\filters\AccessControl;

/**
 * TaiSanController implements the CRUD actions for TaiSan model.
 */
class TaiSanController extends Controller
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
                    'detach-child' => ['POST'],
                    'sync-xe' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all TaiSan models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TaiSanSearch();
        if (isset($_POST['search']) && $_POST['search'] != null) {
            $dataProvider = $searchModel->search(Yii::$app->request->post(), $_POST['search']);
        } else if ($searchModel->load(Yii::$app->request->post())) {
            $searchModel = new TaiSanSearch(); // "reset"
            $dataProvider = $searchModel->search(Yii::$app->request->post());
        } else {
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    /**
     * Displays a single TaiSan model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Tài sản",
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
     * Creates a new TaiSan model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($parent_id = null)
    {
        $request = Yii::$app->request;
        $model = new TaiSan();
        if ($request->isGet) {
            $model->ma_tai_san = TaiSan::generateMaTaiSan();
            $model->trang_thai = TaiSan::TT_MOI;
            if (!empty($parent_id)) {
                $parent = TaiSan::findOne((int)$parent_id);
                if ($parent) {
                    $model->parent_id = $parent->id;
                    $model->vi_tri_id = $parent->vi_tri_id;
                    $model->toa_do = $parent->toa_do;
                    $model->phong_ban_id = $parent->phong_ban_id;
                    $model->nguoi_chiu_trach_nhiem_id = $parent->nguoi_chiu_trach_nhiem_id;
                }
            }
        }

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Thêm mới Tài sản",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])

                ];
            } else if ($model->load($request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($model->save() && $model->syncChiTietFromForm((array)$request->post('TaiSanChiTietItems', []))) {
                        $transaction->commit();
                        if ($request->get('from_view')) {
                            return [
                                'forceClose' => true,
                                'forceReload' => '#crud-datatable-pjax',
                                'tcontent' => 'Thêm tài sản thành phần thành công!',
                            ];
                        }
                        return [
                            'forceReload' => '#crud-datatable-pjax',
                            'title' => "Thêm mới Tài sản",
                            'content' => '<span class="text-success">Thêm mới thành công</span>',
                            'tcontent' => 'Thêm mới thành công!',
                            'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                                Html::a('Tiếp tục thêm', ['create'], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])

                        ];
                    }
                    $transaction->rollBack();
                } catch (\Throwable $e) {
                    $transaction->rollBack();
                    $model->addError('loai_tai_san_id', 'Lỗi lưu chi tiết tài sản: ' . $e->getMessage());
                }
                return [
                    'title' => "Thêm mới Tài sản",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])

                ];
            } else {
                return [
                    'title' => "Thêm mới Tài sản",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])

                ];
            }
        } else {
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($model->save() && $model->syncChiTietFromForm((array)$request->post('TaiSanChiTietItems', []))) {
                        $transaction->commit();
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                    $transaction->rollBack();
                } catch (\Throwable $e) {
                    $transaction->rollBack();
                    $model->addError('loai_tai_san_id', 'Lỗi lưu chi tiết tài sản: ' . $e->getMessage());
                }
            }
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing TaiSan model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if ($request->isGet && trim((string)$model->ma_tai_san) === '') {
            $model->ma_tai_san = TaiSan::generateMaTaiSan();
        }

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Cập nhật Tài sản",
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($model->save() && $model->syncChiTietFromForm((array)$request->post('TaiSanChiTietItems', []))) {
                        $transaction->commit();
                        if (Yii::$app->params['showView']) {
                            return [
                                'forceReload' => '#crud-datatable-pjax',
                                'title' => "Tài sản",
                                'content' => $this->renderAjax('view', [
                                    'model' => $model,
                                ]),
                                'tcontent' => 'Cập nhật thành công!',
                                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                                    Html::a('Sửa', ['update', 'id' => $id], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
                            ];
                        } else {
                            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax', 'tcontent' => 'Cập nhật thành công!'];
                        }
                    }
                    $transaction->rollBack();
                } catch (\Throwable $e) {
                    $transaction->rollBack();
                    $model->addError('loai_tai_san_id', 'Lỗi lưu chi tiết tài sản: ' . $e->getMessage());
                }
                return [
                    'title' => "Cập nhật Tài sản",
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else {
                return [
                    'title' => "Cập nhật Tài sản",
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }
        } else {
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($model->save() && $model->syncChiTietFromForm((array)$request->post('TaiSanChiTietItems', []))) {
                        $transaction->commit();
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                    $transaction->rollBack();
                } catch (\Throwable $e) {
                    $transaction->rollBack();
                    $model->addError('loai_tai_san_id', 'Lỗi lưu chi tiết tài sản: ' . $e->getMessage());
                }
            }
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Delete an existing TaiSan model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($model->isFromXe()) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'forceClose' => true,
                    'forceReload' => '#crud-datatable-pjax',
                    'tcontent' => 'Tài sản này được đồng bộ từ Quản lý Xe (ptx_xe), không thể xóa trực tiếp tại đây!',
                ];
            }
            Yii::$app->session->setFlash('warning', 'Tài sản này được đồng bộ từ Quản lý Xe (ptx_xe), không thể xóa trực tiếp tại đây.');
            return $this->redirect(['index']);
        }

        $model->delete();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax', 'tcontent' => 'Xóa thành công!'];
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Delete multiple existing TaiSan model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @return mixed
     */
    public function actionBulkdelete()
    {
        $request = Yii::$app->request;
        $pks = explode(',', (string)$request->post('pks'));
        $delOk = true;
        $fList = array();
        foreach ($pks as $pk) {
            $model = $this->findModel($pk);
            if ($model->isFromXe()) {
                $delOk = false;
                $fList[] = $model->ten_tai_san . ' (đồng bộ từ Xe)';
                continue;
            }
            try {
                $model->delete();
            } catch (\Exception $e) {
                $delOk = false;
                $fList[] = $model->id;
            }
        }

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'forceClose' => true,
                'forceReload' => '#crud-datatable-pjax',
                'tcontent' => $delOk == true ? 'Xóa thành công!' : ('Không thể xóa:' . implode('</br>', $fList)),
            ];
        } else {
            /*
            *   Process for non-ajax request
            */
            return $this->redirect(['index']);
        }
    }

    /**
     * AJAX lấy danh sách chi tiết động theo loại tài sản để hiển thị trong form Tài sản.
     * - Hiển thị các chi tiết đã lưu của tài sản (nếu đang sửa và vẫn thuộc loại tài sản này)
     * - Hiển thị bổ sung các chi tiết mặc định (default_in_parent = 1) chưa có giá trị
     *
     * @param int|null $loai_tai_san_id
     * @param int|null $tai_san_id
     * @return string
     */
    public function actionGetChiTietByLoai($loai_tai_san_id = null, $tai_san_id = null)
    {
        $loaiTaiSanId = (int)$loai_tai_san_id;
        if ($loaiTaiSanId <= 0) {
            return '';
        }

        $dropdownByNhom = LoaiTaiSan::getChiTietDropdownByNhom($loaiTaiSanId);
        if (empty($dropdownByNhom)) {
            return '';
        }

        $validIds = LoaiTaiSan::getValidChiTietIdsByLoaiId($loaiTaiSanId);
        $defaultChiTiets = LoaiTaiSan::getDanhSachChiTietByLoaiId($loaiTaiSanId, true);

        $existingItems = [];
        $existingChiTietIds = [];
        if (!empty($tai_san_id)) {
            $savedRecords = TaiSanChiTiet::find()
                ->with(['chiTiet.nhomChiTiet'])
                ->where(['tai_san_id' => (int)$tai_san_id])
                ->andWhere(['chi_tiet_id' => $validIds])
                ->orderBy(['id' => SORT_ASC])
                ->all();

            foreach ($savedRecords as $rec) {
                $existingItems[] = [
                    'id' => $rec->id,
                    'chi_tiet_id' => $rec->chi_tiet_id,
                    'gia_tri' => $rec->gia_tri,
                    'so_luong' => $rec->so_luong,
                    'don_vi_tinh' => $rec->don_vi_tinh,
                    'ghi_chu' => $rec->ghi_chu,
                    'is_default' => false,
                ];
                $existingChiTietIds[] = (int)$rec->chi_tiet_id;
            }
        }

        // Bổ sung các chi tiết mặc định (default_in_parent = 1) chưa có trong danh sách đã lưu
        foreach ($defaultChiTiets as $ct) {
            if (!in_array((int)$ct->id, $existingChiTietIds, true)) {
                $existingItems[] = [
                    'id' => '',
                    'chi_tiet_id' => $ct->id,
                    'gia_tri' => '',
                    'so_luong' => 1,
                    'don_vi_tinh' => '',
                    'ghi_chu' => '',
                    'is_default' => true,
                ];
            }
        }

        return $this->renderPartial('_chi_tiet_fields', [
            'rows' => $existingItems,
            'dropdownByNhom' => $dropdownByNhom,
        ]);
    }

    /**
     * AJAX sinh mã tài sản mới (8 ký tự chữ hoa và số, không trùng).
     * @return array
     */
    public function actionGenerateMaTaiSan()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return [
            'success' => true,
            'ma_tai_san' => TaiSan::generateMaTaiSan(),
        ];
    }

    /**
     * AJAX kiểm tra mã tài sản đã tồn tại hay chưa.
     *
     * @param string|null $ma_tai_san
     * @param int|null $id ID hiện tại (nếu đang sửa)
     * @return array
     */
    public function actionCheckMaTaiSan($ma_tai_san = null, $id = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $ma = trim((string)$ma_tai_san);
        if ($ma === '') {
            return [
                'exists' => false,
                'empty' => true,
                'message' => 'Mã tài sản không được để trống.',
            ];
        }

        $query = TaiSan::find()->where(['ma_tai_san' => $ma]);
        if (!empty($id)) {
            $query->andWhere(['<>', 'id', (int)$id]);
        }
        $exists = $query->exists();

        return [
            'exists' => $exists,
            'empty' => false,
            'message' => $exists ? "Mã tài sản \"{$ma}\" đã tồn tại trong hệ thống." : '',
        ];
    }

    /**
     * Hiển thị popup bản đồ nền Google theo tọa độ vị trí của tài sản.
     *
     * @param int $id
     * @return mixed
     */
    public function actionXemBanDoViTri($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $tenViTri = $model->getTenViTriHienThi();
        $title = '<i class="fa fa-map-marker-alt text-danger me-1"></i> Vị trí tài sản: ' . Html::encode($model->ten_tai_san)
            . ($tenViTri !== '' ? ' (' . Html::encode($tenViTri) . ')' : '');

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => $title,
                'content' => $this->renderAjax('xem-ban-do-vi-tri', [
                    'model' => $model,
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
            ];
        }

        return $this->render('xem-ban-do-vi-tri', [
            'model' => $model,
        ]);
    }

    /**
     * Trả về HTML khối danh sách Tài sản thành phần (con) để reload qua AJAX trên trang View.
     *
     * @param int $id ID tài sản cha
     * @return string
     */
    public function actionListChildren($id)
    {
        $model = $this->findModel($id);
        return $this->renderPartial('_view_tai_san_con', [
            'model' => $model,
        ]);
    }

    /**
     * Gắn một hoặc nhiều tài sản độc lập hiện có làm tài sản thành phần (con) của tài sản $id.
     *
     * @param int $id ID tài sản cha
     * @return mixed
     */
    public function actionAttachChildren($id)
    {
        $request = Yii::$app->request;
        $parent = $this->findModel($id);
        $candidates = TaiSan::getListAttachableCandidates($parent->id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => 'Gắn tài sản thành phần vào: ' . Html::encode($parent->ten_tai_san),
                    'content' => $this->renderAjax('_attach_children_form', [
                        'parent' => $parent,
                        'candidates' => $candidates,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                        (!empty($candidates) ? Html::button('Gắn tài sản đã chọn', ['class' => 'btn btn-primary', 'type' => 'submit']) : ''),
                ];
            }

            $childIds = array_values(array_unique(array_filter(array_map('intval', (array)$request->post('child_ids', [])))));
            if (empty($childIds)) {
                return [
                    'title' => 'Gắn tài sản thành phần vào: ' . Html::encode($parent->ten_tai_san),
                    'content' => '<div class="alert alert-warning mb-2">Vui lòng chọn ít nhất 1 tài sản để gắn.</div>' .
                        $this->renderAjax('_attach_children_form', [
                            'parent' => $parent,
                            'candidates' => $candidates,
                        ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                        Html::button('Gắn tài sản đã chọn', ['class' => 'btn btn-primary', 'type' => 'submit']),
                ];
            }

            $attached = 0;
            $errors = [];
            foreach ($childIds as $childId) {
                $child = TaiSan::findOne($childId);
                if (!$child) {
                    continue;
                }
                $child->parent_id = $parent->id;
                if ($child->save()) {
                    $attached++;
                } else {
                    $errors[] = ($child->ten_tai_san ?: ('#' . $childId)) . ': ' . implode(', ', $child->getFirstErrors());
                }
            }

            return [
                'forceClose' => true,
                'forceReload' => '#crud-datatable-pjax',
                'tcontent' => $attached > 0
                    ? "Đã gắn {$attached} tài sản thành phần!" . (!empty($errors) ? ' Lỗi: ' . implode('; ', $errors) : '')
                    : ('Không thể gắn tài sản: ' . implode('; ', $errors)),
            ];
        }

        return $this->redirect(['view', 'id' => $parent->id]);
    }

    /**
     * Gỡ liên kết 1 tài sản con khỏi tài sản cha (đặt parent_id = null, không xóa tài sản).
     *
     * @param int $id ID tài sản con
     * @return mixed
     */
    public function actionDetachChild($id)
    {
        $request = Yii::$app->request;
        $child = $this->findModel($id);
        $parentId = $child->parent_id;
        $child->parent_id = null;
        $ok = $child->save(false);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => $ok,
                'forceReload' => '#crud-datatable-pjax',
                'tcontent' => $ok ? 'Đã gỡ liên kết tài sản thành phần!' : 'Không thể gỡ liên kết.',
            ];
        }

        return $this->redirect(['view', 'id' => $parentId ?: $child->id]);
    }

    /**
     * Đồng bộ toàn bộ xe từ bảng ptx_xe sang bảng cp_tai_san (an toàn, không trùng).
     *
     * @return mixed
     */
    public function actionSyncXe()
    {
        $request = Yii::$app->request;
        $stats = TaiSan::syncAllFromXe();
        $msg = "Đồng bộ Xe hoàn tất: Tổng {$stats['total']} xe (Tạo mới: {$stats['created']}, Cập nhật: {$stats['updated']}" .
            ($stats['errors'] > 0 ? ", Lỗi: {$stats['errors']}" : '') . ').';

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'forceReload' => '#crud-datatable-pjax',
                'tcontent' => $msg,
                'stats' => $stats,
            ];
        }

        Yii::$app->session->setFlash('success', $msg);
        return $this->redirect(['index']);
    }

    /**
     * Finds the TaiSan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TaiSan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TaiSan::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
