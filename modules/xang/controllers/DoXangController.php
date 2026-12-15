<?php

namespace app\modules\xang\controllers;

use Yii;
use app\modules\xang\models\DoXang;
use app\modules\xang\models\CayXang;
use app\modules\xang\models\search\DoXangSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\Html;
use app\custom\CustomFunc;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * DoXangController implements the CRUD actions for DoXang model.
 */
class DoXangController extends Controller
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
                    'snap-again' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all DoXang models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DoXangSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single DoXang model.
     * @param integer $id
     * @return mixed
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
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                    Html::a('Sửa', ['update', 'id' => $id], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
            ];
        } else {
            return $this->render('view', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Creates a new DoXang model.
     * For ajax request will return json object
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new DoXang();

        // Gán giá trị mặc định lúc tạo mới
        if ($model->isNewRecord) {
            $model->nguoi_truc = (Yii::$app->user && !Yii::$app->user->isGuest) ? Yii::$app->user->id : null;
            $model->thoi_gian_thuc_hien = date('d/m/Y H:i');
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Thêm mới lượt đổ xăng",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu lại', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $model->save()) {
                $imgCount = count($model->getImageUrls());
                $imgMsg = $imgCount > 0 ? " (Đã chụp {$imgCount} ảnh từ camera cây xăng)" : '';
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Thêm mới lượt đổ xăng",
                    'content' => '<span class="text-success"><i class="fa fa-check-circle"></i> Thêm mới lượt đổ xăng thành công!' . $imgMsg . '</span>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::a('Tạo tiếp', ['create'], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
                ];
            } else {
                return [
                    'title' => "Thêm mới lượt đổ xăng",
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
     * Updates an existing DoXang model.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        // Hiển thị ngày giờ dạng dd/mm/yyyy HH:ii trong form
        if (!empty($model->thoi_gian_thuc_hien)) {
            $model->thoi_gian_thuc_hien = CustomFunc::convertYMDHISToDMYHI($model->thoi_gian_thuc_hien);
        }

        $saveWithTransaction = function () use ($model, $request) {
            if (!$model->load($request->post())) {
                return false;
            }
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    $transaction->commit();
                    return true;
                }
                $transaction->rollBack();
                return false;
            } catch (\Throwable $e) {
                $transaction->rollBack();
                throw $e;
            }
        };

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => "Cập nhật lượt đổ xăng #" . $model->id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu thay đổi', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($saveWithTransaction()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Lượt đổ xăng #" . $model->id,
                    'content' => $this->renderAjax('view', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::a('Sửa', ['update', 'id' => $id], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
                ];
            } else {
                return [
                    'title' => "Cập nhật lượt đổ xăng #" . $model->id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"]) .
                        Html::button('Lưu thay đổi', ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }
        } else {
            if ($saveWithTransaction()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }
    }

    /**
     * Delete an existing DoXang model.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if (!$model->canDelete()) {
            $label = Html::encode($model->ma_phieu ?: ('#' . $model->id));
            $msg = "Phiếu đổ xăng <strong>{$label}</strong> đã được giáo viên/tài xế xác nhận nên không thể xóa. Chỉ Superadmin mới có quyền xóa phiếu đã xác nhận!";
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Không thể xóa lượt đổ xăng',
                    'content' => '<div class="text-danger"><i class="fa fa-exclamation-triangle fa-2x align-middle me-2"></i> ' . $msg . '</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }
            Yii::$app->session->setFlash('error', strip_tags($msg));
            return $this->redirect(['index']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $model->delete();
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax'];
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Delete multiple existing DoXang models.
     * @return mixed
     */
    public function actionBulkdelete()
    {
        $request = Yii::$app->request;
        $pks = array_filter(explode(',', (string)$request->post('pks')));
        $blockedItems = [];
        $deletedCount = 0;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            foreach ($pks as $pk) {
                $model = $this->findModel($pk);
                if (!$model->canDelete()) {
                    $blockedItems[] = Html::encode($model->ma_phieu ?: ('#' . $model->id));
                    continue;
                }
                if ($model->delete()) {
                    $deletedCount++;
                }
            }
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }

        if (!empty($blockedItems)) {
            $msg = 'Không thể xóa các phiếu đã xác nhận: <strong>' . implode(', ', $blockedItems) . '</strong> (chỉ Superadmin mới có quyền xóa).';
            if ($deletedCount > 0) {
                $msg .= "<br><span class=\"text-success\">Đã xóa {$deletedCount} phiếu chưa xác nhận còn lại.</span>";
            }
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                $res = [
                    'title' => 'Thông báo xóa dữ liệu',
                    'content' => '<div class="text-danger"><i class="fa fa-exclamation-triangle fa-2x align-middle me-2"></i> ' . $msg . '</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
                if ($deletedCount > 0) {
                    $res['forceReload'] = '#crud-datatable-pjax';
                }
                return $res;
            }
            Yii::$app->session->setFlash('warning', strip_tags($msg));
            return $this->redirect(['index']);
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax'];
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Chụp lại ảnh từ API camera nếu lúc tạo mới bị thiếu ảnh
     */
    public function actionSnapAgain($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $model = $this->findModel($id);

        if ($model->chupAnhCamera()) {
            $imgCount = count($model->getImageUrls());
            return [
                'success' => true,
                'message' => "Chụp lại ảnh camera thành công ({$imgCount} ảnh)!",
                'forceReload' => '#crud-datatable-pjax'
            ];
        }

        return [
            'success' => false,
            'message' => 'Không thể kết nối đến camera hoặc cây xăng chưa cấu hình link API!'
        ];
    }

    /**
     * In trực tiếp danh sách lượt đổ xăng
     */
    public function actionPrint()
    {
        $searchModel = new DoXangSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = false; // Lấy toàn bộ theo filter

        return $this->renderPartial('print', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Xuất danh sách lượt đổ xăng ra file Excel
     */
    public function actionExport()
    {
        $searchModel = new DoXangSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = false; // Lấy toàn bộ theo filter

        $models = $dataProvider->getModels();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('NhatKyDoXang');

        // Tiêu đề báo cáo
        $sheet->mergeCells('A1:M1');
        $sheet->setCellValue('A1', 'BÁO CÁO NHẬT KÝ ĐỔ XĂNG XE');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:M2');
        $infoText = 'Ngày xuất: ' . date('d/m/Y H:i');
        if (!empty($searchModel->tu_ngay) || !empty($searchModel->den_ngay)) {
            $infoText .= ' | Khoảng thời gian: ' . ($searchModel->tu_ngay ?: '...') . ' đến ' . ($searchModel->den_ngay ?: '...');
        }
        $sheet->setCellValue('A2', $infoText);
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header bảng
        $headers = [
            'A4' => 'STT',
            'B4' => 'Mã phiếu',
            'C4' => 'Thời gian đổ',
            'D4' => 'Hàng hóa',
            'E4' => 'Biển số xe',
            'F4' => 'Hiệu xe',
            'G4' => 'Số lít',
            'H4' => 'Nhân viên lái xe',
            'I4' => 'Người trực',
            'J4' => 'Trạng thái xác nhận',
            'K4' => 'Người xác nhận',
            'L4' => 'Thời gian xác nhận',
            'M4' => 'Ghi chú / Lý do từ chối',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $headerRange = 'A4:M4';
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E9ECEF');
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $row = 5;
        $stt = 1;
        foreach ($models as $item) {
            $sheet->setCellValue('A' . $row, $stt++);
            $sheet->setCellValue('B' . $row, $item->ma_phieu ?: '');
            $sheet->setCellValue('C' . $row, $item->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($item->thoi_gian_thuc_hien)) : '');
            $sheet->setCellValue('D' . $row, $item->cayXang ? CayXang::getLoaiNhienLieuLabel($item->cayXang->loai_nhien_lieu) : '');
            $sheet->setCellValue('E' . $row, $item->xe ? $item->xe->bien_so_xe : '');
            $sheet->setCellValue('F' . $row, $item->xe ? $item->xe->hieu_xe : '');
            $sheet->setCellValue('G' . $row, $item->so_lit !== null ? (float)$item->so_lit : 0);
            $sheet->setCellValue('H' . $row, $item->nhanVien ? $item->nhanVien->ho_ten : '');
            $sheet->setCellValue('I' . $row, $item->nguoiTruc ? $item->nguoiTruc->ho_ten : '');
            $sheet->setCellValue('J' . $row, DoXang::getTrangThaiLabel($item->trang_thai_xac_nhan));
            $sheet->setCellValue('K' . $row, $item->nhanVienXacNhan ? $item->nhanVienXacNhan->ho_ten : '');
            $sheet->setCellValue('L' . $row, $item->thoi_gian_xac_nhan ? date('d/m/Y H:i', strtotime($item->thoi_gian_xac_nhan)) : '');
            $sheet->setCellValue('M' . $row, $item->noi_dung_xac_nhan ?: $item->ghi_chu);

            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('L' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $row++;
        }

        // Dòng tổng cộng số lít
        if ($row > 5) {
            $sheet->setCellValue('A' . $row, 'TỔNG CỘNG');
            $sheet->mergeCells('A' . $row . ':F' . $row);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->setCellValue('G' . $row, '=SUM(G5:G' . ($row - 1) . ')');
            $sheet->getStyle('G' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle('A' . $row . ':M' . $row)->getFont()->setBold(true);
            $row++;
        }

        // Kẻ viền bảng
        $lastRow = max(4, $row - 1);
        $sheet->getStyle('A4:M' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Auto size các cột
        foreach (range('A', 'M') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'Bao_cao_do_xang_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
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

