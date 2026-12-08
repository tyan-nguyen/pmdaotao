<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\NhomChiTiet */
?>
<div class="nhom-chi-tiet-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ten_nhom',
            'nguoi_tao',
            'thoi_gian_tao',
        ],
    ]) ?>

</div>
