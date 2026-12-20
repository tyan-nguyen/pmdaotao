<?php

namespace app\modules\hocvien\controllers;

use Yii;
use app\models\HvHocVien;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\filters\AccessControl;
use app\modules\hocvien\models\search\DangKyHvSearch;
use app\modules\hocvien\models\HocVien;
use app\modules\hocvien\models\DangKyHv;
use app\modules\hocvien\models\NopHocPhi;
use yii\web\UploadedFile;
use app\custom\CustomFunc;
use yii\db\Expression;
use app\modules\hocvien\models\ThayDoiHocPhi;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use app\modules\user\models\User;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use app\modules\hocvien\services\ReportListService;

/**
 * HocVienController implements the CRUD actions for HvHocVien model.
 */
class BaoCaoController extends Controller
{
    public $freeAccessActions = [
        'rp-danh-sach-dang-ky',
        'rp-danh-sach-dang-ky-print',
        'rp-bien-ban-ban-giao',
        'rp-bien-ban-ban-giao-print',
        'rp-bien-ban-ban-giao-full-print',
        'rp-bien-ban-thay-doi-hang-print',
        'rp-bien-ban-huy-ho-so-print',
        'xuat-danh-sach-ca-excel',
    ];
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
    public function beforeAction($action)
    {
        Yii::$app->params['moduleID'] = 'Module Quản lý Học viên';
        Yii::$app->params['modelID'] = 'Đăng ký học';
        //return true;
        return parent::beforeAction($action);
    }

