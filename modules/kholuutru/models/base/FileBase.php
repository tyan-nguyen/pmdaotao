<?php

namespace app\modules\kholuutru\models\base;

use Yii;
use app\modules\kholuutru\models\File;

/**
 * This is the model class for table "kho_file".
 *
 * @property int $id
 * @property int $loai_file
 * @property string|null $file_name
 * @property string|null $file_type
 * @property string|null $file_size
 * @property string $file_display_name
 * @property int|null $nguoi_tao
 * @property string|null $thoi_gian_tao
 * @property string|null $doi_tuong
 * @property int $id_doi_tuong
 * @property string|null $ghi_chu
 *
 * @property KhoLoaiFile $loaiFile
 */
class FileBase extends \app\models\KhoFile
{
    CONST FOLDER_DOCUMENTS = '/uploads/vanban/';
    CONST FOLDER_THUMBS = '/uploads/vanban/thumbs/';
    CONST FOLDER_ICONS = '/libs/images/icons/';
    public $file; //sử dụng trong form
    
    public static function getFolderRootDocument(){
        //return Yii::getAlias('@webroot') . '\\uploads\\vanban\\';
        return Yii::getAlias('@webroot') . FileBase::FOLDER_DOCUMENTS;
    }

    public static function getFolderRootThumbs()
    {
        return Yii::getAlias('@webroot') . FileBase::FOLDER_THUMBS;
    }

    /**
     * kho file save name
     */
    public function getFileSaveName(){
        return $this->id . '.' . $this->file_type;
    }

    public function getThumbSaveName()
    {
        return $this->id . '.jpg';
    }

