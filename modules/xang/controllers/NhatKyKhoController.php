<?php

namespace app\modules\xang\controllers;

use Yii;
use app\modules\xang\models\NhatKyKhoXang;
use app\modules\xang\models\search\NhatKyKhoXangSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\Html;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * NhatKyKhoController quản lý lịch sử biến động kho xăng dầu (Nhập kho, Kiểm kê, Xuất đổ xăng)
 */
class NhatKyKhoController extends Controller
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
                ],
            ],
        ];
    }

    /**
     * Danh sách lịch sử biến động kho
     */
    public function actionIndex()
    {
        $searchModel = new NhatKyKhoXangSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Xem chi tiết biến động kho
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Chi tiết biến động kho #" . $model->id,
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
     * In danh sách biến động kho theo bộ lọc
     */
    public function actionPrint()
    {
        $this->layout = false;
        $searchModel = new NhatKyKhoXangSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = false;

        return $this->render('print', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Xuất Excel báo cáo biến động kho theo bộ lọc
     */
    public function actionExport()
    {
        $searchModel = new NhatKyKhoXangSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = false;
        $models = $dataProvider->getModels();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Nhật ký kho xăng dầu');

        // Tiêu đề báo cáo
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'BÁO CÁO LỊCH SỬ BIẾN ĐỘNG KHO XĂNG DẦU');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:K2');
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
            'B4' => 'Thời gian',
            'C4' => 'Cây xăng',
            'D4' => 'Loại nhiên liệu',
            'E4' => 'Loại thao tác',
            'F4' => 'Tồn trước (lít)',
            'G4' => 'Số lít biến động',
            'H4' => 'Tồn sau (lít)',
            'I4' => 'Số chứng từ / Hóa đơn',
            'J4' => 'Người thực hiện',
            'K4' => 'Ghi chú / Diễn giải',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $headerRange = 'A4:K4';
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E9ECEF');
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $row = 5;
        $stt = 1;
        foreach ($models as $item) {
            $sheet->setCellValue('A' . $row, $stt++);
            $sheet->setCellValue('B' . $row, $item->thoi_gian_thuc_hien ? date('d/m/Y H:i', strtotime($item->thoi_gian_thuc_hien)) : '');
            $sheet->setCellValue('C' . $row, $item->cayXang ? $item->cayXang->ten_cay_xang : '');
            $sheet->setCellValue('D' . $row, ($item->cayXang && $item->cayXang->loai_nhien_lieu) ? \app\modules\xang\models\CayXang::getLoaiNhienLieuLabel($item->cayXang->loai_nhien_lieu) : '');
            $sheet->setCellValue('E' . $row, NhatKyKhoXang::getLoaiThaoTacLabel($item->loai_thao_tac));
            $sheet->setCellValue('F' . $row, (float)$item->so_ton_truoc);
            $sheet->setCellValue('G' . $row, (float)$item->so_lit_thay_doi);
            $sheet->setCellValue('H' . $row, (float)$item->so_ton_sau);
            $sheet->setCellValue('I' . $row, $item->ma_chung_tu ?: '');
            $sheet->setCellValue('J' . $row, $item->nguoiThucHien ? $item->nguoiThucHien->ho_ten : '');
            $sheet->setCellValue('K' . $row, $item->ghi_chu ?: '');

            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle('G' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle('H' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $row++;
        }

        // Kẻ viền bảng
        $lastRow = max(4, $row - 1);
        $sheet->getStyle('A4:K' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Auto size các cột
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'Nhat_ky_kho_xang_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Finds the NhatKyKhoXang model based on its primary key value.
     */
    protected function findModel($id)
    {
        if (($model = NhatKyKhoXang::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('Trang yêu cầu không tồn tại.');
        }
    }
}