    /**
     * xuất excel theo mẫu báo cáo đang chọn (1, 2, 3)
     */
    public function actionXuatDanhSachCaExcel($startdate = '', $starttime = '', $enddate = '', $endtime = '', $byuser = 0, $typereport = 3, $byaddress = null, $byreceivemoney = null)
    {
        $typeReportInt = (int)$typereport;
        if (!in_array($typeReportInt, [1, 2, 3], true)) {
            $typeReportInt = 3;
        }

        $reportData = ReportListService::buildReportData(
            $startdate,
            $starttime,
            $enddate,
            $endtime,
            $byuser,
            $byaddress,
            $byreceivemoney,
            true
        );

        $model = $reportData['model'];
        $start = $reportData['start'];
        $end = $reportData['end'];
        $modelSoTienThuHo = $reportData['modelSoTienThuHo'];
        $historyByHv = $reportData['historyByHv'];

        // Load file Excel mẫu
        $template = \Yii::getAlias('@app/templates/bb_theo_ca.xlsx');
        $spreadsheet = IOFactory::load($template);
        $sheet = $spreadsheet->getActiveSheet();

        $thoiGianLabel = 'Thời gian từ ' . CustomFunc::convertYMDHISToDMYHI($start) . ' đến ' . CustomFunc::convertYMDHISToDMYHI($end)
            . ' - Nhân viên nhận hồ sơ: ' . $reportData['byUserLabel'];
        $currentUser = User::getCurrentUser();
        $nhanVienBaoCaoLabel = 'Nhân viên lập báo cáo: ' . ($currentUser ? $currentUser->getHoTen() : '');
        $tongNoLabel = 'TỔNG NỢ CÒN LẠI (tính đến ' . CustomFunc::convertYMDHISToDMYHI($end) . '): ' . number_format($reportData['tongNoConLai']);

        $sheet->setCellValue('A2', $thoiGianLabel);
        $sheet->setCellValue('A3', $nhanVienBaoCaoLabel);
        $sheet->setCellValue('A4', $tongNoLabel);

        // Điều chỉnh tiêu đề cột F..L khi xuất theo Mẫu 1 hoặc Mẫu 2 (không có cột Khóa học, thêm cột Diễn giải)
        if ($typeReportInt === 1 || $typeReportInt === 2) {
            foreach (['F5:F6', 'G5:I5', 'J5:L5'] as $mergedRange) {
                if (isset($sheet->getMergeCells()[$mergedRange])) {
                    $sheet->unmergeCells($mergedRange);
                }
            }
            $sheet->duplicateStyle($sheet->getStyle('G5'), 'F5:K5');
            $sheet->duplicateStyle($sheet->getStyle('G6'), 'F6:K6');
            $sheet->duplicateStyle($sheet->getStyle('F5'), 'L5:L6');

            $sheet->mergeCells('F5:H5');
            $sheet->mergeCells('I5:K5');
            $sheet->mergeCells('L5:L6');

            $sheet->setCellValue('F5', 'Thanh toán Lần 1');
            $sheet->setCellValue('I5', 'Thanh toán Lần 2');
            $sheet->setCellValue('L5', 'Diễn giải');
            $sheet->setCellValue('F6', 'TM');
            $sheet->setCellValue('G6', 'TTTK');
            $sheet->setCellValue('H6', 'CK (Giảm)');
            $sheet->setCellValue('I6', 'TM');
            $sheet->setCellValue('J6', 'TTTK');
            $sheet->setCellValue('K6', 'CK (Giảm)');
            $sheet->setCellValue('L6', null);
        }

        $data = [];
        foreach ($model as $indexCt => $item) {
            $itemHis = ReportListService::getPriorHistory($historyByHv, (int)$item->id_hoc_vien, (int)$item->id);
            $numHis = count($itemHis);

            $dataChild = [];
            $dataChild[] = $indexCt + 1;
            $dataChild[] = $item->ma_so_phieu == null ? '' : CustomFunc::fillNumber($item->ma_so_phieu);
            $dataChild[] = $item->hocVien ? $item->hocVien->ho_ten : '';
            $dataChild[] = $item->hocVien ? $item->hocVien->so_cccd : '';
            $dataChild[] = ($item->hocVien && $item->hocVien->hang) ? $item->hocVien->hang->ten_hang : '';

            if ($typeReportInt === 3) {
                $dataChild[] = ($item->hocVien && $item->hocVien->khoaHoc) ? $item->hocVien->khoaHoc->ten_khoa_hoc : '';
            }

            $historyCells = self::buildExcelHistoryCells($itemHis, $numHis, $typeReportInt === 1);
            foreach ($historyCells as $cellVal) {
                $dataChild[] = $cellVal;
            }

            if ($typeReportInt === 1 || $typeReportInt === 2) {
                $dataChild[] = $item->loaiNop;
            }

            $dataChild[] = $item->hinh_thuc_thanh_toan == 'TM' ? $item->so_tien_nop : '';
            $dataChild[] = $item->hinh_thuc_thanh_toan == 'CK' ? $item->so_tien_nop : '';
            $dataChild[] = $item->chiet_khau;
            $dataChild[] = $item->so_tien_con_lai;
            $dataChild[] = $item->so_tien_thu_ho;
            $dataChild[] = $item->nguoiTao ? $item->nguoiTao->ho_ten : '';

            $data[] = $dataChild;
        }

        $startRow = 7;
        $rowCount = count($data);
        if ($rowCount > 0) {
            $sheet->fromArray($data, null, 'A' . $startRow, true);
        }
        $row = $startRow + $rowCount;

        // Dòng tổng cuối bảng
        $sheet->setCellValue('L' . $row, 'TỔNG');
        if ($rowCount > 0) {
            $sheet->setCellValue('M' . $row, '=SUM(M7:M' . ($row - 1) . ')');
            $sheet->setCellValue('N' . $row, '=SUM(N7:N' . ($row - 1) . ')');
            $sheet->setCellValue('O' . $row, '=SUM(O7:O' . ($row - 1) . ')');
        } else {
            $sheet->setCellValue('M' . $row, 0);
            $sheet->setCellValue('N' . $row, 0);
            $sheet->setCellValue('O' . $row, 0);
        }
        $sheet->setCellValue('Q' . $row, $modelSoTienThuHo);

        // Number format
        $numberRange = ($typeReportInt === 3) ? ('G7:Q' . $row) : ('F7:Q' . $row);
        $sheet->getStyle($numberRange)
            ->getNumberFormat()
            ->setFormatCode('#,##0');

        // Format dòng tổng thành in đậm
        $sheet->getStyle('A' . $row . ':R' . $row)->getFont()->setBold(true);

        // Kẻ border toàn bảng
        $sheet->getStyle('A7:R' . $row)->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

        // Tối ưu AutoSize: chỉ chạy khi số dòng vừa phải; bảng lớn dùng độ rộng chuẩn để xuất nhanh
        if ($rowCount <= 300) {
            foreach (range('A', 'R') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        } else {
            $fixedWidths = [
                'A' => 7, 'B' => 13, 'C' => 24, 'D' => 16, 'E' => 16, 'F' => 18,
                'G' => 12, 'H' => 12, 'I' => 12, 'J' => 12, 'K' => 12, 'L' => 16,
                'M' => 15, 'N' => 15, 'O' => 14, 'P' => 14, 'Q' => 15, 'R' => 22,
            ];
            foreach ($fixedWidths as $col => $width) {
                $sheet->getColumnDimension($col)->setAutoSize(false);
                $sheet->getColumnDimension($col)->setWidth($width);
            }
        }

        // Dọn sạch output buffer
        if (ob_get_length()) {
            ob_end_clean();
        }

        // Gửi header thủ công để ép download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="bao_cao_thu_chi_hoc_phi.xlsx"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        // Xuất file
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Trả về đúng 6 ô lịch sử thanh toán (Lần 1 + Lần 2) cho 1 dòng Excel, giữ nguyên logic theo mẫu.
     *
     * @param array $itemHis
     * @param int $numHis
     * @param bool $onlyUpToTwoHistory Mẫu 1 chỉ hiển thị khi tổng số lần nộp trước <= 2
     * @return array
     */
    private static function buildExcelHistoryCells(array $itemHis, $numHis, $onlyUpToTwoHistory = false)
    {
        if ($numHis === 0 || ($onlyUpToTwoHistory && $numHis > 2) || (!$onlyUpToTwoHistory && $numHis > 5)) {
            return ['', '', '', '', '', ''];
        }

        $skipCount = 0;
        if ($numHis === 3) {
            $skipCount = 1;
        } elseif ($numHis === 4) {
            $skipCount = 2;
        } elseif ($numHis === 5) {
            $skipCount = 3;
        }

        $cells = [];
        foreach ($itemHis as $indexHis => $iHis) {
            if ($indexHis < $skipCount) {
                continue;
            }
            if ($iHis['hinh_thuc_thanh_toan'] == 'TM') {
                $cells[] = $iHis['so_tien_nop'];
                $cells[] = '';
            } elseif ($iHis['hinh_thuc_thanh_toan'] == 'CK') {
                $cells[] = '';
                $cells[] = $iHis['so_tien_nop'];
            } else {
                $cells[] = '';
                $cells[] = '';
            }
            $cells[] = ($iHis['chiet_khau'] > 0) ? $iHis['chiet_khau'] : '';
        }

        while (count($cells) < 6) {
            $cells[] = '';
        }
        return array_slice($cells, 0, 6);
    }

    /**
     * in biên bản thay đổi hạng
     * @param unknown $idbb
     * @return \yii\web\Response
     */
    public function actionRpBienBanThayDoiHangPrint($idbb)
    {
        $model = ThayDoiHocPhi::findOne($idbb);
        $content = $this->renderPartial('rp_bien_ban_ban_thay_doi_hang_print', [
            'model' => $model
        ]);

        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);
    }
    /**
     * in biên bản hủy hồ sơ
     * @param unknown $idhv
     * @return \yii\web\Response
     */
    public function actionRpBienBanHuyHoSoPrint($idhv)
    {
        $model = DangKyHv::findOne($idhv);
        $content = $this->renderPartial('rp_bien_ban_huy_ho_so_print', [
            'model' => $model
        ]);

        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);
    }
    /**
     * in danh sách theo ca
     */
    public function actionRpDanhSachDangKy()
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return [
                'title' => "Báo cáo danh sách học viên",
                'content' => $this->renderAjax('rp_danh_sach_dang_ky', []),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
            ];
        }
    }

    public function actionRpDanhSachDangKyPrint($startdate, $starttime, $enddate, $endtime, $byuser = 0, $byhocphi = 'all', $sortby = 'date', $byhangdaotao = NULL, $typereport = 0, $byaddress = null) //0 for all
    {
        if ($byuser == null) {
            $byuser = 0;
        }
        $start = CustomFunc::convertDMYToYMD($startdate) . ' ' . $starttime;
        $end = CustomFunc::convertDMYToYMD($enddate) . ' ' . $endtime;;

        // $start = '2025-03-31 06:00:00';
        //$end = '2025-04-01 11:00:00';
        $query = HocVien::find()->alias('t');
        //if($byhocphi != 'all'){
        $query = $query->select(['t.*', '(SELECT SUM(i.so_tien_nop) FROM hv_nop_hoc_phi AS i WHERE t.id = i.id_hoc_vien) as tongtiennop']);
        //}        
        $query = $query->andFilterWhere(['>=', 't.thoi_gian_tao', new Expression("STR_TO_DATE('" . $start . "','%Y-%m-%d %H:%i:%s')")]);
        $query = $query->andFilterWhere(['<=', 't.thoi_gian_tao', new Expression("STR_TO_DATE('" . $end . "','%Y-%m-%d %H:%i:%s')")]);
        if ($byuser > 0) {
            $query = $query->andFilterWhere(['t.nguoi_tao' => $byuser]);
        }
        if ($byhocphi != 'all') {
            if ($byhocphi == 'danop') {
                $query = $query->andFilterWhere(['>', '(SELECT SUM(i.so_tien_nop) FROM hv_nop_hoc_phi AS i WHERE t.id = i.id_hoc_vien)', 2000000]);
            } else if ($byhocphi == 'coc') {
                $query = $query->andFilterWhere(['<=', '(SELECT SUM(i.so_tien_nop) FROM hv_nop_hoc_phi AS i WHERE t.id = i.id_hoc_vien)', 2000000]);
            }
        }

        if ($byhangdaotao != NULL) {
            $query = $query->andFilterWhere(['t.id_hang' => $byhangdaotao]);
        }

        if ($byaddress != NULL) {
            // $byaddress = strtoupper($byaddress);
            $query = $query->andFilterWhere(['t.noi_dang_ky' => $byaddress]);
        }

        $model = $query->all();
        $modelCount = $query->count();


        if ($typereport == 0) {
            $content = $this->renderPartial('rp_danh_sach_dang_ky_print', [
                'model' => $model,
                'start' => $start,
                'end' => $end,
                'modelCount' => $modelCount,
                'byuser' => $byuser,
                'byhangdaotao' => $byhangdaotao,
                'byaddress' => $byaddress
            ]);
        }
        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);
    }

    /**
     * in danh sách theo ca
     */
    public function actionRpBienBanBanGiao()
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return [
                'title' => "Biên bản bàn giao hồ sơ học viên",
                'content' => $this->renderAjax('rp_bien_ban_ban_giao', []),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
            ];
        }
    }

    public function actionRpBienBanBanGiaoPrint($startdate, $starttime, $enddate, $endtime, $byuser = 0, $sortby = 'ngay', $byhangdaotao = NULL, $typereport = 0, $byaddress = NULL, $bykhoa = NULL) //0 for all
    {
        if ($byuser == null) {
            $byuser = 0;
        }
        $start = CustomFunc::convertDMYToYMD($startdate) . ' ' . $starttime;
        $end = CustomFunc::convertDMYToYMD($enddate) . ' ' . $endtime;;

        // $start = '2025-03-31 06:00:00';
        //$end = '2025-04-01 11:00:00';
        $query = HocVien::find()->alias('t');
        //if($byhocphi != 'all'){
        /* $query = $query->select(['t.*', '(SELECT SUM(i.so_tien_nop) FROM hv_nop_hoc_phi AS i WHERE t.id = i.id_hoc_vien) as tongtiennop']); */
        //}

        $query = $query->andFilterWhere(['>=', 't.thoi_gian_hoan_thanh_ho_so', new Expression("STR_TO_DATE('" . $start . "','%Y-%m-%d %H:%i:%s')")]);
        $query = $query->andFilterWhere(['<=', 't.thoi_gian_hoan_thanh_ho_so', new Expression("STR_TO_DATE('" . $end . "','%Y-%m-%d %H:%i:%s')")]);
        if ($byuser > 0) {
            $query = $query->andFilterWhere(['t.nguoi_tao' => $byuser]);
        }

        if ($byhangdaotao != NULL) {
            $query = $query->andFilterWhere(['t.id_hang' => $byhangdaotao]);
        }

        if ($byaddress != NULL) {
            //$byaddress = strtoupper($byaddress);
            $query = $query->andFilterWhere(['t.noi_dang_ky' => $byaddress]);
        }
        if ($bykhoa != NULL) {
            //$byaddress = strtoupper($byaddress);
            $query = $query->andFilterWhere(['t.id_khoa_hoc' => $bykhoa]);
        }
        //loại bỏ hồ sơ hủy
        $query->andFilterWhere(['t.huy_ho_so' => 0]);
        $model = $query->all();
        $modelCount = $query->count();

        if ($sortby == null)
            $sortby = 'ngay';
        if ($sortby == 'hang') {
            $model = $query->orderBy(['t.id_hang' => SORT_ASC, 't.thoi_gian_hoan_thanh_ho_so' => SORT_ASC])->all();
        } else if ($sortby == 'ngay') {
            $model = $query->orderBy(['t.thoi_gian_hoan_thanh_ho_so' => SORT_ASC])->all();
        }




        if ($typereport == 0) {
            $content = $this->renderPartial('rp_bien_ban_ban_giao_print', [
                'model' => $model,
                'start' => $start,
                'end' => $end,
                'modelCount' => $modelCount,
                'byuser' => $byuser,
                'byhangdaotao' => $byhangdaotao,
                'sortby' => $sortby,
                'byaddress' => $byaddress,
                'bykhoa' => $bykhoa
            ]);
        }
        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);
    }

    public function actionRpBienBanBanGiaoFullPrint($startdate, $starttime, $enddate, $endtime, $byuser = 0, $sortby = 'ngay', $byhangdaotao = NULL, $typereport = 0, $byaddress = NULL, $bykhoa = NULL) //0 for all
    {
        if ($byuser == null) {
            $byuser = 0;
        }
        $start = CustomFunc::convertDMYToYMD($startdate) . ' ' . $starttime;
        $end = CustomFunc::convertDMYToYMD($enddate) . ' ' . $endtime;

        if ($typereport == 0) {
            $content = $this->renderPartial('rp_bien_ban_ban_giao_full_print', [
                'start' => $start,
                'end' => $end,
                'byuser' => $byuser,
                'byhangdaotao' => $byhangdaotao,
                'sortby' => $sortby,
                'byaddress' => $byaddress,
                'bykhoa' => $bykhoa
            ]);
        }
        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);
    }
}
