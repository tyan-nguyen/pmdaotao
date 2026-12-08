<?php

use app\modules\taisan\models\TaiSan;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\TaiSan */

$children = $model->children;
$listChildrenUrl = Url::to(['/taisan/tai-san/list-children', 'id' => $model->id]);
?>

<div class="card custom-card mb-3" id="tai-san-children-wrapper" data-list-url="<?= Html::encode($listChildrenUrl) ?>">
    <div class="card-header custom-card-header rounded-bottom-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="card-title mb-0" style="color: red;">
                <i class="fa fa-sitemap me-1"></i> Tài sản thành phần (Tài sản con thuộc bộ)
                <?php if (!empty($children)): ?>
                    <span class="badge bg-primary ms-1"><?= count($children) ?></span>
                <?php endif; ?>
            </h6>
        </div>
        <div class="btn-group btn-group-sm">
            <?= Html::a(
                '<i class="fa fa-link me-1"></i> Gắn tài sản có sẵn',
                ['/taisan/tai-san/attach-children', 'id' => $model->id],
                [
                    'class' => 'btn btn-sm btn-outline-primary',
                    'role' => 'modal-remote-2',
                    'title' => 'Chọn tài sản có sẵn để gắn làm thành phần của tài sản này',
                ]
            ) ?>
            <?= Html::a(
                '<i class="fa fa-plus me-1"></i> Tạo mới tài sản con',
                ['/taisan/tai-san/create', 'parent_id' => $model->id, 'from_view' => 1],
                [
                    'class' => 'btn btn-sm btn-primary',
                    'role' => 'modal-remote-2',
                    'title' => 'Tạo tài sản mới và tự động liên kết vào tài sản này',
                ]
            ) ?>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;" class="text-center">STT</th>
                        <th style="width: 14%;">Mã tài sản</th>
                        <th>Tên tài sản thành phần</th>
                        <th style="width: 16%;">Loại tài sản</th>
                        <th style="width: 16%;">Model / Serial</th>
                        <th style="width: 13%;" class="text-center">Trạng thái</th>
                        <th style="width: 95px;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($children)): ?>
                        <?php foreach ($children as $idx => $child): ?>
                            <tr>
                                <td class="text-center"><?= $idx + 1 ?></td>
                                <td class="fw-semibold text-primary"><?= Html::encode($child->ma_tai_san) ?></td>
                                <td>
                                    <?= Html::a(
                                        Html::encode($child->ten_tai_san),
                                        ['/taisan/tai-san/view', 'id' => $child->id],
                                        [
                                            'role' => 'modal-remote-2',
                                            'class' => 'fw-semibold text-decoration-none',
                                            'title' => 'Xem chi tiết tài sản thành phần',
                                        ]
                                    ) ?>
                                </td>
                                <td><?= $child->loaiTaiSan ? Html::encode($child->loaiTaiSan->ten) : '' ?></td>
                                <td>
                                    <?php
                                    $ms = array_filter([$child->model, $child->serial]);
                                    echo Html::encode(implode(' / ', $ms));
                                    ?>
                                </td>
                                <td class="text-center"><?= TaiSan::getTrangThaiBadge($child->trang_thai) ?></td>
                                <td class="text-center text-nowrap">
                                    <?= Html::a(
                                        '<i class="fa fa-eye"></i>',
                                        ['/taisan/tai-san/view', 'id' => $child->id],
                                        [
                                            'class' => 'btn btn-xs btn-outline-info me-1',
                                            'role' => 'modal-remote-2',
                                            'title' => 'Xem tài sản con',
                                        ]
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="fa fa-unlink"></i>',
                                        ['/taisan/tai-san/detach-child', 'id' => $child->id],
                                        [
                                            'class' => 'btn btn-xs btn-outline-danger btn-detach-child-ts',
                                            'title' => 'Gỡ liên kết khỏi tài sản cha (không xóa tài sản)',
                                            'data-url' => Url::to(['/taisan/tai-san/detach-child', 'id' => $child->id]),
                                        ]
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">
                                Tài sản này chưa có tài sản thành phần nào liên kết.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
