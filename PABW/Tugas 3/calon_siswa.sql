CREATE DATABASE IF NOT EXISTS pendaftaran_siswa
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE pendaftaran_siswa;

CREATE TABLE `calon_siswa` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(64) NOT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `jenis_kelamin` VARCHAR(16) NOT NULL,
  `agama` VARCHAR(16) NOT NULL,
  `sekolah_asal` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;