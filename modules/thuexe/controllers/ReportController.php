<?php

namespace app\modules\thuexe\controllers;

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
use app\modules\banhang\models\HoaDon;
use app\modules\banhang\models\HoaDonChiTiet;
use app\modules\thuexe\models\PhieuThu;
use app\modules\thuexe\models\LichThue;
use app\modules\thuexe\models\Xe;
use app\models\PtxXeLuotRaVao;
/**
 * HocVienController implements the CRUD actions for HvHocVien model.
 */
class ReportController extends Controller
{
    public $freeAccessActions = [
        'rp-theo-ca',
        'rp-theo-ca-hang-hoa-print',
        'rp-theo-ca-hoa-don-print',
        'rp-gio-xe-chay',
        'rp-gio-xe-chay-print',
    ];
    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            'ghost-access'=> [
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
     * in danh sách theo ca
     */
    public function actionRpTheoCa(){
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;            
            return [
                'title' => "Báo cáo danh sách theo ca",
                'content' => $this->renderAjax('rp_theo_ca', [
                    
                ]),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
            ];
        }
    }
    
    public function actionRpTheoCaHangHoaPrint($startdate = '', $starttime = '', $enddate = '', $endtime = '', $byuser = 0, $sortby = 'ngay', $mode = 'print')//1 for show hang hoa
    {
        if ($byuser == null) {
            $byuser = 0;
        }
        $startdate = trim((string)$startdate) !== '' ? trim((string)$startdate) : date('d/m/Y');
        $enddate = trim((string)$enddate) !== '' ? trim((string)$enddate) : date('d/m/Y');
        if (trim((string)$starttime) === '')
            $starttime = '00:00:00';
        if (trim((string)$endtime) === '')
            $endtime = '23:59:59';
        $start = CustomFunc::convertDMYToYMD($startdate) . ' ' . $starttime;
        $end = CustomFunc::convertDMYToYMD($enddate) . ' ' . $endtime;
        
        $query = PhieuThu::find()->alias('t');
        //$query->joinWith(['donHang as dh']);
        $query->select([
            't.*', 
            'SUM(t.so_tien) AS tongTienNop',
            'SUM(t.chiet_khau) AS tongChietKhau',
            new Expression("SUM(CASE WHEN t.hinh_thuc_thanh_toan = 'TM' THEN t.so_tien ELSE 0 END) AS tongTienMat"),
            new Expression("SUM(CASE WHEN t.hinh_thuc_thanh_toan = 'CK' THEN t.so_tien ELSE 0 END) AS tongChuyenKhoan"),
            //'SUM(t.chiet_khau) as tongChietKhauSanPham'
        ]);
        $query->innerJoinWith(['lichThue as lt']);
        
        $query=$query->andFilterWhere(['>=', 't.thoi_gian_tao', new Expression("STR_TO_DATE('".$start."','%Y-%m-%d %H:%i:%s')")]);
        $query=$query->andFilterWhere(['<=', 't.thoi_gian_tao', new Expression("STR_TO_DATE('".$end."','%Y-%m-%d %H:%i:%s')")]);
       
        if($byuser>0){
            $query = $query->andFilterWhere(['t.nguoi_tao' => $byuser]);
        }
        
        $query->groupBy(['lt.id_xe']);
        
        
        
        
        
                
        /* $query = HoaDon::find()->alias('t');
        
        $query=$query->andFilterWhere(['>=', 't.ngay_xuat', new Expression("STR_TO_DATE('".$start."','%Y-%m-%d %H:%i:%s')")]);
        $query=$query->andFilterWhere(['<=', 't.ngay_xuat', new Expression("STR_TO_DATE('".$end."','%Y-%m-%d %H:%i:%s')")]); */
        
        
        $model=$query->all();
        //$modelCount=$query->count();
        
        /* if($sortby==null)
            $sortby = 'ngay';
        if($sortby == 'sohd'){
            $model=$query->orderBy(['t.so_don_hang'=>SORT_ASC, 't.ngay_xuat'=>SORT_ASC])->all();
        } else if($sortby == 'ngay'){
            $model=$query->orderBy(['t.ngay_xuat'=>SORT_ASC])->all();
        } */
            
        $content = $this->renderPartial('rp_theo_ca_hang_hoa_print', [
            'model' => $model,
            'start'=>$start,
            'end'=>$end,
            //'modelCount'=>$modelCount,
            'byuser' => $byuser,
            'sortby'=>$sortby,
            'mode' => $mode === 'preview' ? 'preview' : 'print',
        ]);
            
        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);
    }
    public function actionRpTheoCaHoaDonPrint($startdate = '', $starttime = '', $enddate = '', $endtime = '', $byuser = 0, $sortby = 'ngay', $mode = 'print')//0 for show hoa don
    {
        if ($byuser == null) {
            $byuser = 0;
        }
        $startdate = trim((string)$startdate) !== '' ? trim((string)$startdate) : date('d/m/Y');
        $enddate = trim((string)$enddate) !== '' ? trim((string)$enddate) : date('d/m/Y');
        if (trim((string)$starttime) === '')
            $starttime = '00:00:00';
        if (trim((string)$endtime) === '')
            $endtime = '23:59:59';
        $start = CustomFunc::convertDMYToYMD($startdate) . ' ' . $starttime;
        $end = CustomFunc::convertDMYToYMD($enddate) . ' ' . $endtime;

        $query = PhieuThu::find()->alias('t')
            ->with(['lichThue.xe.loaiXe']);
        
        $query=$query->andFilterWhere(['>=', 't.thoi_gian_tao', new Expression("STR_TO_DATE('".$start."','%Y-%m-%d %H:%i:%s')")]);
        $query=$query->andFilterWhere(['<=', 't.thoi_gian_tao', new Expression("STR_TO_DATE('".$end."','%Y-%m-%d %H:%i:%s')")]);
        if($byuser>0){
            $query = $query->andFilterWhere(['t.nguoi_tao' => $byuser]);
        }
        
        if($sortby==null)
            $sortby = 'ngay';
        if($sortby == 'sohd'){
            $query->orderBy(['t.ma_so_phieu'=>SORT_ASC, 't.thoi_gian_tao'=>SORT_ASC]);
        } else if($sortby == 'ngay'){
            $query->orderBy(['t.thoi_gian_tao'=>SORT_ASC]);
        }

        $model = $query->all();
        $modelCount = count($model);

        $content = $this->renderPartial('rp_theo_ca_hoa_don_print', [
            'model' => $model,
            'start'=>$start,
            'end'=>$end,
            'modelCount'=>$modelCount,
            'byuser' => $byuser,
            'sortby'=>$sortby,
            'mode' => $mode === 'preview' ? 'preview' : 'print',
        ]);
            
        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);            
    }
    
    /**
     * in danh sách theo ca
     */
    public function actionRpTheoXe(){
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Báo cáo doanh thu theo xe",
                'content' => $this->renderAjax('rp_theo_xe', []),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => "modal"])
            ];
        }
    }
    
    public function actionRpTheoXePrint($startdate = '', $starttime = '', $enddate = '', $endtime = '', $loaibaocao = 0, $mode = 'print')
    {        
        $startdate = trim((string)$startdate) !== '' ? trim((string)$startdate) : date('d/m/Y');
        $enddate = trim((string)$enddate) !== '' ? trim((string)$enddate) : date('d/m/Y');
        if (trim((string)$starttime) === '')
            $starttime = '00:00:00';
        if (trim((string)$endtime) === '')
            $endtime = '23:59:59';
        $start = CustomFunc::convertDMYToYMD($startdate) . ' ' . $starttime;
        $end = CustomFunc::convertDMYToYMD($enddate) . ' ' . $endtime;
        
        $query = LichThue::find()->alias('t');
        // Chỉ tổng hợp theo lịch gốc (bao gồm cả CHODOILICH, TACHLICH), loại trừ HUYLICH và lịch tách con để không tính trùng
        $query->andWhere(['t.id_lich_goc' => null]);
        $query->andWhere(['or', ['t.trang_thai' => null], ['!=', 't.trang_thai', LichThue::TT_HUYLICH]]);

        $query->select([
            't.*',
            'SUM(t.so_gio) AS tongGio',
            'SUM(t.so_gio * t.don_gia) AS tongTienGio',
        ]);
       
        if($loaibaocao == 0){
            $query->andFilterWhere(['>=', 't.thoi_gian_bat_dau', new Expression("STR_TO_DATE('".$start."','%Y-%m-%d %H:%i:%s')")]);
            $query->andFilterWhere(['<=', 't.thoi_gian_bat_dau', new Expression("STR_TO_DATE('".$end."','%Y-%m-%d %H:%i:%s')")]);
        }
        $query->groupBy(['t.id_xe']);
        $query->orderBy('SUM(t.so_gio) DESC');
        
        $model=$query->all();
        
        $content = $this->renderPartial('rp_theo_xe_print', [
            'model' => $model,
            'start'=>$start,
            'end'=>$end,
            'loaibaocao'=>$loaibaocao,
            'mode' => $mode === 'preview' ? 'preview' : 'print',
        ]);
        
        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);
    }

    /**
     * Mở popup thống kê giờ xe chạy thực tế theo khoảng thời gian.
     */
    public function actionRpGioXeChay()
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => 'Thống kê giờ xe chạy',
                'content' => $this->renderAjax('rp_gio_xe_chay', []),
                'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
            ];
        }
        return $this->render('rp_gio_xe_chay', []);
    }

    /**
     * Thống kê tổng số lượt và tổng giờ chạy của các xe có phát sinh lịch hiệu lực trong khoảng thời gian.
     * Nếu $use_camera = 1 sẽ tổng hợp thêm số liệu từ camera đếm xe (ptx_xe_luot_ra_vao - cổng sân cảm biến).
     * Nếu $use_gps = 1 sẽ gọi thêm MID API /api/v2/reports/playback theo imei_gps của các xe.
     */
    public function actionRpGioXeChayPrint($startdate = '', $starttime = '', $enddate = '', $endtime = '', $mode = 'preview', $use_camera = 0, $use_gps = 0, $sort_by = 'gio_desc')
    {
        $startTimeClean = trim((string)$starttime);
        if ($startTimeClean === '') {
            $startTimeClean = '00:00:00';
        } elseif (strlen($startTimeClean) === 5) {
            $startTimeClean .= ':00';
        }

        $endTimeClean = trim((string)$endtime);
        if ($endTimeClean === '') {
            $endTimeClean = '23:59:59';
        } elseif (strlen($endTimeClean) === 5) {
            $endTimeClean .= ':59';
        }

        $startYmd = trim((string)$startdate) !== '' ? CustomFunc::convertDMYToYMD(trim((string)$startdate)) : date('Y-m-d');
        $endYmd = trim((string)$enddate) !== '' ? CustomFunc::convertDMYToYMD(trim((string)$enddate)) : date('Y-m-d');

        $start = $startYmd . ' ' . $startTimeClean;
        $end = $endYmd . ' ' . $endTimeClean;

        $lichRows = LichThue::find()->alias('t')
            ->select([
                't.id_xe',
                'COUNT(t.id) AS soLuot',
                'SUM(t.so_gio) AS tongGio',
            ])
            // Chỉ thống kê các lịch có hiệu lực sử dụng xe thực tế (tránh tính lịch hủy, chờ đổi lịch và lịch cha đã tách)
            ->andWhere(['t.trang_thai' => LichThue::getTrangThaiHieuLuc()])
            ->andWhere(['>=', 't.thoi_gian_bat_dau', $start])
            ->andWhere(['<=', 't.thoi_gian_bat_dau', $end])
            ->groupBy(['t.id_xe'])
            ->asArray()
            ->all();

        $rowsByXe = [];
        $makeEmptyRow = function ($xeId) {
            return [
                'id_xe' => $xeId,
                'so_luot' => 0,
                'tong_gio' => 0.0,
                'cam_luot_tong' => 0,
                'cam_luot_hoan_thanh' => 0,
                'cam_tong_phut' => 0,
                'gps_ok' => null,
                'gps_acc_seconds' => 0,
                'gps_moving_seconds' => 0,
                'gps_distance_km' => 0.0,
                'gps_error' => null,
            ];
        };

        foreach ($lichRows as $r) {
            $xeId = (int)$r['id_xe'];
            if ($xeId <= 0) {
                continue;
            }
            $row = $makeEmptyRow($xeId);
            $row['so_luot'] = (int)$r['soLuot'];
            $row['tong_gio'] = (float)$r['tongGio'];
            $rowsByXe[$xeId] = $row;
        }

        $useCamera = ((int)$use_camera === 1);
        if ($useCamera) {
            $camRows = PtxXeLuotRaVao::find()
                ->select([
                    'id_xe',
                    'COUNT(id) AS camLuotTong',
                    new Expression("SUM(CASE WHEN trang_thai = 'HOAN_THANH' THEN 1 ELSE 0 END) AS camLuotHoanThanh"),
                    new Expression("SUM(CASE WHEN trang_thai = 'HOAN_THANH' THEN COALESCE(so_phut_o_ngoai, 0) ELSE 0 END) AS camTongPhut"),
                ])
                ->andWhere(['is_deleted' => 0])
                ->andWhere(['not', ['id_xe' => null]])
                ->andWhere([
                    'or',
                    ['like', 'camera_di', 'cong_san_cam_bien'],
                    ['like', 'camera_ve', 'cong_san_cam_bien'],
                ])
                ->andWhere(['>=', new Expression('COALESCE(thoi_gian_di, thoi_gian_ve)'), $start])
                ->andWhere(['<=', new Expression('COALESCE(thoi_gian_di, thoi_gian_ve)'), $end])
                ->groupBy(['id_xe'])
                ->asArray()
                ->all();

            foreach ($camRows as $c) {
                $xeId = (int)$c['id_xe'];
                if ($xeId <= 0) {
                    continue;
                }
                if (!isset($rowsByXe[$xeId])) {
                    $rowsByXe[$xeId] = $makeEmptyRow($xeId);
                }
                $rowsByXe[$xeId]['cam_luot_tong'] = (int)$c['camLuotTong'];
                $rowsByXe[$xeId]['cam_luot_hoan_thanh'] = (int)$c['camLuotHoanThanh'];
                $rowsByXe[$xeId]['cam_tong_phut'] = (int)$c['camTongPhut'];
            }
        }

        $useGps = ((int)$use_gps === 1);
        $gpsWarning = null;
        if ($useGps) {
            $startTs = strtotime($start);
            $endTs = strtotime($end);
            if ($startTs === false || $endTs === false || $endTs < $startTs) {
                $gpsWarning = 'Khoảng thời gian không hợp lệ để truy vấn định vị GPS.';
            } elseif (($endTs - $startTs) > 7 * 86400) {
                $gpsWarning = 'Khi lấy theo định vị GPS, vui lòng chọn khoảng thời gian tối đa 7 ngày để tránh quá tải API.';
            } else {
                $gpsVehicles = Xe::find()
                    ->with(['loaiXe'])
                    ->where(['not', ['imei_gps' => null]])
                    ->andWhere(['!=', 'imei_gps', ''])
                    ->all();

                $imeis = [];
                foreach ($gpsVehicles as $gv) {
                    $imei = trim((string)$gv->imei_gps);
                    if ($imei !== '') {
                        $imeis[] = $imei;
                    }
                }

                try {
                    $gpsResults = Yii::$app->midApi->fetchPlaybackBatch($imeis, $startTs, $endTs, 8);
                    foreach ($gpsVehicles as $gv) {
                        $xeId = (int)$gv->id;
                        $imei = trim((string)$gv->imei_gps);
                        $res = $gpsResults[$imei] ?? null;
                        if ($res === null) {
                            continue;
                        }
                        $hasGpsActivity = $res['ok'] && ($res['acc_seconds'] > 0 || $res['moving_seconds'] > 0 || $res['distance_km'] > 0);
                        if (!isset($rowsByXe[$xeId]) && !$hasGpsActivity) {
                            continue;
                        }
                        if (!isset($rowsByXe[$xeId])) {
                            $rowsByXe[$xeId] = $makeEmptyRow($xeId);
                        }
                        $rowsByXe[$xeId]['gps_ok'] = $res['ok'];
                        $rowsByXe[$xeId]['gps_acc_seconds'] = (int)$res['acc_seconds'];
                        $rowsByXe[$xeId]['gps_moving_seconds'] = (int)$res['moving_seconds'];
                        $rowsByXe[$xeId]['gps_distance_km'] = (float)$res['distance_km'];
                        $rowsByXe[$xeId]['gps_error'] = $res['error'];
                    }
                } catch (\Throwable $e) {
                    $gpsWarning = 'Không thể kết nối API định vị MID: ' . $e->getMessage();
                }
            }
        }

        $xeMap = !empty($rowsByXe)
            ? Xe::find()->with(['loaiXe'])->where(['id' => array_keys($rowsByXe)])->indexBy('id')->all()
            : [];

        $rows = array_values($rowsByXe);
        foreach ($rows as &$row) {
            $row['xe'] = $xeMap[$row['id_xe']] ?? null;
        }
        unset($row);

        $sortBy = in_array($sort_by, ['gio_desc', 'gio_asc', 'hang_xe'], true) ? $sort_by : 'gio_desc';

        usort($rows, function ($a, $b) use ($sortBy) {
            $maA = $a['xe'] ? (string)$a['xe']->ma_so : '';
            $maB = $b['xe'] ? (string)$b['xe']->ma_so : '';

            if ($sortBy === 'hang_xe') {
                $hangA = ($a['xe'] && $a['xe']->loaiXe) ? trim((string)$a['xe']->loaiXe->ten_loai_xe) : '';
                $hangB = ($b['xe'] && $b['xe']->loaiXe) ? trim((string)$b['xe']->loaiXe->ten_loai_xe) : '';
                if ($hangA !== $hangB) {
                    if ($hangA === '') return 1;
                    if ($hangB === '') return -1;
                    $cmpHang = strnatcasecmp($hangA, $hangB);
                    if ($cmpHang !== 0) {
                        return $cmpHang;
                    }
                }
            }

            if ($sortBy === 'gio_asc') {
                if (abs($a['tong_gio'] - $b['tong_gio']) > 0.0001) {
                    return $a['tong_gio'] <=> $b['tong_gio'];
                }
                if ($a['cam_tong_phut'] !== $b['cam_tong_phut']) {
                    return $a['cam_tong_phut'] <=> $b['cam_tong_phut'];
                }
                if ($a['gps_acc_seconds'] !== $b['gps_acc_seconds']) {
                    return $a['gps_acc_seconds'] <=> $b['gps_acc_seconds'];
                }
                return strnatcasecmp($maA, $maB);
            }

            if (abs($b['tong_gio'] - $a['tong_gio']) > 0.0001) {
                return $b['tong_gio'] <=> $a['tong_gio'];
            }
            if ($b['cam_tong_phut'] !== $a['cam_tong_phut']) {
                return $b['cam_tong_phut'] <=> $a['cam_tong_phut'];
            }
            if ($b['gps_acc_seconds'] !== $a['gps_acc_seconds']) {
                return $b['gps_acc_seconds'] <=> $a['gps_acc_seconds'];
            }
            if ($b['cam_luot_tong'] !== $a['cam_luot_tong']) {
                return $b['cam_luot_tong'] <=> $a['cam_luot_tong'];
            }
            return strnatcasecmp($maA, $maB);
        });

        $content = $this->renderPartial('rp_gio_xe_chay_print', [
            'rows' => $rows,
            'start' => $start,
            'end' => $end,
            'mode' => $mode === 'print' ? 'print' : 'preview',
            'useCamera' => $useCamera,
            'useGps' => $useGps,
            'gpsWarning' => $gpsWarning,
        ]);

        return $this->asJson([
            'status' => 'success',
            'content' => $content,
        ]);
    }
    
}