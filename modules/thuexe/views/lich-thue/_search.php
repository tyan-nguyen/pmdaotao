<?php

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;
use app\modules\thuexe\models\LichThue;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\web\JsExpression;
use app\modules\user\models\User;

/* @var $this yii\web\View */
/* @var $model app\modules\thuexe\models\LichThue */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="lich-thue-search">

    <?php $form = ActiveForm::begin([
        'id' => 'myFilterForm',
        'method' => 'get',
        'options' => [
            'class' => 'myFilterForm'
        ]
    ]); ?>
    <div class="row">

        <div class="col-md-2">
            <?= $form->field($model, 'loai_giao_vien')->dropDownList(LichThue::getDmLoaiGiaoVien(), ['prompt' => '-Tất cả-']) ?>
        </div>
        <div class="col-md-2">
            <label>Giáo viên (Khách ngoài)</label>
            <?= $form->field($model, 'idGiaoVienNgoai')->widget(Select2::classname(), [
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn giáo viên...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idGiaoVienNgoaiSearch'
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    //'dropdownParent' => new yii\web\JsExpression('$("#ajaxCrudModal")'),
                    'width' => '100%',
                    'minimumInputLength' => 0, // ← allow fetch without typing
                    'ajax' => [
                        'url' => '/banhang/khach-hang/search',
                        'dataType' => 'json',
                        'delay' => 250,
                        /* 'data' => new JsExpression('function(params) {
                            return {q:params.term};
                        }'), */
                        'data' => new JsExpression('function(params) {
                            return {
                                q: params.term || "", // if empty input, send empty string
                                loai: "' . LichThue::GV_KHACHNGOAI . '"
                            };
                        }'),
                        'processResults' => new JsExpression('function(data) {
                            return {results:data};
                        }'),
                        'cache' => true
                    ],
                ],
            ])->label(false); ?>

        </div>
        <div class="col-md-2">
            <label>Giáo viên (trung tâm)</label>
            <?= $form->field($model, 'idGiaoVien')->widget(Select2::classname(), [
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn giáo viên...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idGiaoVienSearch'
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    //'dropdownParent' => new yii\web\JsExpression('$("#ajaxCrudModal")'),
                    'width' => '100%',
                    'minimumInputLength' => 0, // ← allow fetch without typing
                    'ajax' => [
                        'url' => '/banhang/khach-hang/search-giao-vien',
                        'dataType' => 'json',
                        'delay' => 250,
                        /* 'data' => new JsExpression('function(params) {
                            return {q:params.term};
                        }'), */
                        'data' => new JsExpression('function(params) {
                            return {
                                q: params.term || "", // if empty input, send empty string
                                loai: "' . LichThue::GV_GIAOVIEN . '"
                            };
                        }'),
                        'processResults' => new JsExpression('function(data) {
                            return {results:data};
                        }'),
                        'cache' => true
                    ],
                ],
            ])->label(false); ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'loai_khach_hang')->dropDownList(LichThue::getDmLoaiKhachHang(), ['prompt' => '-Tất cả-']) ?>
        </div>
        <div class="col-md-2">
            <label>Khách hàng (Khách ngoài)</label>
            <?= $form->field($model, 'idKhachNgoai')->widget(Select2::classname(), [
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn khách hàng...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idKhachHangKhachNgoaiSearch'
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    //'dropdownParent' => new yii\web\JsExpression('$("#ajaxCrudModal")'),
                    'width' => '100%',
                    'minimumInputLength' => 0, // ← allow fetch without typing
                    'ajax' => [
                        'url' => '/banhang/khach-hang/search',
                        'dataType' => 'json',
                        'delay' => 250,
                        /* 'data' => new JsExpression('function(params) {
                            return {q:params.term};
                        }'), */
                        'data' => new JsExpression('function(params) {
                            return {
                                q: params.term || "", // if empty input, send empty string
                                loai: "' . LichThue::KH_KHACHNGOAI . '"
                            };
                        }'),
                        'processResults' => new JsExpression('function(data) {
                            return {results:data};
                        }'),
                        'cache' => true
                    ],
                ],
            ])->label(false); ?>

        </div>
        <div class="col-md-2">
            <label>Khách hàng (Học viên)</label>
            <?= $form->field($model, 'idHocVien')->widget(Select2::classname(), [
                //'data' => KhachHang::getList(),
                //'initValueText' => $initValue, // This shows selected text on form load
                'language' => 'vi',
                'options' => [
                    'placeholder' => 'Chọn khách hàng...',
                    'class' => 'form-control dropdown-with-arrow',
                    'id' => 'idKhachHangHocVienSearch'
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    //'dropdownParent' => new yii\web\JsExpression('$("#ajaxCrudModal")'),
                    'width' => '100%',
                    'minimumInputLength' => 0, // ← allow fetch without typing
                    'ajax' => [
                        'url' => '/banhang/khach-hang/search',
                        'dataType' => 'json',
                        'delay' => 250,
                        /* 'data' => new JsExpression('function(params) {
                            return {q:params.term};
                        }'), */
                        'data' => new JsExpression('function(params) {
                            return {
                                q: params.term || "", // if empty input, send empty string
                                loai: "' . LichThue::KH_HOCVIEN . '"
                            };
                        }'),
                        'processResults' => new JsExpression('function(data) {
                            return {results:data};
                        }'),
                        'cache' => true
                    ],
                ],
            ])->label(false); ?>
        </div>

        <div class="col-md-1">
            <?= $form->field($model, 'id')->textInput(['maxlength' => true])->label('Mã lịch') ?>
        </div>

        <div class="col-md-1">
            <?= $form->field($model, 'trang_thai')->dropDownList(LichThue::getDmTrangThai(), ['prompt' => '-Tất cả-']) ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'id_loai_xe')->widget(Select2::classname(), [
                'data' => LichThue::getDsLoaiXeCamUng(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => '-Tất cả-',
                    'class' => 'form-control dropdown-with-arrow',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                ],
            ])->label('Loại xe'); ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'id_xe')->widget(Select2::classname(), [
                'data' => LichThue::getDsXeCamUng(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => '-Tất cả-',
                    'class' => 'form-control dropdown-with-arrow',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                ],
            ])->label('Xe thuê'); ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'ngay_bat_dau')->widget(DatePicker::classname(), [
                'options' => [
                    'placeholder' => 'Ngày thuê ...',
                    'autocomplete' => 'off'
                ],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'zIndexOffset' => '9999',
                    'todayHighlight' => true,
                    'todayBtn' => true
                ]
            ]); ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'thoi_gian_tao')->widget(DatePicker::classname(), [
                'options' => [
                    'placeholder' => 'Ngày tạo ...',
                    'autocomplete' => 'off'
                ],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd/mm/yyyy',
                    'zIndexOffset' => '9999',
                    'todayHighlight' => true,
                    'todayBtn' => true
                ]
            ])->label('Ngày tạo'); ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'nguoi_tao')->widget(Select2::classname(), [
                //'data' => User::getList(),
                'data' => User::getListNvNhanHoSo(),
                'language' => 'vi',
                'options' => [
                    'placeholder' => '-- Chọn người tạo --',
                    'class' => 'form-control dropdown-with-arrow',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                    'width' => '100%',
                ],
            ])->label('Người tạo'); ?>
        </div>

    </div>

    <?php if (!Yii::$app->request->isAjax) { ?>
        <div class="row mt-2">
            <div class="col-md-12 text-center">
                <div class="form-group mb-0">
                    <?= Html::submitButton('Tìm kiếm', ['class' => 'btn btn-primary']) ?>
                    <?= Html::resetButton('Xóa Tìm kiếm', ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            </div>
        </div>
    <?php } ?>


    <?php ActiveForm::end(); ?>

</div>