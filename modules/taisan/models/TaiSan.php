<?php

namespace app\modules\taisan\models;

use app\modules\kholuutru\models\File;
use app\modules\taisan\models\base\TaiSanBase;
use Yii;

class TaiSan extends TaiSanBase
{
    /**
     * Lấy danh sách hình ảnh hợp lệ (tồn tại trên đĩa) của tài sản theo thứ tự tải lên.
     *
     * @return array [['url' => string, 'caption' => string], ...]
     */
    public function getListHinhAnhItems()
    {
        $items = [];
        $rootFolder = File::getFolderRootDocument();
        $webBase = Yii::getAlias('@web') . File::FOLDER_DOCUMENTS;

        foreach ($this->hinhAnhs as $fileVB) {
            $saveName = $fileVB->getFileSaveName();
            if (file_exists($rootFolder . $saveName)) {
                $items[] = [
                    'url' => $webBase . $saveName,
                    'caption' => $fileVB->file_display_name ?: (string)$fileVB->file_name,
                ];
            }
        }

        return $items;
    }

    /**
     * Lấy URL hình ảnh đầu tiên của tài sản làm ảnh đại diện.
     *
     * @return string
     */
    public function getAnhDaiDienUrl()
    {
        $items = $this->getListHinhAnhItems();
        return !empty($items) ? $items[0]['url'] : '';
    }

    public function getListHinhAnh()
    {
        return array_column($this->getListHinhAnhItems(), 'url');
    }
}
