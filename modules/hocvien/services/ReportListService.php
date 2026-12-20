<?php

namespace app\modules\hocvien\services;

use app\custom\CustomFunc;
use app\modules\hocvien\models\DangKyHv;
use app\modules\hocvien\models\NopHocPhi;
use app\modules\user\models\User;
use yii\db\Query;

/**
 * Chuẩn bị dữ liệu dùng chung cho báo cáo danh sách nộp học phí theo ca (Preview, In, Xuất Excel)
 * với truy vấn tối ưu (Eager Loading + Batch History + SQL Aggregate), giữ nguyên logic nghiệp vụ.
 */
class ReportListService
{
    /**
     * Chuẩn hóa thời gian đầu/cuối từ input dd/mm/yyyy và HH:ii:ss.
     *
     * @param string|null $startdate
     * @param string|null $starttime
     * @param string|null $enddate
     * @param string|null $endtime
     * @return array [$start, $end] định dạng Y-m-d H:i:s
     */
    public static function normalizeDateRange($startdate, $starttime, $enddate, $endtime)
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

        $startYmd = trim((string)$startdate) !== ''
            ? CustomFunc::convertDMYToYMD(trim((string)$startdate))
            : date('Y-m-d');
        $endYmd = trim((string)$enddate) !== ''
            ? CustomFunc::convertDMYToYMD(trim((string)$enddate))
            : date('Y-m-d');

