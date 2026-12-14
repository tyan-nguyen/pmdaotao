<?php

namespace app\modules\taisan\models;

use app\modules\kholuutru\models\File;
use app\modules\taisan\models\base\TaiSanBase;
use Yii;

class TaiSan extends TaiSanBase
{
    /**
     * Lấy danh sách hình ảnh hợp lệ (tồn tại trên đĩa) của tài sản theo thứ tự tải lên.
     * Chỉ sinh thumbnail cho ảnh đầu tiên (ảnh đại diện trên lưới) để tối ưu tốc độ.
     *
     * @param bool $withFirstThumb
     * @return array [['url' => string, 'thumbUrl' => string, 'caption' => string], ...]
     */
    public function getListHinhAnhItems($withFirstThumb = true)
    {
        $items = [];
        $rootFolder = File::getFolderRootDocument();
        $webBase = Yii::getAlias('@web') . File::FOLDER_DOCUMENTS;

        foreach ($this->hinhAnhs as $fileVB) {
            $saveName = $fileVB->getFileSaveName();
            if (file_exists($rootFolder . $saveName)) {
                $origUrl = $webBase . $saveName;
                $thumbUrl = ($withFirstThumb && empty($items))
                    ? ($fileVB->getThumbnailUrl(160, 120, 80) ?: $origUrl)
                    : '';
                $items[] = [
                    'url' => $origUrl,
                    'thumbUrl' => $thumbUrl,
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
        $items = $this->getListHinhAnhItems(false);
        return !empty($items) ? $items[0]['url'] : '';
    }

    public function getListHinhAnh()
    {
        return array_column($this->getListHinhAnhItems(false), 'url');
    }
}
