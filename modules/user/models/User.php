<?php

namespace app\modules\user\models;

use Yii;
use yii\helpers\ArrayHelper;
use app\modules\hocvien\models\HocVien;
use yii\db\Expression;
use yii\db\Query;
use app\modules\giaovien\models\GiaoVien;

class User extends UserBase
{
    /**
     * get list nhan vien
     */
    public static function getListUsers()
    {
        $users = User::find()->where(['user_type' => User::USER_TYPE_NHANHOSO])->all();
        return ArrayHelper::map($users, 'id', function ($model) {
            return $model->ho_ten . ' (' . $model->username . ')';
        });
    }
    /**
     * get list tai khoan duyet ke hoach giao vien
     */
    public static function getListUserDuyetKeHoach()
    {
        $users = User::find()->where('id IN (19,7,4)')->orderBy(['id' => SORT_DESC])->all();
        return ArrayHelper::map($users, 'id', function ($model) {
            return $model->ho_ten . ' (' . $model->username . ')';
        });
    }
    public static function getList($type = NULL)
    {
        // Lấy danh sách nhân viên  và sắp xếp theo thứ tự bảng chữ cái
        if ($type == NULL) {
            $dsUser = User::find()
                ->orderBy(['username' => SORT_ASC])
                ->all();
        } else {
            $dsUser = User::find()
                ->where(['user_type' => $type])
                ->orderBy(['username' => SORT_ASC])
                ->all();
        }
        // Thêm dấu + vào trước tên nhân viên
        return ArrayHelper::map($dsUser, 'id', function ($model) {
            return '+ ' . $model->ho_ten . ' (' . $model->username . ')'; // Thêm dấu + trước tên nhân viên
        }, function ($model) {
            return '+ ' . $model->getLabelLoaiTaiKhoan($model->user_type); // Thêm dấu + trước tên nhân viên
        });
    }

    public static function getListNvNhanHoSo()
    {
        // Lấy danh sách nhân viên  và sắp xếp theo thứ tự bảng chữ cái
        $dsUser = User::find()
            ->andFilterWhere(['user_type' => self::USER_TYPE_NHANHOSO])
            ->orderBy(['username' => SORT_ASC])
            ->all();

        // Thêm dấu + vào trước tên nhân viên
        return ArrayHelper::map($dsUser, 'id', function ($model) {
            return '+ ' . $model->ho_ten . ' (' . $model->username . ')'
                . ($model->status == self::STATUS_INACTIVE ? (' >>> KHÓA') : ''); // Thêm dấu + trước tên nhân viên
        });
    }

    /**
     * lay danh sach tai khoan chua duoc lien ket voi nhan vien
     * @param string $tenMacDinh
     * @return array
     */
    public function getListUnused($tenMacDinh = NULL) {}
    /**
     * lay ho ten cua user by id_user
     * @param id of user $id
     * @return string
     */
    public static function getHoTenByID($id)
    {
        $model = User::findOne($id);
        if ($model)
            return $model->ho_ten;
        else
            return '';
    }
    /**
     * get id giao vien neu tai khoan la giao vien
     * @return int
     */
    public function getIdGiaoVien()
    {
        $giaoVien = GiaoVien::find()->where(['tai_khoan' => Yii::$app->user->id])->one();
        if ($giaoVien != null) {
            return $giaoVien->id;
        } else {
            return null;
        }
    }

    public function getHoTen()
    {
        return $this->ho_ten ? $this->ho_ten : $this->username;
    }

    public function getShortName()
    {
        return $this->biet_danh ? $this->biet_danh : $this->username;
    }

    /**
     * lay nhan vien co lien ket voi tai khoan
     * @return \yii\db\ActiveRecord|array|NULL
     */
    public function getNhanVien()
    {
        return 'test';
    }

    /**
     * hien thi ten nhan vien duoc lien ket voi tai khoan
     * @return string
     */
    public function getTenNhanVien()
    {
        return 'test';
    }

    /**
     * lay id nhan vien duoc lien ket voi tai khoan
     * @return string
     */
    public function getIdNhanVien()
    {
        return 'test';
    }

    /**
     * lay id bo phan duoc lien ket voi tai khoan
     * @return string
     */
    public function getIdBoPhan()
    {
        return 'test';
    }

    /**
     * hien thi chuc vu nhan vien duoc lien ket voi tai khoan
     * @return string
     */
    public function getChucVu()
    {
        return 'test';
    }

