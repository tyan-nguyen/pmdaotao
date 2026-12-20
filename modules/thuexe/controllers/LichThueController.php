<?php

namespace app\modules\thuexe\controllers;

use Yii;
use app\modules\thuexe\models\LichThue;
use app\modules\thuexe\models\search\LichThueSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\filters\AccessControl;
use app\modules\thuexe\models\Xe;
use app\modules\thuexe\models\LoaiXe;
use app\modules\user\models\History;
use app\modules\user\models\User;

/**
 * LichThueController implements the CRUD actions for LichThue model.
 */
class LichThueController extends Controller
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
                    'cho-doi-lich' => ['POST'],
                ],
            ],
        ];
    }

    // Xem lịch thuê của xe
    //$id: id cua xe
    public function actionXeSchedule($id)
    {
        $model = Xe::findOne($id);
        return $this->render('xe_schedule', [
            'model' => $model
        ]);
    }

    // Xem lịch thuê của loại xe
    //$id: id cua loai xe
    public function actionLoaiXeSchedule($id)
    {
        $model = LoaiXe::findOne($id);
        return $this->render('loai_xe_schedule', [
            'model' => $model
        ]);
    }

    // Xem lịch thuê của loại xe
    //$id: id cua loai xe
    public function actionLoaiXeScheduleByColumns($id)
    {
        $this->layout = '/mainFullTrial';
        $model = LoaiXe::findOne($id);
        return $this->render('loai_xe_schedule_by_columns', [
            'model' => $model
        ]);
    }

    /**
     * Lists all LichThue models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new LichThueSearch();
        if (isset($_POST['search']) && $_POST['search'] != null) {
            $dataProvider = $searchModel->search(Yii::$app->request->post(), $_POST['search']);
        } else if ($searchModel->load(Yii::$app->request->post())) {
            $searchModel = new LichThueSearch(); // "reset"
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
     * Lists all LichThue models.
     * @return mixed
     */
    public function actionIndexPublic()
    {
        $searchModel = new LichThueSearch();
        if (isset($_POST['search']) && $_POST['search'] != null) {
            $dataProvider = $searchModel->searchPublic(Yii::$app->request->post(), $_POST['search']);
        } else if ($searchModel->load(Yii::$app->request->post())) {
            $searchModel = new LichThueSearch(); // "reset"
            $dataProvider = $searchModel->searchPublic(Yii::$app->request->post());
        } else {
            $dataProvider = $searchModel->searchPublic(Yii::$app->request->queryParams);
        }
        return $this->render('index_public', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    /**
     * Displays history for a single LichThue model.
     * @param integer $id
     * @return mixed
     */
    public function actionHistory($id)
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Lịch sử",
                'content' => $this->renderAjax('history', [
                    'model' => $this->findModel($id),
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])

            ];
        }
    }


    /**
     * Displays a single LichThue model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $canEdit = User::canRoute('/thuexe/lich-thue/update') && !$model->isHuyLichLocked();
        $footer = Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]);
        if ($canEdit) {
            $footer .= Html::a('Sửa', ['update', 'id' => $id], ['class' => 'btn btn-primary', 'role' => 'modal-remote']);
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Lịch thuê xe",
                'content' => $this->renderAjax('view', [
                    'model' => $model,
                ]),
                'footer' => $footer
            ];
        } else {
            return $this->render('view', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Displays a single LichThue model.
     * @param integer $id
     * @return mixed
     */
    public function actionViewPublic($id)
    {
        $request = Yii::$app->request;
        if ($request->isPost) {
            throw new ForbiddenHttpException('Trang xem công khai chỉ hỗ trợ chế độ xem, không cho phép chỉnh sửa dữ liệu.');
        }

        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Lịch thuê xe " . ($model->xe ? $model->xe->ma_so : ''),
                'content' => $this->renderAjax('update', [
                    'model' => $model,
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
            ];
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Creates a new LichThue model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($type)
    {
        if ($type != 'hocvien' && $type != 'khachngoai' && $type != 'lienket') {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        $request = Yii::$app->request;
        $model = new LichThue();

        if ($type == 'hocvien') {
            $model->loai_giao_vien = LichThue::GV_GIAOVIEN;
            $model->loai_khach_hang = LichThue::KH_HOCVIEN;
        } else if ($type == 'khachngoai') {
            $model->loai_giao_vien = LichThue::GV_GIAOVIEN;
            $model->loai_khach_hang = LichThue::KH_KHACHNGOAI;
        } else if ($type == 'lienket') {
            $model->loai_giao_vien = LichThue::GV_KHACHNGOAI;
            $model->loai_khach_hang = LichThue::KH_KHACHNGOAI;
        }

        if ($request->isAjax) {
            /*
            * Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Thêm mới Lịch thuê xe",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])

                ];
            } else if ($model->load($request->post()) && $model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Lịch thuê xe " . $model->xe->bien_so_xe,
                    'tcontent' => 'Thêm mới thành công!',
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])

                ];
            } else {
                return [
                    'title' => "Thêm mới Lịch thuê xe",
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
     * Updates an existing LichThue model.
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
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Lịch thuê xe " . $model->xe->bien_so_xe . ' #' . $model->id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Lịch thuê xe " . $model->xe->bien_so_xe . ' #' . $model->id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'tcontent' => 'Cập nhật thành công!',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else {
                return [
                    'title' => "Lịch thuê xe " . $model->xe->bien_so_xe . ' #' . $model->id,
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
     * Chuyển lịch thuê đã thanh toán sang trạng thái Chờ đổi lịch (CHODOILICH).
     *
     * @param integer $id
     * @return mixed
     */
    public function actionChoDoiLich($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if (!$model->canChoDoiLich()) {
            $reason = 'Chỉ áp dụng Chờ đổi lịch cho lịch gốc đang ở trạng thái <strong>Xuất phiếu</strong> và đã có hóa đơn/phiếu thu thanh toán.';
            if ($model->isLichTachCon()) {
                $reason = 'Lịch thuê này là lịch tách con (tách từ lịch gốc #' . (int)$model->id_lich_goc . '), không thể chuyển sang Chờ đổi lịch.';
            } elseif ($model->trang_thai === LichThue::TT_CHODOILICH) {
                $reason = 'Lịch thuê này hiện đã ở trạng thái <strong>Chờ đổi lịch</strong>.';
            } elseif ($model->trang_thai === LichThue::TT_HUYLICH) {
                $reason = 'Lịch thuê đã hủy không thể chuyển sang Chờ đổi lịch.';
            } elseif ($model->trang_thai === LichThue::TT_TACHLICH) {
                $reason = 'Lịch thuê đã ở trạng thái Tách lịch.';
            }

            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Không thể chuyển Chờ đổi lịch',
                    'content' => '<div class="alert alert-warning mb-0"><i class="fa fa-exclamation-triangle me-1"></i>' . $reason . '</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }
            Yii::$app->session->setFlash('warning', strip_tags($reason));
            return $this->redirect(['index']);
        }

        $oldAttributes = $model->getAttributes();
        $model->trang_thai = LichThue::TT_CHODOILICH;
        $model->updateAttributes(['trang_thai']);
        History::addHistoryLichThue(LichThue::MODEL_ID, $oldAttributes, $model, false);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'forceClose' => true,
                'forceReload' => '#crud-datatable-pjax',
                'tcontent' => 'Đã chuyển lịch thuê #' . $model->id . ' sang trạng thái Chờ đổi lịch!',
            ];
        }

        Yii::$app->session->setFlash('success', 'Đã chuyển sang trạng thái Chờ đổi lịch!');
        return $this->redirect(['index']);
    }

    /**
     * Tách lịch thuê đã thanh toán thành nhiều lịch con (tổng giờ <= giờ lịch gốc).
     *
     * @param integer $id
     * @return mixed
     */
    public function actionTachLich($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if (!$model->canTachLich()) {
            $reason = 'Chỉ áp dụng Tách lịch cho lịch gốc đã có hóa đơn thanh toán và vẫn còn quỹ giờ có thể tách.';
            if ($model->isLichTachCon()) {
                $reason = 'Không thể tách tiếp từ lịch tách con (tách từ lịch gốc #' . (int)$model->id_lich_goc . ').';
            } elseif ($model->trang_thai === LichThue::TT_HUYLICH) {
                $reason = 'Lịch thuê đã hủy không thể thực hiện tách lịch.';
            } elseif (!$model->isDaCoHoaDonThanhToan()) {
                $reason = 'Lịch thuê chưa có hóa đơn/phiếu thu thanh toán nên chưa thể tách lịch.';
            } elseif ($model->getSoGioConLaiDeTach() <= 0.0001) {
                $reason = 'Lịch thuê này đã tách hết toàn bộ ' . round((float)$model->so_gio, 2) . ' giờ gốc.';
            }

            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Không thể tách lịch thuê',
                    'content' => '<div class="alert alert-warning mb-0"><i class="fa fa-exclamation-triangle me-1"></i>' . $reason . '</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }
            Yii::$app->session->setFlash('warning', strip_tags($reason));
            return $this->redirect(['index']);
        }

        $existingChildren = $model->getLichTachConHieuLucQuery()->all();
        $remainingHours = $model->getSoGioConLaiDeTach();

        $defaultRow = function () use ($model) {
            return [
                'id_xe' => $model->id_xe,
                'ngay_bat_dau' => $model->ngay_bat_dau,
                'gio_bat_dau' => $model->gio_bat_dau,
                'phut_bat_dau' => $model->phut_bat_dau,
                'ngay_ket_thuc' => $model->ngay_ket_thuc,
                'gio_ket_thuc' => $model->gio_ket_thuc,
                'phut_ket_thuc' => $model->phut_ket_thuc,
                'ghi_chu' => '',
            ];
        };

        $items = $request->isPost
            ? array_values((array)$request->post('TachLichItems', []))
            : (empty($existingChildren) ? [$defaultRow(), $defaultRow()] : [$defaultRow()]);

        $viewParams = [
            'model' => $model,
            'existingChildren' => $existingChildren,
            'remainingHours' => $remainingHours,
            'items' => $items,
        ];

        $formFooter = Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
            Html::button('<i class="fa fa-code-branch me-1"></i>Thực hiện tách lịch', ['class' => 'btn btn-primary', 'type' => 'submit']);

        if ($request->isAjax && $request->isGet) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => 'Tách lịch thuê #' . $model->id . ' (Còn ' . round($remainingHours, 2) . ' / ' . round((float)$model->so_gio, 2) . ' giờ)',
                'content' => $this->renderAjax('_tach_lich_form', $viewParams),
                'footer' => $formFooter,
            ];
        }

        if ($request->isPost) {
            $errors = [];
            $preparedRows = [];
            $totalNewHours = 0.0;

            if (empty($items)) {
                $errors[] = 'Vui lòng nhập ít nhất 1 lịch tách mới.';
            } else {
                foreach ($items as $idx => $row) {
                    $lineNo = $idx + 1;
                    $idXe = isset($row['id_xe']) ? (int)$row['id_xe'] : 0;
                    $ngayBd = trim((string)($row['ngay_bat_dau'] ?? ''));
                    $gioBd = trim((string)($row['gio_bat_dau'] ?? ''));
                    $phutBd = trim((string)($row['phut_bat_dau'] ?? ''));
                    $ngayKt = trim((string)($row['ngay_ket_thuc'] ?? ''));
                    $gioKt = trim((string)($row['gio_ket_thuc'] ?? ''));
                    $phutKt = trim((string)($row['phut_ket_thuc'] ?? ''));
                    $ghiChu = trim((string)($row['ghi_chu'] ?? ''));

                    if ($idXe <= 0 || $ngayBd === '' || $gioBd === '' || $phutBd === '' || $ngayKt === '' || $gioKt === '' || $phutKt === '') {
                        $errors[] = "Lịch tách #{$lineNo}: vui lòng chọn đầy đủ xe, ngày và giờ bắt đầu/kết thúc.";
                        continue;
                    }

                    $startDt = \app\custom\CustomFunc::createCustomStartDate($ngayBd, $gioBd, $phutBd);
                    $endDt = \app\custom\CustomFunc::createCustomEndDate($ngayKt, $gioKt, $phutKt);
                    if ($endDt <= $startDt) {
                        $errors[] = "Lịch tách #{$lineNo}: thời gian kết thúc phải lớn hơn thời gian bắt đầu.";
                        continue;
                    }

                    $startObj = new \DateTime($startDt);
                    $endObj = new \DateTime($endDt);
                    $interval = $startObj->diff($endObj);
                    $hours = $interval->days * 24 + $interval->h + ($interval->i / 60);
                    if ($hours <= 0) {
                        $errors[] = "Lịch tách #{$lineNo}: số giờ phải lớn hơn 0.";
                        continue;
                    }

                    foreach ($preparedRows as $prev) {
                        if ($prev['id_xe'] === $idXe && $prev['startDt'] < $endDt && $prev['endDt'] > $startDt) {
                            $errors[] = "Lịch tách #{$lineNo} và #{$prev['lineNo']} bị trùng khung giờ trên cùng 1 xe.";
                        }
                    }

                    $totalNewHours += $hours;
                    $preparedRows[] = [
                        'lineNo' => $lineNo,
                        'id_xe' => $idXe,
                        'ngay_bat_dau' => $ngayBd,
                        'gio_bat_dau' => $gioBd,
                        'phut_bat_dau' => $phutBd,
                        'ngay_ket_thuc' => $ngayKt,
                        'gio_ket_thuc' => $gioKt,
                        'phut_ket_thuc' => $phutKt,
                        'ghi_chu' => $ghiChu,
                        'startDt' => $startDt,
                        'endDt' => $endDt,
                        'hours' => $hours,
                    ];
                }

                if ($totalNewHours > ($remainingHours + 0.0001)) {
                    $errors[] = 'Tổng số giờ tách mới (' . round($totalNewHours, 2) . 'h) vượt quá quỹ giờ còn lại của lịch gốc (' . round($remainingHours, 2) . 'h).';
                }
            }

            if (empty($errors)) {
                $tx = Yii::$app->db->beginTransaction();
                $createdChildren = [];
                try {
                    $oldAttributes = $model->getAttributes();
                    if ($model->trang_thai !== LichThue::TT_TACHLICH) {
                        $model->trang_thai = LichThue::TT_TACHLICH;
                        $model->updateAttributes(['trang_thai']);
                        History::addHistoryLichThue(LichThue::MODEL_ID, $oldAttributes, $model, false);
                    }

                    foreach ($preparedRows as $pRow) {
                        $child = new LichThue();
                        $child->id_lich_goc = $model->id;
                        $child->loai_giao_vien = $model->loai_giao_vien;
                        $child->id_giao_vien = $model->id_giao_vien;
                        $child->loai_khach_hang = $model->loai_khach_hang;
                        $child->id_khach_hang = $model->id_khach_hang;
                        $child->don_gia = $model->don_gia;
                        $child->hinh_thuc_thanh_toan = $model->hinh_thuc_thanh_toan;
                        $child->trang_thai = LichThue::TT_XUATHOADON;
                        $child->id_xe = $pRow['id_xe'];
                        $child->ngay_bat_dau = $pRow['ngay_bat_dau'];
                        $child->gio_bat_dau = $pRow['gio_bat_dau'];
                        $child->phut_bat_dau = $pRow['phut_bat_dau'];
                        $child->ngay_ket_thuc = $pRow['ngay_ket_thuc'];
                        $child->gio_ket_thuc = $pRow['gio_ket_thuc'];
                        $child->phut_ket_thuc = $pRow['phut_ket_thuc'];
                        $child->ghi_chu = $pRow['ghi_chu'] !== '' ? $pRow['ghi_chu'] : ('Tách từ lịch #' . $model->id);

                        if (!$child->save()) {
                            $errors[] = "Lịch tách #{$pRow['lineNo']}: " . implode('; ', $child->getFirstErrors());
                            break;
                        }
                        $createdChildren[] = $child;
                    }

                    if (empty($errors)) {
                        $tx->commit();
                        if ($request->isAjax) {
                            Yii::$app->response->format = Response::FORMAT_JSON;
                            $listItems = [];
                            foreach ($createdChildren as $ch) {
                                $xeInfo = $ch->xe ? ('Xe ' . $ch->xe->ma_so . ' (' . $ch->xe->bien_so_xe . ')') : ('Xe #' . $ch->id_xe);
                                $listItems[] = '<li><strong>Lịch #' . $ch->id . ':</strong> ' . Html::encode($xeInfo)
                                    . ' — ' . \app\custom\CustomFunc::convertYMDHISToDMYHI($ch->thoi_gian_bat_dau)
                                    . ' đến ' . \app\custom\CustomFunc::convertYMDHISToDMYHI($ch->thoi_gian_ket_thuc)
                                    . ' (' . round((float)$ch->so_gio, 2) . 'h)</li>';
                            }
                            $summaryHtml = '<div class="alert alert-success mb-0">'
                                . '<h6 class="fw-bold mb-2"><i class="fa fa-check-circle me-1"></i>Tách lịch thành công!</h6>'
                                . '<p class="mb-2">Lịch gốc <strong>#' . $model->id . '</strong> đã chuyển sang trạng thái <strong>Tách lịch</strong> và tạo ' . count($createdChildren) . ' lịch mới (không cần lập phiếu thu mới):</p>'
                                . '<ul class="mb-2 ps-3">' . implode('', $listItems) . '</ul>'
                                . '<div class="small">Tổng giờ đã tách: <strong>' . round($model->getTongGioDaTach(), 2) . 'h</strong> / <strong>' . round((float)$model->so_gio, 2) . 'h</strong>.</div>'
                                . '</div>';

                            return [
                                'forceReload' => '#crud-datatable-pjax',
                                'title' => 'Tách lịch thuê thành công',
                                'content' => $summaryHtml,
                                'tcontent' => 'Đã tách thành công ' . count($createdChildren) . ' lịch mới từ lịch #' . $model->id . '!',
                                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                            ];
                        }
                        Yii::$app->session->setFlash('success', 'Đã tách thành công ' . count($createdChildren) . ' lịch mới!');
                        return $this->redirect(['index']);
                    }
                    $tx->rollBack();
                } catch (\Throwable $e) {
                    $tx->rollBack();
                    $errors[] = 'Lỗi hệ thống khi tách lịch: ' . $e->getMessage();
                }
            }

            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Tách lịch thuê #' . $model->id . ' (Còn ' . round($remainingHours, 2) . ' / ' . round((float)$model->so_gio, 2) . ' giờ)',
                    'content' => '<div class="alert alert-danger mb-3"><ul class="mb-0 ps-3"><li>' . implode('</li><li>', array_map([Html::class, 'encode'], $errors)) . '</li></ul></div>' .
                        $this->renderAjax('_tach_lich_form', $viewParams),
                    'footer' => $formFooter,
                ];
            }
            Yii::$app->session->setFlash('error', implode('; ', $errors));
        }

        return $this->render('_tach_lich_form', $viewParams);
    }

    /**
     * Hủy lịch thuê xe (chuyển sang trạng thái HUYLICH).
     * Chỉ cho phép hủy khi không còn lịch con hiệu lực và tổng giá trị thu tiền (thu + chi) bằng 0.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionHuyLich($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($model->trang_thai === LichThue::TT_HUYLICH) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Thông báo',
                    'content' => '<div class="alert alert-warning mb-0"><i class="fa fa-info-circle me-1"></i>Lịch thuê này đã ở trạng thái <strong>Hủy lịch</strong> trước đó.</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }
            Yii::$app->session->setFlash('warning', 'Lịch thuê này đã ở trạng thái Hủy lịch trước đó.');
            return $this->redirect(['index']);
        }

        if ($model->hasLichTachConHieuLuc()) {
            $activeChildrenCount = (int)$model->getLichTachConHieuLucQuery()->count();
            $msg = "Lịch thuê gốc #{$model->id} hiện đang có <strong>{$activeChildrenCount} lịch tách con</strong> còn hiệu lực. Vui lòng hủy toàn bộ lịch tách con trước khi hủy lịch gốc.";
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Không thể hủy lịch gốc',
                    'content' => '<div class="alert alert-danger mb-0"><i class="fa fa-exclamation-triangle me-1"></i>' . $msg . '</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }
            Yii::$app->session->setFlash('error', strip_tags($msg));
            return $this->redirect(['index']);
        }

        if (!$model->isLichTachCon()) {
            $tongThu = (float)($model->tienDaNopDuong ?? 0);
            $tongChi = (float)($model->tienDaNopAm ?? 0);
            $tongThuChi = $model->getTongThuChi();

            if (abs($tongThuChi) >= 0.0001) {
                if ($request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    $content = '<div class="alert alert-danger mb-0">'
                        . '<h6 class="fw-bold mb-2"><i class="fa fa-exclamation-triangle me-1"></i>Không thể hủy lịch thuê do tổng giá trị thu tiền (thu, chi) khác 0!</h6>'
                        . '<p class="mb-2">Chỉ được phép hủy lịch khi tổng thu/chi thực tế bằng <strong>0 đ</strong>. Vui lòng lập phiếu chi hoàn tiền (hoặc kiểm tra lại thu chi) trước khi thực hiện hủy lịch.</p>'
                        . '<ul class="mb-0 ps-3">'
                        . '<li><strong>Tổng tiền đã thu:</strong> ' . number_format($tongThu, 0, ',', '.') . ' đ</li>'
                        . '<li><strong>Tổng tiền đã chi (hoàn):</strong> ' . number_format(abs($tongChi), 0, ',', '.') . ' đ</li>'
                        . '<li><strong>Tổng thu/chi còn lại:</strong> <span class="badge bg-danger">' . number_format($tongThuChi, 0, ',', '.') . ' đ</span></li>'
                        . '</ul>'
                        . '</div>';

                    return [
                        'title' => 'Không thể hủy lịch thuê',
                        'content' => $content,
                        'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                            Html::a('<i class="fa fa-folder-open me-1"></i>Xem chi tiết / Thu chi', ['/thuexe/lich-thue/update', 'id' => $model->id], [
                                'class' => 'btn btn-primary',
                                'role' => 'modal-remote',
                            ]),
                    ];
                }
                Yii::$app->session->setFlash('error', 'Không thể hủy lịch thuê do tổng giá trị thu/chi còn lại là ' . number_format($tongThuChi, 0, ',', '.') . ' đ (phải bằng 0).');
                return $this->redirect(['index']);
            }
        }

        $formFooter = Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
            Html::button('<i class="fa fa-ban me-1"></i> Xác nhận hủy lịch', ['class' => 'btn btn-danger', 'type' => 'submit']);

        if ($request->isGet) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Hủy lịch thuê xe #' . $model->id,
                    'content' => $this->renderAjax('_huy_lich_form', ['model' => $model]),
                    'footer' => $formFooter,
                ];
            }
            return $this->render('_huy_lich_form', ['model' => $model]);
        }

        $postData = $request->post('LichThue', []);
        $lyDoHuy = isset($postData['ly_do_huy']) ? trim((string)$postData['ly_do_huy']) : '';
        $model->ly_do_huy = $lyDoHuy;

        if ($lyDoHuy === '') {
            $model->addError('ly_do_huy', 'Vui lòng nhập lý do hủy lịch.');
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Hủy lịch thuê xe #' . $model->id,
                    'content' => $this->renderAjax('_huy_lich_form', ['model' => $model]),
                    'footer' => $formFooter,
                ];
            }
            return $this->render('_huy_lich_form', ['model' => $model]);
        }

        $oldAttributes = $model->getAttributes();
        $model->trang_thai = LichThue::TT_HUYLICH;
        $model->updateAttributes(['trang_thai', 'ly_do_huy']);
        History::addHistoryLichThue(LichThue::MODEL_ID, $oldAttributes, $model, false);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'forceClose' => true,
                'forceReload' => '#crud-datatable-pjax',
                'tcontent' => $model->isLichTachCon()
                    ? 'Hủy lịch tách con thành công! Quỹ giờ đã được trả lại cho lịch gốc #' . $model->id_lich_goc . '.'
                    : 'Hủy lịch thuê thành công!',
            ];
        }

        Yii::$app->session->setFlash('success', 'Hủy lịch thuê thành công!');
        return $this->redirect(['index']);
    }

    /**
     * Thay đổi xe thuê (chỉ cho phép chọn xe cùng loại, kiểm tra trùng lịch và ghi log lịch sử).
     * Bắt buộc phân quyền route /thuexe/lich-thue/doi-xe qua GhostAccessControl.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDoiXe($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if (!in_array($model->trang_thai, LichThue::getTrangThaiHieuLuc(), true)) {
            $msg = 'Chỉ được phép đổi xe đối với lịch thuê đang có hiệu lực (<strong>Lên lịch</strong> hoặc <strong>Xuất phiếu</strong>).';
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Không thể đổi xe',
                    'content' => '<div class="alert alert-warning mb-0"><i class="fa fa-exclamation-triangle me-1"></i>' . $msg . '</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }
            Yii::$app->session->setFlash('warning', strip_tags($msg));
            return $this->redirect(['index-public']);
        }

        $xeCu = $model->xe;
        $dsXeCungLoai = $xeCu
            ? LichThue::getDsXeCamUngCungLoai($xeCu->id_loai_xe, $xeCu->id, $xeCu->phan_loai)
            : [];

        $formFooter = Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
            Html::button('<i class="fa fa-exchange-alt me-1"></i> Xác nhận đổi xe', ['class' => 'btn btn-warning', 'type' => 'submit']);

        if ($request->isGet) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Đổi xe lịch thuê #' . $model->id,
                    'content' => $this->renderAjax('doi_xe', [
                        'model' => $model,
                        'xeCu' => $xeCu,
                        'dsXeCungLoai' => $dsXeCungLoai,
                        'selectedXeId' => null,
                    ]),
                    'footer' => $formFooter,
                ];
            }
            return $this->render('doi_xe', [
                'model' => $model,
                'xeCu' => $xeCu,
                'dsXeCungLoai' => $dsXeCungLoai,
                'selectedXeId' => null,
            ]);
        }

        $postData = $request->post('LichThue', []);
        $newXeId = isset($postData['id_xe']) ? (int)$postData['id_xe'] : 0;
        $lyDoDoiXe = isset($postData['ly_do_doi_xe']) ? trim((string)$postData['ly_do_doi_xe']) : '';
        $model->ly_do_doi_xe = $lyDoDoiXe;

        $xeMoi = $newXeId > 0 ? Xe::findOne($newXeId) : null;
        if ($newXeId <= 0) {
            $model->addError('id_xe', 'Vui lòng chọn xe mới để thay đổi.');
        } elseif (!$xeMoi) {
            $model->addError('id_xe', 'Xe mới được chọn không tồn tại trong hệ thống.');
        } elseif ($xeCu && (int)$xeMoi->id === (int)$xeCu->id) {
            $model->addError('id_xe', 'Vui lòng chọn xe khác với xe hiện tại.');
        } elseif ($xeCu && ((int)$xeMoi->id_loai_xe !== (int)$xeCu->id_loai_xe || ($xeCu->phan_loai === Xe::PHANLOAI_SATHACH && $xeMoi->phan_loai !== Xe::PHANLOAI_SATHACH))) {
            $tenLoaiCu = $xeCu->loaiXe ? $xeCu->loaiXe->ten_loai_xe : 'cùng hạng';
            $model->addError('id_xe', 'Chỉ được phép đổi sang xe cùng loại (' . $tenLoaiCu . ').');
        }

        if (!$model->hasErrors()) {
            $model->id_xe = (int)$xeMoi->id;
            if ($model->save()) {
                if ($request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'forceClose' => true,
                        'forceReload' => '#crud-datatable-pjax',
                        'tcontent' => 'Đã đổi xe lịch #' . $model->id . ' sang ' . $xeMoi->tenXeShort . '!',
                    ];
                }
                Yii::$app->session->setFlash('success', 'Đã đổi xe lịch #' . $model->id . ' sang ' . $xeMoi->tenXeShort . '!');
                return $this->redirect(['index-public']);
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => 'Đổi xe lịch thuê #' . $model->id,
                'content' => $this->renderAjax('doi_xe', [
                    'model' => $model,
                    'xeCu' => $xeCu,
                    'dsXeCungLoai' => $dsXeCungLoai,
                    'selectedXeId' => $newXeId ?: null,
                ]),
                'footer' => $formFooter,
            ];
        }

        return $this->render('doi_xe', [
            'model' => $model,
            'xeCu' => $xeCu,
            'dsXeCungLoai' => $dsXeCungLoai,
            'selectedXeId' => $newXeId ?: null,
        ]);
    }

    /**
     * Delete an existing LichThue model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $this->findModel($id)->delete();

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax'];
        } else {
            /*
            *   Process for non-ajax request
            */
            return $this->redirect(['index']);
        }
    }

    /**
     * Delete multiple existing LichThue model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionBulkdelete()
    {
        $request = Yii::$app->request;
        $pks = explode(',', $request->post('pks')); // Array or selected records primary keys
        $delOk = true;
        $fList = array();
        foreach ($pks as $pk) {
            $model = $this->findModel($pk);
            try {
                $model->delete();
            } catch (\Exception $e) {
                $delOk = false;
                $fList[] = $model->id;
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'forceClose' => true,
                'forceReload' => '#crud-datatable-pjax',
                'tcontent' => $delOk == true ? 'Xóa thành công!' : ('Không thể xóa:' . implode('</br>', $fList)),
            ];
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Finds the LichThue model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return LichThue the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = LichThue::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
