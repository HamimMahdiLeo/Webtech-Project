CREATE DATABASE IF NOT EXISTS threaded_stories
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE threaded_stories;

CREATE TABLE IF NOT EXISTS custom_orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(120) NOT NULL,
    jersey_amount INT UNSIGNED NOT NULL,
    fabric_code VARCHAR(50) NOT NULL,
    fabric_name VARCHAR(100) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    player_design VARCHAR(255) NOT NULL,
    gk_design VARCHAR(255) DEFAULT NULL,
    detail_design VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS custom_order_players (
    player_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    player_name VARCHAR(120) NOT NULL,
    jersey_number TINYINT UNSIGNED NOT NULL,
    jersey_size ENUM('S','M','L','XL','XXL') NOT NULL,
    is_goalkeeper TINYINT(1) NOT NULL DEFAULT 0,
    sleeve_type ENUM('half','full') NOT NULL,
    CONSTRAINT fk_custom_player_order
      FOREIGN KEY (order_id) REFERENCES custom_orders(order_id)
      ON DELETE CASCADE,
    UNIQUE KEY uq_order_jersey_number (order_id, jersey_number)
) ENGINE=InnoDB;