    /**
     * hien thi link den bang nhan vien
     * @return string
     */
    public function getShowLinkNhanVien()
    {
        return 'test';
    }

    /**
     * Tính tổng nợ còn lại bằng truy vấn SQL tổng hợp, giữ nguyên logic theo từng học viên.
     *
     * @param int|null $nhanvienid
     * @param string|null $endtime Y-m-d H:i:s
     * @return float
     */
    protected static function calculateNoConLai($nhanvienid = null, $endtime = null)
    {
        $hasEndTime = ($endtime !== null && $endtime !== '');
        $where = ['and', ['hv.da_nop_du' => 0]];
        if ($nhanvienid !== null) {
            $where[] = ['hv.nguoi_tao' => $nhanvienid];
        }
        if (!$hasEndTime) {
            $where[] = ['hv.huy_ho_so' => 0];
        } else {
            $where[] = ['<=', 'hv.thoi_gian_tao', $endtime];
            $where[] = [
                'or',
                ['hv.huy_ho_so' => 0],
                ['and', ['hv.huy_ho_so' => 1], ['>', 'hv.thoi_gian_huy_ho_so', $endtime]],
            ];
        }

        $tongHocPhi = (float)(new Query())
            ->from('hv_hoc_vien hv')
            ->leftJoin('hv_hoc_phi hp', 'hp.id = hv.id_hoc_phi')
            ->where($where)
            ->sum('COALESCE(hp.hoc_phi, 0)');

        $thayDoiQuery = (new Query())
            ->from('hv_hoc_vien_thay_doi_hoc_phi tdh')
            ->innerJoin('hv_hoc_vien hv', 'hv.id = tdh.id_hoc_vien')
            ->where($where);
        if ($hasEndTime) {
            $thayDoiQuery->andWhere(['<=', 'tdh.thoi_gian_thay_doi', $endtime]);
        }
        $tongThayDoi = (float)$thayDoiQuery->sum('COALESCE(tdh.so_tien, 0)');

        $nopQuery = (new Query())
            ->select([
                'tong_nop' => 'COALESCE(SUM(nhp.so_tien_nop), 0)',
                'tong_ck' => 'COALESCE(SUM(nhp.chiet_khau), 0)',
            ])
            ->from('hv_nop_hoc_phi nhp')
            ->innerJoin('hv_hoc_vien hv', 'hv.id = nhp.id_hoc_vien')
            ->where($where);
        if ($hasEndTime) {
            $nopQuery->andWhere(['<=', 'nhp.thoi_gian_tao', $endtime]);
        }
        $nopRow = $nopQuery->one();

        $tongDaNop = (float)($nopRow['tong_nop'] ?? 0) + (float)($nopRow['tong_ck'] ?? 0);
        return $tongHocPhi + $tongThayDoi - $tongDaNop;
    }

    /**
     * get list nợ của nhân viên tiếp nhận hồ sơ (tất cả thời gian hoặc đến mốc thời gian)
     * $nhanvienid: kieu int, id cua user tiep nhan ho so
     * $endtime: Y-m-d H:i:s
     */
    public static function getNoConLaiCuaNhanVien($nhanvienid, $endtime = NULL)
    {
        return self::calculateNoConLai($nhanvienid, $endtime);
    }

    /**
     * get tổng nợ còn lại của tất cả học viên (tất cả thời gian hoặc đến mốc thời gian)
     */
    public static function getNoConLaiCuaTatCaHocVien($endtime = NULL)
    {
        return self::calculateNoConLai(null, $endtime);
    }

    /**
     * get list nợ của nhân viên tiếp nhận hồ sơ (tất cả thời gian hoặc đến mốc thời gian)
     * chỉ lấy học viên có trường da_nop_du = 0 ***
     * $nhanvienid: kieu int, id cua user tiep nhan ho so
     * $endtime: Y-m-d H:i:s
     */
    public static function getNoConLaiCuaNhanVien2($nhanvienid, $endtime = NULL)
    {
        return self::calculateNoConLai($nhanvienid, $endtime);
    }

    /**
     * get tổng nợ còn lại của tất cả học viên (tất cả thời gian hoặc đến mốc thời gian)
     * chỉ lấy học viên có trường da_nop_du = 0 ***
     */
    public static function getNoConLaiCuaTatCaHocVien2($endtime = NULL)
    {
        return self::calculateNoConLai(null, $endtime);
    }
}
