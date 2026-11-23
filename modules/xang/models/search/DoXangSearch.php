<?php

namespace app\modules\xang\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\xang\models\DoXang;
use app\custom\CustomFunc;

/**
 * DoXangSearch represents the model behind the search form about `app\modules\xang\models\DoXang`.
 */
class DoXangSearch extends DoXang
{
    public $tu_ngay;
    public $den_ngay;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_cay_xang', 'id_xe', 'id_nhan_vien', 'nguoi_truc', 'nguoi_tao', 'id_nhan_vien_xac_nhan', 'so_phieu', 'nam'], 'integer'],
            [['so_lit'], 'number'],
            [['thoi_gian_thuc_hien', 'thoi_gian_tao', 'thoi_gian_xac_nhan', 'trang_thai_xac_nhan', 'ghi_chu', 'noi_dung_xac_nhan', 'link_capture', 'tu_ngay', 'den_ngay', 'ma_phieu'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = DoXang::find()->alias('t');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['thoi_gian_thuc_hien' => SORT_DESC, 'id' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            't.id' => $this->id,
            't.so_phieu' => $this->so_phieu,
            't.nam' => $this->nam,
            't.id_cay_xang' => $this->id_cay_xang,
            't.id_xe' => $this->id_xe,
            't.id_nhan_vien' => $this->id_nhan_vien,
            't.nguoi_truc' => $this->nguoi_truc,
            't.id_nhan_vien_xac_nhan' => $this->id_nhan_vien_xac_nhan,
            't.so_lit' => $this->so_lit,
        ]);

        // Lọc trạng thái xác nhận
        if ($this->trang_thai_xac_nhan === 'MOI') {
            $query->andWhere(['t.trang_thai_xac_nhan' => null]);
        } elseif (!empty($this->trang_thai_xac_nhan)) {
            $query->andFilterWhere(['t.trang_thai_xac_nhan' => $this->trang_thai_xac_nhan]);
        }

        // Lọc từ ngày
        if (!empty($this->tu_ngay)) {
            $tuNgayYmd = CustomFunc::convertDMYToYMD($this->tu_ngay);
            if ($tuNgayYmd) {
                $query->andWhere(['>=', 't.thoi_gian_thuc_hien', $tuNgayYmd . ' 00:00:00']);
            }
        }

        // Lọc đến ngày
        if (!empty($this->den_ngay)) {
            $denNgayYmd = CustomFunc::convertDMYToYMD($this->den_ngay);
            if ($denNgayYmd) {
                $query->andWhere(['<=', 't.thoi_gian_thuc_hien', $denNgayYmd . ' 23:59:59']);
            }
        }

        $query->andFilterWhere(['like', 't.ma_phieu', $this->ma_phieu])
            ->andFilterWhere(['like', 't.ghi_chu', $this->ghi_chu])
            ->andFilterWhere(['like', 't.noi_dung_xac_nhan', $this->noi_dung_xac_nhan]);

        return $dataProvider;
    }
}

