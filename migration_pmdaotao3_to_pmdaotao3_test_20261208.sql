-- =============================================================================
-- File SQL đồng bộ cấu trúc từ `pmdaotao3` sang `pmdaotao3_test`
-- Ngày xuất: 2026-12-08
-- Hướng dẫn: Import thủ công file này vào database `pmdaotao3_test`
--
-- TÓM TẮT THAY ĐỔI:
--   1. Tạo 5 bảng mới của phân hệ Chi tiết Tài sản:
--      - `cp_loai_chi_tiet`
--      - `cp_nhom_chi_tiet`
--      - `cp_chi_tiet`
--      - `cp_loai_tai_san_has_loai_chi_tiet`
--      - `cp_tai_san_chi_tiet`
--   2. Cập nhật bảng `cp_tai_san`:
--      - Thêm 4 cột: `parent_id`, `nguon_du_lieu`, `ref_id`, `toa_do`
--      - Thêm 2 index: `idx_tai_san_parent_id`, `uq_tai_san_nguon_ref`
--      - Thêm khóa ngoại: `fk_tai_san_parent` (ON DELETE SET NULL)
--   3. Cập nhật bảng `ptx_xe`:
--      - Thêm cột `autoid` (varchar(100) DEFAULT '')
--   4. Cập nhật bảng `ptx_xe_loai_giay_to`:
--      - Điều chỉnh `la_bat_buoc` (tinyint NULL DEFAULT '0')
--
-- CÁC ĐIỂM KHÁC BIỆT ĐÃ BỎ QUA CÓ CHỦ ĐÍCH ĐỂ AN TOÀN DỮ LIỆU `pmdaotao3_test`:
--   - Bảng `ptx_xe_luot_ra_vao`: chỉ có ở `pmdaotao3_test` -> giữ nguyên, không xóa.
--   - Cột `ptx_xe_camera_logs.camera`: `pmdaotao3_test` đang là varchar(50) và có
--     dữ liệu dài 21 ký tự -> giữ nguyên varchar(50), không thu nhỏ về varchar(20).
--   - Cột `ptx_xe.ma_mau`: `pmdaotao3_test` đang là varchar(255) (rộng hơn 50) -> giữ nguyên.
--   - Khóa ngoại bảng `hv_hoc_vien`: `pmdaotao3_test` đã có đủ FK cho `id_hang` và
--     `id_hoc_phi` (chỉ khác tên constraint) -> giữ nguyên.
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------------------------------
-- 1. TẠO 5 BẢNG MỚI
-- -----------------------------------------------------------------------------

-- 1.1. Bảng `cp_loai_chi_tiet`
CREATE TABLE IF NOT EXISTS `cp_loai_chi_tiet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_loai` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nguoi_tao` int DEFAULT NULL,
  `thoi_gian_tao` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1.2. Bảng `cp_nhom_chi_tiet`
CREATE TABLE IF NOT EXISTS `cp_nhom_chi_tiet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_nhom` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nguoi_tao` int DEFAULT NULL,
  `thoi_gian_tao` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1.3. Bảng `cp_chi_tiet`
CREATE TABLE IF NOT EXISTS `cp_chi_tiet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `loai_chi_tiet_id` int NOT NULL,
  `nhom_chi_tiet_id` int NOT NULL,
  `ten_chi_tiet` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ghi_chu` text COLLATE utf8mb4_unicode_ci,
  `default_in_parent` tinyint NOT NULL,
  `nguoi_tao` int DEFAULT NULL,
  `thoi_gian_tao` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `loai_chi_tiet_tiet_id` (`loai_chi_tiet_id`),
  KEY `nhom_chi_tiet_id` (`nhom_chi_tiet_id`),
  CONSTRAINT `cp_chi_tiet_ibfk_1` FOREIGN KEY (`loai_chi_tiet_id`) REFERENCES `cp_loai_chi_tiet` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `cp_chi_tiet_ibfk_2` FOREIGN KEY (`nhom_chi_tiet_id`) REFERENCES `cp_nhom_chi_tiet` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1.4. Bảng `cp_loai_tai_san_has_loai_chi_tiet`
