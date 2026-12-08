<?php

use app\modules\nhanvien\models\NhanVien;
use app\modules\nhanvien\models\PhongBan;
use app\modules\taisan\models\DanhMucTaiSan;
use app\modules\taisan\models\DmDonVi;
use app\modules\taisan\models\LoaiTaiSan;
use app\modules\taisan\models\TaiSan;
use app\modules\taisan\models\ViTri;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\TaiSan */
/* @var $form yii\widgets\ActiveForm */
?>

<style>
  .tai-san-search .select2-container {
    width: 100% !important;
  }
</style>

<div class="tai-san-search">

  <?php $form = ActiveForm::begin([
    'id' => 'myFilterForm',
    'method' => 'post',
    'options' => [
      'class' => 'myFilterForm'
    ]
  ]); ?>
  <div class="row">
    <div class="col-md-2">
      <?= $form->field($model, 'ma_tai_san')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'ten_tai_san')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'loai_tai_san_id')->widget(Select2::class, [
        'data' => LoaiTaiSan::getList(),
        'language' => 'vi',
        'options' => [
          'placeholder' => 'Chọn loại tài sản...',
          'class' => 'form-control dropdown-with-arrow',
          'id' => 'idLoaiTaiSanSearch'
        ],
        'pluginOptions' => [
          'allowClear' => true,
          'width' => '100%',
        ],
      ]); ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'danh_muc_id')->widget(Select2::class, [
        'data' => DanhMucTaiSan::getList(),
        'language' => 'vi',
        'options' => [
          'placeholder' => 'Chọn danh mục...',
          'class' => 'form-control dropdown-with-arrow',
          'id' => 'idDanhMucSearch'
        ],
        'pluginOptions' => [
          'allowClear' => true,
          'width' => '100%',
        ],
      ]); ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'nha_cung_cap_id')->widget(Select2::class, [
        'data' => DmDonVi::getList('ban_hang'),
        'language' => 'vi',
        'options' => [
          'placeholder' => 'Chọn đơn vị...',
          'class' => 'form-control dropdown-with-arrow',
          'id' => 'idNhaCungCapSearch'
        ],
        'pluginOptions' => [
          'allowClear' => true,
          'width' => '100%',
        ],
      ]); ?>
    </div>
    <div class="col-md-1">
      <?= $form->field($model, 'so_hoa_don')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-md-1">
      <?= $form->field($model, 'so_hop_dong')->textInput(['maxlength' => true]) ?>
    </div>

    <div class="col-md-2">
      <?= $form->field($model, 'ngay_mua')->widget(DatePicker::class, [
        'options' => [
          'placeholder' => 'dd/mm/yyyy...',
          'autocomplete' => 'off',
          'id' => 'ngayMuaSearch',
        ],
        'pluginOptions' => [
          'autoclose' => true,
          'format' => 'dd/mm/yyyy',
          'todayHighlight' => true,
          'todayBtn' => true,
        ],
      ]); ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'thoi_han_bao_hanh')->widget(DatePicker::class, [
        'options' => [
          'placeholder' => 'dd/mm/yyyy...',
          'autocomplete' => 'off',
          'id' => 'thoiHanBaoHanhSearch',
        ],
        'pluginOptions' => [
          'autoclose' => true,
          'format' => 'dd/mm/yyyy',
          'todayHighlight' => true,
          'todayBtn' => true,
        ],
      ]); ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'vi_tri_id')->widget(Select2::class, [
        'data' => ViTri::getList(),
        'language' => 'vi',
        'options' => [
          'placeholder' => 'Chọn vị trí...',
          'class' => 'form-control dropdown-with-arrow',
          'id' => 'idViTriSearch',
        ],
        'pluginOptions' => [
          'allowClear' => true,
          'width' => '100%',
        ],
      ]); ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'phong_ban_id')->widget(Select2::class, [
        'data' => PhongBan::getList(),
        'language' => 'vi',
        'options' => [
          'placeholder' => 'Chọn phòng ban...',
          'class' => 'form-control dropdown-with-arrow',
          'id' => 'idPhongBanSearch',
        ],
        'pluginOptions' => [
          'allowClear' => true,
          'width' => '100%',
        ],
      ]); ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'nguoi_chiu_trach_nhiem_id')->widget(Select2::class, [
        'data' => NhanVien::getList(),
        'language' => 'vi',
        'options' => [
          'placeholder' => 'Chọn người phụ trách...',
          'class' => 'form-control dropdown-with-arrow',
          'id' => 'idNguoiPhuTrachSearch',
        ],
        'pluginOptions' => [
          'allowClear' => true,
          'width' => '100%',
        ],
      ]); ?>
    </div>
    <div class="col-md-2">
      <?= $form->field($model, 'trang_thai')->widget(Select2::class, [
        'data' => TaiSan::getDmTrangThai(),
        'language' => 'vi',
        'options' => [
          'placeholder' => 'Chọn trạng thái...',
          'class' => 'form-control dropdown-with-arrow',
          'id' => 'idTrangThaiSearch',
        ],
        'pluginOptions' => [
          'allowClear' => true,
          'width' => '100%',
        ],
      ]); ?>
    </div>
    <!--  <div class="col-md-4">
      <?= $form->field($model, 'ghi_chu')->textInput() ?>
    </div> -->
  </div>
  <div class="row text-center mt-2">
    <div class="form-group">
      <?= Html::submitButton('Tìm kiếm', ['class' => 'btn btn-primary']) ?>
      <?= Html::button('Xóa tìm kiếm', ['class' => 'btn btn-outline-secondary', 'id' => 'btn-reset-tai-san-search']) ?>
    </div>
  </div>

  <?php ActiveForm::end(); ?>

</div>

<script>
  (function() {
    $(document).off('click.tsResetSearch', '#btn-reset-tai-san-search').on('click.tsResetSearch', '#btn-reset-tai-san-search', function() {
      var $form = $('#myFilterForm');
      $form.find('input[type="text"]').val('');
      $form.find('.select2-hidden-accessible').each(function() {
        $(this).val(null).trigger('change');
      });
      $form.submit();
    });
  })();
</script>