    /**
     * Tạo và cache ảnh thu nhỏ (JPEG) trên ổ đĩa để tăng tốc tải danh sách; fallback về ảnh gốc nếu lỗi.
     *
     * @param int $maxWidth
     * @param int $maxHeight
     * @param int $quality
     * @return string
     */
    public function getThumbnailUrl($maxWidth = 160, $maxHeight = 120, $quality = 80)
    {
        $saveName = $this->getFileSaveName();
        $srcPath = self::getFolderRootDocument() . $saveName;
        if (!is_file($srcPath)) {
            return '';
        }

        $origUrl = Yii::getAlias('@web') . self::FOLDER_DOCUMENTS . $saveName;
        if (!function_exists('imagecreatetruecolor')) {
            return $origUrl;
        }

        $thumbDir = self::getFolderRootThumbs();
        $thumbName = $this->getThumbSaveName();
        $thumbPath = $thumbDir . $thumbName;
        $thumbUrl = Yii::getAlias('@web') . self::FOLDER_THUMBS . $thumbName;

        if (is_file($thumbPath) && @filemtime($thumbPath) >= @filemtime($srcPath)) {
            return $thumbUrl;
        }

        try {
            if (!is_dir($thumbDir)) {
                @mkdir($thumbDir, 0777, true);
            }

            $info = @getimagesize($srcPath);
            if (!$info || empty($info[0]) || empty($info[1])) {
                return $origUrl;
            }

            $srcW = (int)$info[0];
            $srcH = (int)$info[1];
            $imgType = (int)$info[2];

            $srcImg = null;
            if ($imgType === IMAGETYPE_JPEG && function_exists('imagecreatefromjpeg')) {
                $srcImg = @imagecreatefromjpeg($srcPath);
                if ($srcImg && function_exists('exif_read_data')) {
                    $exif = @exif_read_data($srcPath);
                    $orientation = isset($exif['Orientation']) ? (int)$exif['Orientation'] : 1;
                    $rotated = null;
                    if ($orientation === 3) {
                        $rotated = @imagerotate($srcImg, 180, 0);
                    } elseif ($orientation === 6) {
                        $rotated = @imagerotate($srcImg, -90, 0);
                        list($srcW, $srcH) = [$srcH, $srcW];
                    } elseif ($orientation === 8) {
                        $rotated = @imagerotate($srcImg, 90, 0);
                        list($srcW, $srcH) = [$srcH, $srcW];
                    }
                    if ($rotated) {
                        imagedestroy($srcImg);
                        $srcImg = $rotated;
                    }
                }
            } elseif ($imgType === IMAGETYPE_PNG && function_exists('imagecreatefrompng')) {
                $srcImg = @imagecreatefrompng($srcPath);
            } elseif ($imgType === IMAGETYPE_GIF && function_exists('imagecreatefromgif')) {
                $srcImg = @imagecreatefromgif($srcPath);
            } elseif (defined('IMAGETYPE_WEBP') && $imgType === IMAGETYPE_WEBP && function_exists('imagecreatefromwebp')) {
                $srcImg = @imagecreatefromwebp($srcPath);
            }

            if (!$srcImg) {
                return $origUrl;
            }

            $ratio = min($maxWidth / $srcW, $maxHeight / $srcH, 1.0);
            $dstW = max(1, (int)round($srcW * $ratio));
            $dstH = max(1, (int)round($srcH * $ratio));

            $dstImg = imagecreatetruecolor($dstW, $dstH);
            if (!$dstImg) {
                imagedestroy($srcImg);
                return $origUrl;
            }

            $white = imagecolorallocate($dstImg, 255, 255, 255);
            imagefilledrectangle($dstImg, 0, 0, $dstW, $dstH, $white);
            imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

            $ok = @imagejpeg($dstImg, $thumbPath, $quality);
            imagedestroy($dstImg);
            imagedestroy($srcImg);

            if ($ok && is_file($thumbPath)) {
                return $thumbUrl;
            }
        } catch (\Throwable $e) {
            return $origUrl;
        }

        return $origUrl;
    }
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file_display_name', 'id_doi_tuong'], 'required'],
            [['loai_file', 'nguoi_tao', 'id_doi_tuong'], 'integer'],
            [['thoi_gian_tao'], 'safe'],
            [['ghi_chu'], 'string'],
            [['file_name', 'file_type', 'file_size', 'file_display_name'], 'string', 'max' => 255],
            [['doi_tuong'], 'string', 'max' => 20],
            [['file'], 'file'],
            [['loai_file'], 'exist', 'skipOnError' => true, 'targetClass' => LoaiFileBase::class, 'targetAttribute' => ['loai_file' => 'id']],
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'loai_file' => 'Loại file',
            'file_name' => 'Tên file',
            'file_type' => 'Loại tệp',
            'file_size' => 'Dung lượng',
            'file_display_name' => 'Tên hiển thị',
            'nguoi_tao' => 'Người tạo',
            'thoi_gian_tao' => 'Thời gian tạo',
            'doi_tuong' => 'Đối tượng', //<vanban/hocvien..>
            'id_doi_tuong' => 'ID đối tượng tham chiếu', //id từ table van_ban, hoc_vien...
            'ghi_chu' => 'Ghi chú',
            'file' => 'Tệp tin'
        ];
    }
    
    /**
     * xoa file QR code
     */
    private function deleteFile()
    {
        $filePath = $this::getFolderRootDocument() . $this->getFileSaveName();
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        $thumbPath = $this::getFolderRootThumbs() . $this->getThumbSaveName();
        if (file_exists($thumbPath)) {
            @unlink($thumbPath);
        }
    }
    /**
     * xoa tat ca file tham chieu
     */
    public static function deleteFileThamChieu($doiTuong, $idDoiTuong){
        $files = File::findAll(['doi_tuong'=>$doiTuong, 'id_doi_tuong'=>$idDoiTuong]);
        if($files){
            foreach ($files as $file){
                $file->delete();
            }
        }
    }
    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert) {
        if ($this->isNewRecord) {
            if ($this->nguoi_tao === null && Yii::$app->has('user') && Yii::$app->user->identity) {
                $this->nguoi_tao = Yii::$app->user->identity->id;
            }
            if ($this->thoi_gian_tao === null) {
                $this->thoi_gian_tao = date('Y-m-d H:i:s');
            }
        }
        return parent::beforeSave($insert);
    }
    /**
     * {@inheritdoc}
     * xoa file anh, tai lieu, lich su sau khi xoa du lieu
     */
    public function afterDelete()
    {
        //xoa file
        $this->deleteFile();
        
        return parent::afterDelete();
    }
}