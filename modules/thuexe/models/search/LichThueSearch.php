<?php

namespace app\modules\thuexe\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\thuexe\models\LichThue;
use app\modules\thuexe\models\Xe;
use app\custom\CustomFunc;

/**
 * LichThueSearch represents the model behind the search form about `app\modules\thuexe\models\LichThue`.
 */
class LichThueSearch extends LichThue
{
    public $id_loai_xe;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_lich_goc', 'id_giao_vien', 'id_khach_hang', 'id_xe', 'id_loai_xe', 'nguoi_tao'], 'integer'],
            [['loai_giao_vien', 'loai_khach_hang', 'thoi_gian_bat_dau', 'thoi_gian_ket_thuc', 'trang_thai', 'ghi_chu', 'thoi_gian_tao', 'ngay_bat_dau', 'idHocVien', 'idKhachNgoai', 'idGiaoVien', 'idGiaoVienNgoai'], 'safe'],
            [['so_gio', 'don_gia'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'id_loai_xe' => 'Loại xe',
        ]);
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $cusomSearch=NULL)
    {
        $query = LichThue::find()->with(['lichGoc', 'lichTachs', 'xe', 'nguoiTao']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
		if($cusomSearch != NULL){
			$query->andFilterWhere ( [ 'OR' ,['like', 'loai_giao_vien', $cusomSearch],
            ['like', 'loai_khach_hang', $cusomSearch],
            ['like', 'trang_thai', $cusomSearch],
            ['like', 'ghi_chu', $cusomSearch]] );
 
		} else {
		    if (!empty($this->ngay_bat_dau)) {
		        $rawNgayBd = trim($this->ngay_bat_dau);
		        $ngayBdYmd = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawNgayBd)
		            ? $rawNgayBd
		            : CustomFunc::convertDMYToYMD($rawNgayBd);
		        if (!empty($ngayBdYmd)) {
		            $query->andFilterWhere(['>=', 'thoi_gian_bat_dau', $ngayBdYmd . ' 00:00:00'])
		                ->andFilterWhere(['<=', 'thoi_gian_bat_dau', $ngayBdYmd . ' 23:59:59']);
		        }
		    }
		    
        	$query->andFilterWhere([
            'id' => $this->id,
            'id_lich_goc' => $this->id_lich_goc,
            'id_giao_vien' => $this->id_giao_vien,
            'id_khach_hang' => $this->id_khach_hang,
            'id_xe' => $this->id_xe,
            'thoi_gian_bat_dau' => $this->thoi_gian_bat_dau,
            'thoi_gian_ket_thuc' => $this->thoi_gian_ket_thuc,
            'so_gio' => $this->so_gio,
            'don_gia' => $this->don_gia,
            'nguoi_tao' => $this->nguoi_tao,
        ]);

        if (!empty($this->thoi_gian_tao)) {
            $rawNgayTao = trim($this->thoi_gian_tao);
            $ngayTaoYmd = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawNgayTao)
                ? $rawNgayTao
                : CustomFunc::convertDMYToYMD($rawNgayTao);
            if (!empty($ngayTaoYmd)) {
                $query->andFilterWhere(['>=', 'thoi_gian_tao', $ngayTaoYmd . ' 00:00:00'])
                    ->andFilterWhere(['<=', 'thoi_gian_tao', $ngayTaoYmd . ' 23:59:59']);
            }
        }
        	
    	if($this->idHocVien){
    	    $query->andFilterWhere([
    	        'id_khach_hang' => $this->idHocVien,
    	    ]);
    	}
    	if($this->idKhachNgoai){
    	    $query->andFilterWhere([
    	        'id_khach_hang' => $this->idKhachNgoai,
    	    ]);
    	}
    	
    	if($this->idGiaoVien){
    	    $query->andFilterWhere([
    	        'id_giao_vien' => $this->idGiaoVien,
    	    ]);
    	}
    	if($this->idGiaoVienNgoai){
    	    $query->andFilterWhere([
    	        'id_giao_vien' => $this->idGiaoVienNgoai,
    	    ]);
    	}
    	if (!empty($this->id_loai_xe)) {
    	    $query->andWhere([
    	        'id_xe' => Xe::find()->select('id')->where(['id_loai_xe' => $this->id_loai_xe]),
    	    ]);
    	}

        $query->andFilterWhere(['like', 'loai_giao_vien', $this->loai_giao_vien])
            ->andFilterWhere(['like', 'loai_khach_hang', $this->loai_khach_hang])
            ->andFilterWhere(['like', 'trang_thai', $this->trang_thai])
            ->andFilterWhere(['like', 'ghi_chu', $this->ghi_chu]);
		}
        return $dataProvider;
    }
    /**
     * search lịch hôm nay (dành cho tổ thuê xe)
     */
    public function searchPublic($params, $cusomSearch=NULL)
    {
        $query = LichThue::find()->with(['lichGoc', 'lichTachs', 'xe', 'nguoiTao']);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['thoi_gian_bat_dau' => SORT_ASC]],
            'pagination' => false,
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        if($cusomSearch != NULL){
            $query->andFilterWhere ( [ 'OR' ,['like', 'loai_giao_vien', $cusomSearch],
                ['like', 'loai_khach_hang', $cusomSearch],
                ['like', 'trang_thai', $cusomSearch],
                ['like', 'ghi_chu', $cusomSearch]] );
            
        } else {
            if (!empty($this->ngay_bat_dau)) {
                $rawNgayBd = trim($this->ngay_bat_dau);
                $ngayBdYmd = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawNgayBd)
                    ? $rawNgayBd
                    : CustomFunc::convertDMYToYMD($rawNgayBd);
                if (!empty($ngayBdYmd)) {
                    $query->andFilterWhere(['>=', 'thoi_gian_bat_dau', $ngayBdYmd . ' 00:00:00'])
                        ->andFilterWhere(['<=', 'thoi_gian_bat_dau', $ngayBdYmd . ' 23:59:59']);
                }
            }
            
            $query->andFilterWhere([
                'id' => $this->id,
                'id_giao_vien' => $this->id_giao_vien,
                'id_khach_hang' => $this->id_khach_hang,
                'id_xe' => $this->id_xe,
                'thoi_gian_bat_dau' => $this->thoi_gian_bat_dau,
                'thoi_gian_ket_thuc' => $this->thoi_gian_ket_thuc,
                'so_gio' => $this->so_gio,
                'don_gia' => $this->don_gia,
                'nguoi_tao' => $this->nguoi_tao,
            ]);

            if (!empty($this->thoi_gian_tao)) {
                $rawNgayTao = trim($this->thoi_gian_tao);
                $ngayTaoYmd = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawNgayTao)
                    ? $rawNgayTao
                    : CustomFunc::convertDMYToYMD($rawNgayTao);
                if (!empty($ngayTaoYmd)) {
                    $query->andFilterWhere(['>=', 'thoi_gian_tao', $ngayTaoYmd . ' 00:00:00'])
                        ->andFilterWhere(['<=', 'thoi_gian_tao', $ngayTaoYmd . ' 23:59:59']);
                }
            }
            
            if($this->idHocVien){
                $query->andFilterWhere([
                    'id_khach_hang' => $this->idHocVien,
                ]);
            }
            if($this->idKhachNgoai){
                $query->andFilterWhere([
                    'id_khach_hang' => $this->idKhachNgoai,
                ]);
            }
            
            if($this->idGiaoVien){
                $query->andFilterWhere([
                    'id_giao_vien' => $this->idGiaoVien,
                ]);
            }
            if($this->idGiaoVienNgoai){
                $query->andFilterWhere([
                    'id_giao_vien' => $this->idGiaoVienNgoai,
                ]);
            }
            if (!empty($this->id_loai_xe)) {
                $query->andWhere([
                    'id_xe' => Xe::find()->select('id')->where(['id_loai_xe' => $this->id_loai_xe]),
                ]);
            }
            
            $query->andFilterWhere(['like', 'loai_giao_vien', $this->loai_giao_vien])
            ->andFilterWhere(['like', 'loai_khach_hang', $this->loai_khach_hang])
            ->andFilterWhere(['like', 'trang_thai', $this->trang_thai])
            ->andFilterWhere(['like', 'ghi_chu', $this->ghi_chu]);
            
            //chỉ lấy của ngày hiện tại
            $today = date('Y-m-d');
            $query->where("DATE(thoi_gian_bat_dau) = '" . $today ."'");
        }
        return $dataProvider;
    }
}
