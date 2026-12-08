<?php

namespace app\modules\taisan\models\search;

use app\modules\taisan\models\ViTri;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ViTriSearch represents the model behind the search form about `app\modules\taisan\models\ViTri`.
 */
class ViTriSearch extends ViTri
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'chi_nhanh_id', 'nguoi_tao'], 'integer'],
            [['ten_vi_tri', 'toa_do', 'ghi_chu', 'thoi_gian_tao'], 'safe'],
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
     * Creates data provider instance with search query applied.
     *
     * @param array $params
     * @param string|null $cusomSearch
     * @return ActiveDataProvider
     */
    public function search($params, $cusomSearch = null)
    {
        $query = ViTri::find()->with('chiNhanh');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if ($cusomSearch != null) {
            $query->andFilterWhere([
                'OR',
                ['like', 'ten_vi_tri', $cusomSearch],
                ['like', 'toa_do', $cusomSearch],
                ['like', 'ghi_chu', $cusomSearch],
            ]);
        } else {
            $query->andFilterWhere([
                'id' => $this->id,
                'chi_nhanh_id' => $this->chi_nhanh_id,
                'nguoi_tao' => $this->nguoi_tao,
                'thoi_gian_tao' => $this->thoi_gian_tao,
            ]);

            $query->andFilterWhere(['like', 'ten_vi_tri', $this->ten_vi_tri])
                ->andFilterWhere(['like', 'toa_do', $this->toa_do])
                ->andFilterWhere(['like', 'ghi_chu', $this->ghi_chu]);
        }

        return $dataProvider;
    }
}
