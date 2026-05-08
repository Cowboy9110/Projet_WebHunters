USE game_corner;



ALTER TABLE users
ADD COLUMN last_login DATETIME DEFAULT NULL,
ADD COLUMN is_active  TINYINT(1) DEFAULT 1;



ALTER TABLE reviews
ADD COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending';



ALTER TABLE comments
ADD COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending';



ALTER TABLE captcha_images
ADD COLUMN display_order VARCHAR(50) DEFAULT '1,2,3,4,5,6,7,8,9';




CREATE TABLE permissions (
    id_permission   INT AUTO_INCREMENT PRIMARY KEY,
    permission_name VARCHAR(100) NOT NULL
);

CREATE TABLE role_permissions (
    id_role       INT NOT NULL,
    id_permission INT NOT NULL,
    PRIMARY KEY (id_role, id_permission),
    FOREIGN KEY (id_role) REFERENCES roles(id_role),
    FOREIGN KEY (id_permission) REFERENCES permissions(id_permission)
);

CREATE TABLE settings (
    id_setting    INT AUTO_INCREMENT PRIMARY KEY,
    setting_key   VARCHAR(100) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL
);