CREATE TABLE IF NOT EXISTS `cp_loai_tai_san_has_loai_chi_tiet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `loai_tai_san_id` int NOT NULL,
  `loai_chi_tiet_id` int NOT NULL,
  `nguoi_tao` int DEFAULT NULL,
  `thoi_gian_tao` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `loai_tai_san_id` (`loai_tai_san_id`),
  KEY `loai_chi_tiet_id` (`loai_chi_tiet_id`),
  CONSTRAINT `cp_loai_tai_san_has_loai_chi_tiet_ibfk_1` FOREIGN KEY (`loai_chi_tiet_id`) REFERENCES `cp_loai_chi_tiet` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_lts_hlct_loai_tai_san` FOREIGN KEY (`loai_tai_san_id`) REFERENCES `cp_loai_tai_san` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1.5. Bảng `cp_tai_san_chi_tiet`
CREATE TABLE IF NOT EXISTS `cp_tai_san_chi_tiet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tai_san_id` int NOT NULL,
  `chi_tiet_id` int NOT NULL,
  `gia_tri` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `so_luong` float DEFAULT '1',
  `don_vi_tinh` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ghi_chu` text COLLATE utf8mb4_unicode_ci,
  `nguoi_tao` int DEFAULT NULL,
  `thoi_gian_tao` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tai_san_id` (`tai_san_id`),
  KEY `chi_tiet_id` (`chi_tiet_id`),
  CONSTRAINT `fk_tsct_chi_tiet` FOREIGN KEY (`chi_tiet_id`) REFERENCES `cp_chi_tiet` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_tsct_tai_san` FOREIGN KEY (`tai_san_id`) REFERENCES `cp_tai_san` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. CẬP NHẬT CỘT, INDEX & KHÓA NGOẠI TRÊN CÁC BẢNG HIỆN CÓ
-- -----------------------------------------------------------------------------

-- 2.1. Bảng `cp_tai_san`: thêm cột cha-con, liên kết ptx_xe, tọa độ bản đồ
ALTER TABLE `cp_tai_san`
  ADD COLUMN `parent_id` int NULL DEFAULT NULL COMMENT 'ID tài sản cha (nếu là tài sản thành phần)' AFTER `id`,
  ADD COLUMN `nguon_du_lieu` varchar(50) NULL DEFAULT NULL COMMENT 'Nguồn liên kết ngoài (vd: PTX_XE)' AFTER `parent_id`,
  ADD COLUMN `ref_id` int NULL DEFAULT NULL COMMENT 'ID bản ghi gốc ở bảng nguồn (vd: ptx_xe.id)' AFTER `nguon_du_lieu`,
  ADD COLUMN `toa_do` varchar(100) NULL DEFAULT NULL COMMENT 'Tọa độ GPS (lat,lng) chấm trên bản đồ' AFTER `vi_tri_id`,
  ADD INDEX `idx_tai_san_parent_id` (`parent_id`),
  ADD UNIQUE INDEX `uq_tai_san_nguon_ref` (`nguon_du_lieu`, `ref_id`),
  ADD CONSTRAINT `fk_tai_san_parent` FOREIGN KEY (`parent_id`) REFERENCES `cp_tai_san` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

-- 2.2. Bảng `ptx_xe`: thêm cột `autoid`
ALTER TABLE `ptx_xe`
  ADD COLUMN `autoid` varchar(100) NOT NULL DEFAULT '' AFTER `id_don_vi_so_huu`;

-- 2.3. Bảng `ptx_xe_loai_giay_to`: cập nhật thuộc tính cột `la_bat_buoc`
ALTER TABLE `ptx_xe_loai_giay_to`
  MODIFY COLUMN `la_bat_buoc` tinyint NULL DEFAULT '0';

SET FOREIGN_KEY_CHECKS = 1;
