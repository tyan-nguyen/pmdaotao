<?php

namespace app\modules\taisan\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\taisan\models\ChiTiet;

/**
 * ChiTietSearch represents the model behind the search form about `app\modules\taisan\models\ChiTiet`.
 */
class ChiTietSearch extends ChiTiet
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'loai_chi_tiet_id', 'nhom_chi_tiet_id', 'nguoi_tao'], 'integer'],
            [['ten_chi_tiet', 'ghi_chu', 'default_in_parent', 'thoi_gian_tao'], 'safe'],
        ];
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
        $query = ChiTiet::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
		if($cusomSearch != NULL){
			$query->andFilterWhere ( [ 'OR' ,['like', 'ten_chi_tiet', $cusomSearch],
            ['like', 'ghi_chu', $cusomSearch],
            ['like', 'default_in_parent', $cusomSearch]] );
 
		} else {
        	$query->andFilterWhere([
            'id' => $this->id,
            'loai_chi_tiet_id' => $this->loai_chi_tiet_id,
            'nhom_chi_tiet_id' => $this->nhom_chi_tiet_id,
            'nguoi_tao' => $this->nguoi_tao,
            'thoi_gian_tao' => $this->thoi_gian_tao,
        ]);

        $query->andFilterWhere(['like', 'ten_chi_tiet', $this->ten_chi_tiet])
            ->andFilterWhere(['like', 'ghi_chu', $this->ghi_chu])
            ->andFilterWhere(['like', 'default_in_parent', $this->default_in_parent]);
		}
        return $dataProvider;
    }
}
