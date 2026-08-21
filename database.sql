CREATE DATABASE IF NOT EXISTS sg_psd_files
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sg_psd_files;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    status ENUM('active','blocked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    slug VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE files (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(280) NOT NULL UNIQUE,
    description TEXT NULL,
    tags VARCHAR(500) NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    preview_name VARCHAR(255) NULL,
    preview_path VARCHAR(500) NULL,
    file_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
    file_type VARCHAR(20) NOT NULL DEFAULT 'PSD',
    width INT UNSIGNED NULL,
    height INT UNSIGNED NULL,
    is_premium TINYINT(1) NOT NULL DEFAULT 0,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    downloads INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('published','draft') NOT NULL DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_files_category FOREIGN KEY (category_id) REFERENCES categories(id)
      ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_files_category(category_id),
    INDEX idx_files_status(status),
    INDEX idx_files_featured(is_featured),
    FULLTEXT KEY ft_files(title, description, tags)
) ENGINE=InnoDB;

CREATE TABLE downloads (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    file_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_download_file FOREIGN KEY (file_id) REFERENCES files(id)
      ON DELETE CASCADE,
    CONSTRAINT fk_download_user FOREIGN KEY (user_id) REFERENCES users(id)
      ON DELETE SET NULL,
    INDEX idx_downloads_file(file_id),
    INDEX idx_downloads_date(created_at)
) ENGINE=InnoDB;

CREATE TABLE settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL
) ENGINE=InnoDB;

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'SG-PSD FILES'),
('site_tagline', 'Premium PSD Files & Creative Resources'),
('footer_text', '© 2026 SG-PSD FILES. All rights reserved.'),
('announcement', 'Welcome to SG-PSD FILES — download quality design resources.');

INSERT INTO categories (name, slug) VALUES
('Posters', 'posters'),
('Wedding', 'wedding'),
('Business', 'business'),
('YouTube', 'youtube'),
('Social Media', 'social-media'),
('Templates', 'templates');

-- Create the first admin with admin/create-admin.php, then delete that file.
