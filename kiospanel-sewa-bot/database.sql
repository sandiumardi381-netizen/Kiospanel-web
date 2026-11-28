CREATE DATABASE IF NOT EXISTS kiospanel_sewa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kiospanel_sewa;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE plans (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 description TEXT NULL,
 price INT UNSIGNED NOT NULL,
 duration_days SMALLINT UNSIGNED NOT NULL DEFAULT 30,
 resource_label VARCHAR(190) NOT NULL DEFAULT '1 bot',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_code VARCHAR(32) NOT NULL UNIQUE,
 user_id BIGINT UNSIGNED NOT NULL,
 plan_id BIGINT UNSIGNED NOT NULL,
 amount INT UNSIGNED NOT NULL,
 status ENUM('pending','waiting_verification','active','rejected','expired') NOT NULL DEFAULT 'pending',
 payment_proof VARCHAR(255) NULL,
 admin_note TEXT NULL,
 starts_at DATETIME NULL,
 expires_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id),
 CONSTRAINT fk_orders_plan FOREIGN KEY (plan_id) REFERENCES plans(id)
) ENGINE=InnoDB;

INSERT INTO plans (name,description,price,duration_days,resource_label) VALUES
('Starter Bot','Untuk menjalankan 1 bot ringan.',15000,30,'1 bot • resource dasar'),
('Pro Bot','Untuk bot aktif dengan kebutuhan menengah.',35000,30,'2 bot • resource menengah'),
('Business Bot','Untuk kebutuhan bisnis dan beberapa bot.',75000,30,'5 bot • resource lebih besar');
