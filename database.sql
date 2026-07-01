-- SQL schema cho dự án QLHSSV
-- Import file này vào MySQL / MariaDB.

CREATE DATABASE IF NOT EXISTS `manage_sv` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `manage_sv`;

-- Bảng quản lý tài khoản người dùng
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fullname` VARCHAR(191) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('student','teacher','admin') NOT NULL DEFAULT 'student',
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng danh sách sinh viên / học viên
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ma_sv` VARCHAR(50) NOT NULL,
  `ten` VARCHAR(191) NOT NULL,
  `lop` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(191) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_ma_sv_unique` (`ma_sv`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng khóa học
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `price` VARCHAR(50) DEFAULT 'Miễn phí',
  `image` VARCHAR(255) DEFAULT NULL,
  `teacher` VARCHAR(191) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng đăng ký học/ghi danh khóa học
CREATE TABLE IF NOT EXISTS `enrollments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `course_id` INT UNSIGNED NOT NULL,
  `enrolled_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `enrollments_user_id_index` (`user_id`),
  KEY `enrollments_course_id_index` (`course_id`),
  CONSTRAINT `enrollments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu để kiểm tra
INSERT INTO `users` (`fullname`, `email`, `password`, `role`) VALUES
('Nguyễn Văn A', 'admin@example.com', '$2y$10$e0NRrY5Qm9l8eP0N1kyp6eaU9ePv3GUZB8dW5UohwqjD3Zzv1CxkG', 'admin');

INSERT INTO `students` (`ma_sv`, `ten`, `lop`, `email`) VALUES
('SV001', 'Nguyễn Văn A', 'CNTT1', 'nva@example.com'),
('SV002', 'Trần Thị B', 'CNTT2', 'ttb@example.com');

INSERT INTO `courses` (`title`, `description`, `price`, `image`, `teacher`) VALUES
('Lập trình PHP MVC cơ bản', 'Khóa học hướng dẫn xây dựng website bằng PHP theo mô hình MVC.', '599000', 'php-mvc.jpg', 'Giảng viên A'),
('Prompt Engineering & AI', 'Học cách xây dựng prompt và ứng dụng AI hiệu quả.', '0', 'ai-prompt.jpg', 'Giảng viên B');
