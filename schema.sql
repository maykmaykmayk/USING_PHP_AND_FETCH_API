CREATE DATABASE IF NOT EXISTS user_management;
USE user_management;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_is_admin (is_admin)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, firstname, lastname, password, is_admin) 
VALUES ('admin', 'Admin', 'User', '$2y$10$xCQ8KhcWOAl4jpfjLCBuDuGNoDOqV3AClk2PBMvklKSnVxsKN.cBC', TRUE)
ON DUPLICATE KEY UPDATE username = username;
