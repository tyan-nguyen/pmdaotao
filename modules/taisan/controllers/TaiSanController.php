<?php

namespace app\modules\taisan\controllers;

use Yii;
use app\modules\kholuutru\models\File;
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
        /* if (isset($_POST['search']) && $_POST['search'] != null) {
            $dataProvider = $searchModel->search(Yii::$app->request->post(), $_POST['search']);
        } else if ($searchModel->load(Yii::$app->request->post())) {
            $searchModel = new TaiSanSearch(); // "reset"
            $dataProvider = $searchModel->search(Yii::$app->request->post());
        } else { */
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // }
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
                    Html::a('<i class="fa fa-qrcode me-1"></i>In tem QR', ['print-qr-config', 'id' => $id], ['class' => 'btn btn-info', 'role' => 'modal-remote']) .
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
     * Copy tài sản nguồn thành 1 hoặc nhiều tài sản mới với popup tùy chọn
     * (mã tài sản, tên tài sản, số lượng bản copy, thông số/chi tiết, tài sản thành phần, file/hình ảnh đính kèm).
     *
     * @param integer $id
     * @return mixed
     */
    public function actionCopy($id)
    {
        $request = Yii::$app->request;
        $source = $this->findModel($id);

        $chiTietCount = (int)TaiSanChiTiet::find()->where(['tai_san_id' => $source->id])->count();
        $childrenDirectCount = (int)TaiSan::find()->where(['parent_id' => $source->id])->count();
        $childrenTotalCount = count(TaiSan::getDescendantIds($source->id));
        $filesCount = (int)File::find()->where(['doi_tuong' => TaiSan::MODEL_ID, 'id_doi_tuong' => $source->id])->count();

        $formValues = [
            'ma_tai_san' => TaiSan::generateMaTaiSan(),
            'ten_tai_san' => $source->ten_tai_san,
            'so_luong' => 1,
            'copy_chi_tiet' => false,
            'copy_children' => false,
            'copy_files' => false,
        ];

        if ($request->isPost) {
            $postOpts = (array)$request->post('CopyOptions', []);
            $tenTaiSan = trim((string)($postOpts['ten_tai_san'] ?? $source->ten_tai_san));
            $formValues = [
                'ma_tai_san' => trim((string)($postOpts['ma_tai_san'] ?? '')),
                'ten_tai_san' => $tenTaiSan !== '' ? $tenTaiSan : $source->ten_tai_san,
                'so_luong' => max(1, (int)($postOpts['so_luong'] ?? 1)),
                'copy_chi_tiet' => !empty($postOpts['copy_chi_tiet']),
                'copy_children' => !empty($postOpts['copy_children']),
                'copy_files' => !empty($postOpts['copy_files']),
            ];
        }

        $viewParams = [
            'source' => $source,
            'chiTietCount' => $chiTietCount,
            'childrenDirectCount' => $childrenDirectCount,
            'childrenTotalCount' => $childrenTotalCount,
            'filesCount' => $filesCount,
            'formValues' => $formValues,
        ];

        $formFooter = Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
            Html::button('<i class="fa fa-copy me-1"></i>Thực hiện Copy', [
                'class' => 'btn btn-primary',
                'type' => 'button',
                'id' => 'btn-confirm-copy-taisan',
            ]) .
            Html::button('Submit Copy', [
                'class' => 'd-none',
                'type' => 'submit',
                'id' => 'btn-submit-copy-taisan',
            ]);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => 'Copy tài sản: ' . Html::encode($source->ten_tai_san),
                    'content' => $this->renderAjax('_copy_form', $viewParams),
                    'footer' => $formFooter,
                ];
            }

            try {
                $result = $source->copyAssets($formValues);
                /** @var TaiSan[] $newModels */
                $newModels = $result['models'];
                /** @var TaiSan $firstModel */
                $firstModel = $result['model'];
                $stats = $result['stats'];
                $createdCount = count($newModels);

                if ($createdCount === 1) {
                    $detailLines = '<li><strong>Tên tài sản mới:</strong> ' . Html::encode($firstModel->ten_tai_san) . '</li>'
                        . '<li><strong>Mã tài sản mới:</strong> <span class="badge bg-primary">' . Html::encode($firstModel->ma_tai_san) . '</span></li>'
                        . '<li><strong>Code (autoid) mới:</strong> <code>' . Html::encode($firstModel->autoid) . '</code></li>';
                    $toastMsg = 'Đã copy thành công tài sản mới [' . $firstModel->ma_tai_san . ']!';
                    $footer = Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                        Html::a('<i class="fa fa-eye me-1"></i>Xem tài sản mới', ['view', 'id' => $firstModel->id], ['class' => 'btn btn-info', 'role' => 'modal-remote']) .
                        Html::a('<i class="fa fa-edit me-1"></i>Chỉnh sửa ngay', ['update', 'id' => $firstModel->id], ['class' => 'btn btn-primary', 'role' => 'modal-remote']);
                } else {
                    $codeBadges = [];
                    foreach ($newModels as $m) {
                        $codeBadges[] = '<span class="badge bg-primary me-1 mb-1">' . Html::encode($m->ma_tai_san) . '</span>';
                    }
                    $detailLines = '<li><strong>Số lượng bản đã copy:</strong> <span class="badge bg-success">' . $createdCount . ' bản</span></li>'
                        . '<li><strong>Tên tài sản mới:</strong> ' . Html::encode($firstModel->ten_tai_san) . '</li>'
                        . '<li><strong>Danh sách Mã tài sản mới:</strong><div class="mt-1">' . implode('', $codeBadges) . '</div></li>';
                    $toastMsg = 'Đã copy thành công ' . $createdCount . ' tài sản mới!';
                    $footer = Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                        Html::a('<i class="fa fa-eye me-1"></i>Xem bản copy đầu tiên', ['view', 'id' => $firstModel->id], ['class' => 'btn btn-info', 'role' => 'modal-remote']);
                }

                $summaryHtml = '<div class="alert alert-success mb-0">'
                    . '<h6 class="fw-bold mb-2"><i class="fa fa-check-circle me-1"></i>Copy tài sản thành công!</h6>'
                    . '<ul class="mb-0 ps-3">'
                    . $detailLines
                    . '<li><strong>Thông số / chi tiết đã copy:</strong> ' . (int)$stats['chi_tiet'] . ' mục</li>'
                    . '<li><strong>Tài sản thành phần đã copy:</strong> ' . (int)$stats['children'] . ' tài sản</li>'
                    . '<li><strong>File / hình ảnh đính kèm đã copy:</strong> ' . (int)$stats['files'] . ' tệp</li>'
                    . '</ul>'
                    . '</div>';

                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => 'Copy tài sản thành công',
                    'content' => $summaryHtml,
                    'tcontent' => $toastMsg,
                    'footer' => $footer,
                ];
            } catch (\Throwable $e) {
                return [
                    'title' => 'Copy tài sản: ' . Html::encode($source->ten_tai_san),
                    'content' => '<div class="alert alert-danger mb-3"><i class="fa fa-exclamation-triangle me-1"></i>' . Html::encode($e->getMessage()) . '</div>' .
                        $this->renderAjax('_copy_form', $viewParams),
                    'footer' => $formFooter,
                ];
            }
        }

        if ($request->isPost) {
            try {
                $result = $source->copyAssets($formValues);
                $createdCount = count($result['models']);
                $msg = $createdCount === 1
                    ? 'Đã copy thành công tài sản mới [' . $result['model']->ma_tai_san . ']!'
                    : 'Đã copy thành công ' . $createdCount . ' tài sản mới!';
                Yii::$app->session->setFlash('success', $msg);
                return $this->redirect(['view', 'id' => $result['model']->id]);
            } catch (\Throwable $e) {
                Yii::$app->session->setFlash('error', 'Lỗi khi copy tài sản: ' . $e->getMessage());
            }
        }

        return $this->render('_copy_form', $viewParams);
    }

    /**
     * Phân tích danh sách ID tài sản từ query/post (hỗ trợ id đơn, ids hoặc pks).
     *
     * @param mixed $id
     * @return int[]
     */
    protected function resolveTaiSanIdsForPrint($id = null)
    {
        $request = Yii::$app->request;
        $raw = $id !== null && $id !== ''
            ? $id
            : ($request->post('pks') ?: ($request->post('ids') ?: ($request->get('ids') ?: $request->get('pks'))));

        if (is_array($raw)) {
            $parts = $raw;
        } else {
            $parts = explode(',', (string)$raw);
        }

        $ids = [];
        foreach ($parts as $item) {
            $intVal = (int)trim((string)$item);
            if ($intVal > 0 && !in_array($intVal, $ids, true)) {
                $ids[] = $intVal;
            }
        }
        return $ids;
    }

    /**
     * Popup cấu hình kích thước và xem trước tem nhãn QR (in lẻ hoặc in hàng loạt).
     *
     * @param string|int|null $id
     * @return mixed
     */
    public function actionPrintQrConfig($id = null)
    {
        $request = Yii::$app->request;
        $ids = $this->resolveTaiSanIdsForPrint($id);
        $modelsMap = !empty($ids)
            ? TaiSan::find()->with(['phongBan'])->where(['id' => $ids])->indexBy('id')->all()
            : [];

        $models = [];
        foreach ($ids as $tid) {
            if (isset($modelsMap[$tid])) {
                $models[] = $modelsMap[$tid];
            }
        }

        // Đảm bảo tài sản đầu tiên có ảnh QR để hiển thị Live Preview trên popup
        if (!empty($models)) {
            $models[0]->ensureQrCode();
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if (empty($models)) {
                return [
                    'title' => 'In tem nhãn QR tài sản',
                    'content' => '<div class="alert alert-warning mb-0"><i class="fa fa-exclamation-triangle me-1"></i>Vui lòng chọn ít nhất 1 tài sản hợp lệ để in tem QR.</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }

            return [
                'title' => 'Cấu hình in tem nhãn QR (' . count($models) . ' tài sản)',
                'content' => $this->renderAjax('_print_qr_config', [
                    'models' => $models,
                    'ids' => array_map(function ($m) {
                        return (int)$m->id;
                    }, $models),
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                    Html::button('<i class="fa fa-print me-1"></i>Xem &amp; In tem QR', [
                        'class' => 'btn btn-primary',
                        'type' => 'button',
                        'id' => 'btn-open-print-qr',
                    ]),
            ];
        }

        if (empty($models)) {
            Yii::$app->session->setFlash('warning', 'Vui lòng chọn ít nhất 1 tài sản hợp lệ để in tem QR.');
            return $this->redirect(['index']);
        }

        return $this->render('_print_qr_config', [
            'models' => $models,
            'ids' => array_map(function ($m) {
                return (int)$m->id;
            }, $models),
        ]);
    }

    /**
     * Trang in tem nhãn QR chuyên dụng (layout trống, chuẩn khổ giấy mm).
     *
     * @return string
     */
    public function actionPrintQr()
    {
        $request = Yii::$app->request;
        $ids = $this->resolveTaiSanIdsForPrint();

        $size = (string)($request->post('size', $request->get('size', '80x40')));
        if (!in_array($size, ['80x40', '80x50', '40x30'], true)) {
            $size = '80x40';
        }

        $cols = (int)($request->post('cols', $request->get('cols', 1)));
        if ($size !== '40x30' || !in_array($cols, [1, 2], true)) {
            $cols = 1;
        }

        $gap = (float)($request->post('gap', $request->get('gap', 2)));
        if ($gap < 0) {
            $gap = 0;
        } elseif ($gap > 20) {
            $gap = 20;
        }

        $copies = (int)($request->post('copies', $request->get('copies', 1)));
        if ($copies < 1) {
            $copies = 1;
        } elseif ($copies > 50) {
            $copies = 50;
        }

        $showBorder = !empty($request->post('border', $request->get('border', 0)));

        $modelsMap = !empty($ids)
            ? TaiSan::find()->with(['phongBan'])->where(['id' => $ids])->indexBy('id')->all()
            : [];

        $labels = [];
        $assetCount = 0;
        foreach ($ids as $tid) {
            if (!isset($modelsMap[$tid])) {
                continue;
            }
            $model = $modelsMap[$tid];
            $qrUrl = $model->ensureQrCode();
            $assetCount++;
            $item = [
                'id' => (int)$model->id,
                'qrUrl' => $qrUrl,
                'ma' => trim((string)$model->ma_tai_san) !== '' ? $model->ma_tai_san : $model->autoid,
                'ten' => (string)$model->ten_tai_san,
                'phongBan' => $model->phongBan ? (string)$model->phongBan->ten_phong_ban : '',
            ];
            for ($c = 0; $c < $copies; $c++) {
                $labels[] = $item;
            }
        }

        $this->layout = false;
        return $this->render('print-qr', [
            'labels' => $labels,
            'assetCount' => $assetCount,
            'size' => $size,
            'cols' => $cols,
            'gap' => $gap,
            'copies' => $copies,
            'showBorder' => $showBorder,
        ]);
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
