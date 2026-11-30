-- =====================================================
-- Database : konservasi_energi_rafa
-- Tabel    : users, siswa, perangkat, checklist, detail_checklist
-- DBMS     : MySQL / MariaDB (XAMPP)
-- Catatan  : Password contoh ditulis polos; otomatis di-hash saat login pertama.
-- =====================================================

CREATE DATABASE IF NOT EXISTS konservasi_energi_rafa
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE konservasi_energi_rafa;

CREATE TABLE IF NOT EXISTS users (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username   VARCHAR(50)  NOT NULL,
  password   VARCHAR(255) NOT NULL,
  nama       VARCHAR(100) NOT NULL,
  level      ENUM('Admin','Guru','Siswa') NOT NULL DEFAULT 'Siswa',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS siswa (
  nis        VARCHAR(20)  NOT NULL,
  nama       VARCHAR(100) NOT NULL,
  kelas      VARCHAR(30)  NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (nis)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS perangkat (
  id_perangkat   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_perangkat VARCHAR(100) NOT NULL,
  jenis          VARCHAR(100) NULL,
  keterangan     TEXT NULL,
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_perangkat)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS checklist (
  id_checklist INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nis          VARCHAR(20)  NOT NULL,
  tanggal      DATE NOT NULL,
  jam          TIME NOT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_checklist),
  KEY idx_checklist_nis (nis),
  CONSTRAINT fk_checklist_siswa FOREIGN KEY (nis) REFERENCES siswa (nis)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_checklist (
  id_detail    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_checklist INT UNSIGNED NOT NULL,
  id_perangkat INT UNSIGNED NOT NULL,
  tahapan      VARCHAR(50)  NOT NULL,
  kondisi      VARCHAR(100) NOT NULL,
  status       ENUM('Ya','Tidak') NOT NULL DEFAULT 'Ya',
  keterangan   TEXT NULL,
  PRIMARY KEY (id_detail),
  KEY idx_detail_checklist (id_checklist),
  KEY idx_detail_perangkat (id_perangkat),
  CONSTRAINT fk_detail_checklist FOREIGN KEY (id_checklist) REFERENCES checklist (id_checklist)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detail_perangkat FOREIGN KEY (id_perangkat) REFERENCES perangkat (id_perangkat)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data awal
INSERT INTO users (username, password, nama, level) VALUES
  ('admin',  'admin123', 'Administrator', 'Admin'),
  ('guru1',  'guru123',  'Guru Contoh',   'Guru'),
  ('siswa1', 'siswa123', 'Siswa Contoh',  'Siswa');

INSERT INTO siswa (nis, nama, kelas) VALUES ('12345', 'Siswa Contoh', 'XII RPL 1');

INSERT INTO perangkat (nama_perangkat, jenis, keterangan) VALUES
  ('Lampu LED', 'Penerangan',  'Ruang kelas XII RPL 1'),
  ('AC Split',  'Pendingin',   'Ruang guru'),
  ('Proyektor', 'Elektronik',  'Ruang kelas XII RPL 1'),
  ('Komputer',  'Elektronik',  'Lab komputer');
