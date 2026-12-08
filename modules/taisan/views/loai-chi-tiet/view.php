<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\LoaiChiTiet */
?>
<div class="loai-chi-tiet-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ten_loai',
            'nguoi_tao',
            'thoi_gian_tao',
        ],
    ]) ?>

</div>
