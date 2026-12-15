<?php

namespace app\modules\xang\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\xang\models\CayXang;

/**
 * CayXangSearch represents the model behind the search form about `app\modules\xang\models\CayXang`.
 */
class CayXangSearch extends CayXang
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'nguoi_tao'], 'integer'],
            [['ma_cay_xang', 'ten_cay_xang', 'loai_nhien_lieu', 'ghi_chu', 'link_api_capture', 'link_api_capture_2', 'thoi_gian_tao'], 'safe'],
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
        $query = CayXang::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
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
            'id' => $this->id,
            'loai_nhien_lieu' => $this->loai_nhien_lieu,
            'nguoi_tao' => $this->nguoi_tao,
        ]);

        $query->andFilterWhere(['like', 'ma_cay_xang', $this->ma_cay_xang])
            ->andFilterWhere(['like', 'ten_cay_xang', $this->ten_cay_xang])
            ->andFilterWhere(['like', 'link_api_capture', $this->link_api_capture])
            ->andFilterWhere(['like', 'link_api_capture_2', $this->link_api_capture_2])
            ->andFilterWhere(['like', 'ghi_chu', $this->ghi_chu]);

        return $dataProvider;
    }
}

