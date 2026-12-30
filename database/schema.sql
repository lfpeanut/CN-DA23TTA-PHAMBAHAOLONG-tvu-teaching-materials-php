-- Website quản lý kho tài liệu giảng dạy - Đại học Trà Vinh
-- Cơ sở dữ liệu: 10 bảng theo sơ đồ ERD (khóa chính/khóa ngoại đặt tên ma_...)
-- Chạy file này trong phpMyAdmin (tab Import) hoặc: mysql -u root < schema.sql

SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS kho_tai_lieu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kho_tai_lieu;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS de_xuat_hoc_phan, phan_cong, bao_loi, de_xuat_mua_sach, tep_dinh_kem, tai_lieu_hoc_phan, ctdt_hoc_phan,
    tai_lieu, chuong_trinh_dao_tao, hoc_phan, nganh, don_vi, nguoi_dung;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE don_vi (
    ma_don_vi   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_don_vi  VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE nganh (
    ma_nganh    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_nganh   VARCHAR(150) NOT NULL,
    ma_don_vi   INT UNSIGNED NOT NULL,
    UNIQUE KEY uq_nganh (ten_nganh, ma_don_vi),
    CONSTRAINT fk_nganh_don_vi FOREIGN KEY (ma_don_vi) REFERENCES don_vi(ma_don_vi)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE hoc_phan (
    ma_hoc_phan  VARCHAR(20) PRIMARY KEY,
    ten_hoc_phan VARCHAR(150) NOT NULL,
    so_tin_chi   TINYINT UNSIGNED NOT NULL DEFAULT 3
) ENGINE=InnoDB;

CREATE TABLE chuong_trinh_dao_tao (
    ma_ctdt    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_ctdt   VARCHAR(200) NOT NULL,
    ma_nganh   INT UNSIGNED NOT NULL,
    CONSTRAINT fk_ctdt_nganh FOREIGN KEY (ma_nganh) REFERENCES nganh(ma_nganh)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ctdt_hoc_phan (
    ma_ctdt      INT UNSIGNED NOT NULL,
    ma_hoc_phan  VARCHAR(20) NOT NULL,
    PRIMARY KEY (ma_ctdt, ma_hoc_phan),
    CONSTRAINT fk_ch_ctdt FOREIGN KEY (ma_ctdt) REFERENCES chuong_trinh_dao_tao(ma_ctdt)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ch_hp FOREIGN KEY (ma_hoc_phan) REFERENCES hoc_phan(ma_hoc_phan)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tai_lieu (
    ma_tai_lieu      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_tai_lieu     VARCHAR(255) NOT NULL,
    tac_gia          VARCHAR(255) NOT NULL,
    loai_tai_lieu    ENUM('sach_giay','giao_trinh_dien_tu','slide','tep_noi_dung') NOT NULL DEFAULT 'sach_giay',
    duong_dan_opac   VARCHAR(500) NULL,
    ky_hieu_xep_gia  VARCHAR(50)  NULL,
    ma_don_vi        INT UNSIGNED NOT NULL,
    KEY idx_tl_ten (ten_tai_lieu),
    CONSTRAINT fk_tl_don_vi FOREIGN KEY (ma_don_vi) REFERENCES don_vi(ma_don_vi)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE tai_lieu_hoc_phan (
    ma_tai_lieu  INT UNSIGNED NOT NULL,
    ma_hoc_phan  VARCHAR(20) NOT NULL,
    PRIMARY KEY (ma_tai_lieu, ma_hoc_phan),
    CONSTRAINT fk_tlhp_tl FOREIGN KEY (ma_tai_lieu) REFERENCES tai_lieu(ma_tai_lieu)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_tlhp_hp FOREIGN KEY (ma_hoc_phan) REFERENCES hoc_phan(ma_hoc_phan)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tep_dinh_kem (
    ma_tep       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_tai_lieu  INT UNSIGNED NOT NULL,
    ten_tep      VARCHAR(255) NOT NULL,      -- tên gốc để hiển thị
    duong_dan    VARCHAR(255) NOT NULL,      -- tên tệp đã đổi ngẫu nhiên trong thư mục uploads
    loai_tep     ENUM('slide','noi_dung') NOT NULL DEFAULT 'noi_dung',
    CONSTRAINT fk_tep_tl FOREIGN KEY (ma_tai_lieu) REFERENCES tai_lieu(ma_tai_lieu)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE nguoi_dung (
    ma_nguoi_dung  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_dang_nhap  VARCHAR(50)  NOT NULL UNIQUE,
    mat_khau_bam   VARCHAR(255) NOT NULL,
    ho_ten         VARCHAR(100) NOT NULL,
    vai_tro        ENUM('quan_tri','giang_vien','sinh_vien') NOT NULL DEFAULT 'sinh_vien'
) ENGINE=InnoDB;

CREATE TABLE de_xuat_mua_sach (
    ma_de_xuat     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_nguoi_dung  INT UNSIGNED NOT NULL,
    ma_hoc_phan    VARCHAR(20)  NOT NULL,
    ten_sach       VARCHAR(255) NOT NULL,
    tac_gia        VARCHAR(255) NOT NULL,
    ly_do          TEXT NOT NULL,
    trang_thai     ENUM('cho_duyet','chap_nhan','tu_choi') NOT NULL DEFAULT 'cho_duyet',
    ngay_de_xuat   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_dx_nd FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_dx_hp FOREIGN KEY (ma_hoc_phan) REFERENCES hoc_phan(ma_hoc_phan)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
