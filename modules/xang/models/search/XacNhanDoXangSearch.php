<?php

namespace app\modules\xang\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\xang\models\DoXang;
use app\custom\CustomFunc;

/**
 * XacNhanDoXangSearch dành riêng cho nhân viên có tài khoản xác nhận lượt đổ xăng của chính mình
 */
class XacNhanDoXangSearch extends DoXang
{
    public $tu_ngay;
    public $den_ngay;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'id_cay_xang', 'id_xe'], 'integer'],
            [['so_lit'], 'number'],
            [['thoi_gian_thuc_hien', 'trang_thai_xac_nhan', 'tu_ngay', 'den_ngay', 'ma_phieu'], 'safe'],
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
        $userId = (Yii::$app->user && !Yii::$app->user->isGuest) ? Yii::$app->user->id : 0;

        $query = DoXang::find()->alias('t');

        // BẮT BUỘC: Chỉ lấy các lượt đổ xăng của chính nhân viên đang đăng nhập
        $query->andWhere(['t.id_nhan_vien' => $userId]);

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
            't.id_xe' => $this->id_xe,
            't.so_lit' => $this->so_lit,
        ]);

        $query->andFilterWhere(['like', 't.ma_phieu', $this->ma_phieu]);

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

        return $dataProvider;
    }
}

