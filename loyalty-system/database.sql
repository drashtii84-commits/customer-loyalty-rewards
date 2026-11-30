CREATE DATABASE IF NOT EXISTS loyalty_rewards_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loyalty_rewards_db;

CREATE TABLE admins (
 admin_id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
 customer_id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 mobile VARCHAR(20) NOT NULL UNIQUE,
 email VARCHAR(150) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 points_balance INT NOT NULL DEFAULT 0,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CHECK(points_balance >= 0)
) ENGINE=InnoDB;

CREATE TABLE products (
 product_id INT AUTO_INCREMENT PRIMARY KEY,
 product_name VARCHAR(150) NOT NULL,
 description TEXT NULL,
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 reward_points INT NOT NULL DEFAULT 0,
 product_image VARCHAR(255) NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CHECK(price >= 0), CHECK(reward_points >= 0)
) ENGINE=InnoDB;

CREATE TABLE qr_codes (
 qr_id BIGINT AUTO_INCREMENT PRIMARY KEY,
 product_id INT NOT NULL,
 token_hash CHAR(64) NOT NULL UNIQUE,
 status ENUM('unused','redeemed','voided') NOT NULL DEFAULT 'unused',
 generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 redeemed_at DATETIME NULL,
 redeemed_by INT NULL,
 CONSTRAINT fk_qr_product FOREIGN KEY(product_id) REFERENCES products(product_id),
 CONSTRAINT fk_qr_customer FOREIGN KEY(redeemed_by) REFERENCES customers(customer_id),
 INDEX idx_qr_status(status)
) ENGINE=InnoDB;

CREATE TABLE scan_transactions (
 scan_id BIGINT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 qr_id BIGINT NOT NULL,
 points_earned INT NOT NULL DEFAULT 0,
 scan_status ENUM('success','rejected') NOT NULL,
 rejection_reason VARCHAR(255) NULL,
 scanned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(customer_id) REFERENCES customers(customer_id),
 FOREIGN KEY(qr_id) REFERENCES qr_codes(qr_id),
 INDEX idx_scan_customer_date(customer_id,scanned_at)
) ENGINE=InnoDB;

CREATE TABLE rewards (
 reward_id INT AUTO_INCREMENT PRIMARY KEY,
 reward_name VARCHAR(150) NOT NULL,
 description TEXT NULL,
 required_points INT NOT NULL,
 reward_image VARCHAR(255) NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CHECK(required_points > 0)
) ENGINE=InnoDB;

CREATE TABLE reward_redemptions (
 redemption_id BIGINT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 reward_id INT NOT NULL,
 coupon_code VARCHAR(100) NOT NULL UNIQUE,
 points_used INT NOT NULL,
 redemption_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 status ENUM('active','used','expired') NOT NULL DEFAULT 'active',
 FOREIGN KEY(customer_id) REFERENCES customers(customer_id),
 FOREIGN KEY(reward_id) REFERENCES rewards(reward_id),
 INDEX idx_redemption_customer(customer_id)
) ENGINE=InnoDB;

CREATE TABLE points_transactions (
 transaction_id BIGINT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 transaction_type ENUM('earn','redeem','adjustment') NOT NULL,
 points INT NOT NULL,
 reference_id BIGINT NULL,
 description VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(customer_id) REFERENCES customers(customer_id),
 INDEX idx_points_customer_date(customer_id,created_at)
) ENGINE=InnoDB;

INSERT INTO products(product_name,description,price,reward_points) VALUES
('Biscuit Box','Sample product; edit or remove after installation.',100.00,10),
('Chocolate Box','Sample product; edit or remove after installation.',150.00,15);
INSERT INTO rewards(reward_name,description,required_points) VALUES
('₹50 Discount Coupon','Sample reward.',100),
('₹100 Discount Coupon','Sample reward.',200),
('₹200 Discount Coupon','Sample reward.',400);
-- Create an admin password hash with PHP password_hash(); see README.md.
