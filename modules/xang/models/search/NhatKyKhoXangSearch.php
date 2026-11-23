<?php

namespace app\modules\xang\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\xang\models\NhatKyKhoXang;
use app\custom\CustomFunc;

/**
 * NhatKyKhoXangSearch represents the model behind the search form of `app\modules\xang\models\NhatKyKhoXang`.
 */
class NhatKyKhoXangSearch extends NhatKyKhoXang
{
    public $tu_ngay;
    public $den_ngay;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_cay_xang', 'nguoi_thuc_hien', 'nguoi_tao'], 'integer'],
            [['so_ton_truoc', 'so_lit_thay_doi', 'so_ton_sau'], 'number'],
            [['loai_thao_tac', 'ma_chung_tu', 'ghi_chu', 'thoi_gian_thuc_hien', 'tu_ngay', 'den_ngay'], 'safe'],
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
        $query = NhatKyKhoXang::find()->alias('t');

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
            't.id_cay_xang' => $this->id_cay_xang,
            't.loai_thao_tac' => $this->loai_thao_tac,
            't.nguoi_thuc_hien' => $this->nguoi_thuc_hien,
            't.nguoi_tao' => $this->nguoi_tao,
        ]);

        if (!empty($this->tu_ngay)) {
            $tuNgayYmd = CustomFunc::convertDMYToYMD($this->tu_ngay);
            if ($tuNgayYmd) {
                $query->andWhere(['>=', 't.thoi_gian_thuc_hien', $tuNgayYmd . ' 00:00:00']);
            }
        }

        if (!empty($this->den_ngay)) {
            $denNgayYmd = CustomFunc::convertDMYToYMD($this->den_ngay);
            if ($denNgayYmd) {
                $query->andWhere(['<=', 't.thoi_gian_thuc_hien', $denNgayYmd . ' 23:59:59']);
            }
        }

        $query->andFilterWhere(['like', 't.ma_chung_tu', $this->ma_chung_tu])
            ->andFilterWhere(['like', 't.ghi_chu', $this->ghi_chu]);

        return $dataProvider;
    }
}

