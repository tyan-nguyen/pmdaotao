<?php

namespace app\modules\thuexe\models\search;

use Yii;
use yii\data\ActiveDataProvider;
use app\modules\thuexe\models\Xe;

/**
 * DangKyHvSearch represents the model behind the search form about `app\modules\hocvien\models\DangKyHv`.
 */
class XeSearch extends Xe
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_loai_xe', 'id_don_vi_so_huu', 'nguoi_tao', 'id_giao_vien', 'ma_so', 'stt', 'nam_san_xuat', 'nam_mua'], 'integer'],
            [['hieu_xe', 'bien_so_xe', 'ma_bien_so', 'tinh_trang_xe', 'trang_thai', 'thoi_gian_tao', 
                'ghi_chu', 'phan_loai', 'dac_diem', 'so_hop_dong', 'so_hoa_don', 'imei_gps', 'loai_nhien_lieu'], 'safe'],
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Xe::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // Uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'id_loai_xe' => $this->id_loai_xe,
            'id_don_vi_so_huu' => $this->id_don_vi_so_huu,
            'nguoi_tao' => $this->nguoi_tao,
            'thoi_gian_tao' => $this->thoi_gian_tao,
            'id_giao_vien' => $this->id_giao_vien,
            'tinh_trang_xe' => $this->tinh_trang_xe,
            'phan_loai' => $this->phan_loai,
            'nam_san_xuat' => $this->nam_san_xuat,
            'nam_mua' => $this->nam_mua,
            'ma_so' => $this->ma_so,
            'loai_nhien_lieu' => $this->loai_nhien_lieu,
            
        ]);

        $query->andFilterWhere(['like', 'hieu_xe', $this->hieu_xe])
        ->andFilterWhere(['like', 'bien_so_xe', $this->bien_so_xe])
        ->andFilterWhere(['like', 'ma_bien_so', $this->ma_bien_so])
        ->andFilterWhere(['like', 'imei_gps', $this->imei_gps])
        ->andFilterWhere(['like', 'ghi_chu', $this->ghi_chu])
        ->andFilterWhere(['like', 'so_hop_dong', $this->so_hop_dong])
        ->andFilterWhere(['like', 'so_hoa_don', $this->so_hoa_don])
        ->andFilterWhere(['like', 'trang_thai', $this->trang_thai]);

        return $dataProvider;
    }
    
    /**
     * Search xe danh cho controller xe cam ung
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function searchXeCamUng($params)
    {
        $query = Xe::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id_loai_xe'=>SORT_ASC, 'ma_so' => SORT_ASC, 'id' => SORT_ASC]],
            'pagination' => [
                'pageSize' => 40,   //Set số dòng mỗi trang
            ],
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            // Uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'id' => $this->id,
            'id_loai_xe' => $this->id_loai_xe,
            'nguoi_tao' => $this->nguoi_tao,
            'thoi_gian_tao' => $this->thoi_gian_tao,
            'id_giao_vien' => $this->id_giao_vien,
            'tinh_trang_xe' => $this->tinh_trang_xe,
            'phan_loai' => Xe::PHANLOAI_SATHACH, //important
            'nam_san_xuat' => $this->nam_san_xuat,
            'nam_mua' => $this->nam_mua,
            'ma_so' => $this->ma_so,
            'loai_nhien_lieu' => $this->loai_nhien_lieu,
        ]);
        
        $query->andFilterWhere(['like', 'hieu_xe', $this->hieu_xe])
        ->andFilterWhere(['like', 'bien_so_xe', $this->bien_so_xe])
        ->andFilterWhere(['like', 'imei_gps', $this->imei_gps])
        ->andFilterWhere(['like', 'ghi_chu', $this->ghi_chu])
         ->andFilterWhere(['like', 'so_hop_dong', $this->so_hop_dong])
        ->andFilterWhere(['like', 'so_hoa_don', $this->so_hoa_don])
        ->andFilterWhere(['like', 'trang_thai', $this->trang_thai]);
        
        return $dataProvider;
    }
}