        return [
            $startYmd . ' ' . $startTimeClean,
            $endYmd . ' ' . $endTimeClean,
        ];
    }

    /**
     * Lấy toàn bộ dữ liệu và số liệu tổng hợp cho báo cáo theo ca.
     *
     * @param string|null $startdate
     * @param string|null $starttime
     * @param string|null $enddate
     * @param string|null $endtime
     * @param int|string|null $byuser
     * @param string|null $byaddress
     * @param string|null $byreceivemoney
     * @param bool $includeDebt
     * @return array
     */
    public static function buildReportData(
        $startdate,
        $starttime,
        $enddate,
        $endtime,
        $byuser = 0,
        $byaddress = null,
        $byreceivemoney = null,
        $includeDebt = true
    ) {
        if ($byuser === null || $byuser === '') {
            $byuser = 0;
        }
        $byUserId = (int)$byuser;

        [$start, $end] = self::normalizeDateRange($startdate, $starttime, $enddate, $endtime);

        $query = NopHocPhi::find()
            ->alias('t')
            ->select(['t.*'])
            ->joinWith(['hocVien hv'], false)
            ->with(['hocVien.hang', 'hocVien.khoaHoc', 'nguoiTao']);

        if ($byreceivemoney !== null && $byreceivemoney !== '') {
            $query->joinWith(['nguoiTao ngt'], false);
        }

        $query->andFilterWhere(['>=', 't.thoi_gian_tao', $start])
            ->andFilterWhere(['<=', 't.thoi_gian_tao', $end]);

        if ($byUserId > 0) {
            $query->andWhere(['t.nguoi_tao' => $byUserId]);
        }

        if ($byaddress !== null && $byaddress !== '') {
            $query->andWhere(['hv.noi_dang_ky' => $byaddress]);
        }

        if ($byreceivemoney !== null && $byreceivemoney !== '') {
            $query->andWhere(['ngt.noi_dang_ky' => $byreceivemoney]);
        }

        $model = $query->all();

        $modelCount = count($model);
        $modelSoTienNop = 0.0;
        $modelSoTienNopCK = 0.0;
        $modelSoTienNopTM = 0.0;
        $modelSoTienChietKhau = 0.0;
        $modelSoTienThuHo = 0.0;
        $hvIds = [];

        foreach ($model as $item) {
            $soTienNop = (float)$item->so_tien_nop;
            $modelSoTienNop += $soTienNop;
            if ($item->hinh_thuc_thanh_toan === 'CK') {
                $modelSoTienNopCK += $soTienNop;
            } elseif ($item->hinh_thuc_thanh_toan === 'TM') {
                $modelSoTienNopTM += $soTienNop;
            }
            $modelSoTienChietKhau += (float)$item->chiet_khau;
            $modelSoTienThuHo += (float)$item->so_tien_thu_ho;
            if ($item->id_hoc_vien) {
                $hvIds[(int)$item->id_hoc_vien] = (int)$item->id_hoc_vien;
            }
        }

        $historyByHv = [];
        if (!empty($hvIds)) {
            $allHis = (new Query())
                ->select(['id', 'id_hoc_vien', 'so_tien_nop', 'chiet_khau', 'hinh_thuc_thanh_toan'])
                ->from(NopHocPhi::tableName())
                ->where(['id_hoc_vien' => array_values($hvIds)])
                ->orderBy(['id' => SORT_ASC])
                ->all();
            foreach ($allHis as $row) {
                $historyByHv[(int)$row['id_hoc_vien']][] = $row;
            }
        }

        $byUserModel = $byUserId > 0 ? User::findOne($byUserId) : null;
        if ($byUserId > 0 && $byUserModel !== null) {
            $byUserLabel = $byUserModel->getHoTen();
        } elseif ($byreceivemoney) {
            $dmNoiDangKy = DangKyHv::getDmNoiDangKyShort();
            $byUserLabel = $dmNoiDangKy[$byreceivemoney] ?? '';
        } else {
            $byUserLabel = 'Tất cả';
        }

        $tongNoConLai = null;
        if ($includeDebt) {
            $tongNoConLai = ($byUserId > 0 && $byUserModel !== null)
                ? User::getNoConLaiCuaNhanVien($byUserId, $end)
                : User::getNoConLaiCuaTatCaHocVien($end);
        }

        return [
            'model' => $model,
            'start' => $start,
            'end' => $end,
            'modelCount' => $modelCount,
            'modelSoTienNop' => $modelSoTienNop,
            'modelSoTienNopTM' => $modelSoTienNopTM,
            'modelSoTienNopCK' => $modelSoTienNopCK,
            'modelSoTienChietKhau' => $modelSoTienChietKhau,
            'modelSoTienThuHo' => $modelSoTienThuHo,
            'byuser' => $byUserId,
            'byreceivemoney' => $byreceivemoney,
            'byUserLabel' => $byUserLabel,
            'byUserSignName' => $byUserModel ? $byUserModel->ho_ten : '',
            'tongNoConLai' => $tongNoConLai,
            'historyByHv' => $historyByHv,
        ];
    }

    /**
     * Lọc danh sách các lần nộp trước phiếu hiện tại (id < $currentId) từ dữ liệu đã batch-load.
     *
     * @param array $historyByHv
     * @param int $idHocVien
     * @param int $currentId
     * @return array
     */
    public static function getPriorHistory(array $historyByHv, $idHocVien, $currentId)
    {
        $rows = $historyByHv[(int)$idHocVien] ?? [];
        if (empty($rows)) {
            return [];
        }
        $prior = [];
        $currentId = (int)$currentId;
        foreach ($rows as $row) {
            if ((int)$row['id'] < $currentId) {
                $prior[] = $row;
            } else {
                break;
            }
        }
        return $prior;
    }

    /**
     * Render 6 ô <td> lịch sử thanh toán (Lần 1 + Lần 2) cho HTML preview/print, giữ nguyên logic theo mẫu.
     *
     * @param array $itemHis
     * @param int $numHis
     * @param bool $onlyUpToTwoHistory Mẫu 1 chỉ hỗ trợ đến 2 lần trước đó
     * @return string
     */
    public static function renderHistoryCellsHtml(array $itemHis, $numHis, $onlyUpToTwoHistory = false)
    {
        if ($numHis === 0 || ($onlyUpToTwoHistory && $numHis > 2) || (!$onlyUpToTwoHistory && $numHis > 5)) {
            return '<td></td><td></td><td></td><td></td><td></td><td></td>';
        }

        $skipCount = 0;
        if ($numHis === 3) {
            $skipCount = 1;
        } elseif ($numHis === 4) {
            $skipCount = 2;
        } elseif ($numHis === 5) {
            $skipCount = 3;
        }

        $bold = ($numHis >= 3);
        $wrap = static function ($text) use ($bold) {
            return $bold ? ('<strong>' . $text . '</strong>') : $text;
        };

        $html = '';
        $renderedSlots = 0;
        foreach ($itemHis as $indexHis => $iHis) {
            if ($indexHis < $skipCount) {
                continue;
            }
            $ckHtml = '<td></td>';
            if ((float)$iHis['chiet_khau'] > 0) {
                $ckHtml = '<td>' . $wrap(number_format((float)$iHis['chiet_khau'])) . '</td>';
            }
            $soTienText = $wrap(number_format((float)$iHis['so_tien_nop']));
            if ($iHis['hinh_thuc_thanh_toan'] == 'TM') {
                $html .= '<td>' . $soTienText . '</td><td></td>' . $ckHtml;
            } elseif ($iHis['hinh_thuc_thanh_toan'] == 'CK') {
                $html .= '<td></td><td>' . $soTienText . '</td>' . $ckHtml;
            } else {
                $html .= '<td></td><td></td>' . $ckHtml;
            }
            $renderedSlots++;
            if ($renderedSlots >= 2) {
                break;
            }
        }

        while ($renderedSlots < 2) {
            $html .= '<td></td><td></td><td></td>';
            $renderedSlots++;
        }

        return $html;
    }
}
