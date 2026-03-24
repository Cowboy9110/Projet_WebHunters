CREATE DATABASE IF NOT EXISTS game_corner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE game_corner;

CREATE TABLE roles (
    id_role    INT AUTO_INCREMENT PRIMARY KEY,
    role_name  VARCHAR(50) NOT NULL
);

CREATE TABLE users (
    id_user    INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100) NOT NULL,
    email      VARCHAR(255) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    avatar     VARCHAR(255),
    bio        TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_role    INT NOT NULL,
    FOREIGN KEY (id_role) REFERENCES roles(id_role)
);

CREATE TABLE games (
    id_game      INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(255) NOT NULL,
    description  TEXT,
    release_date DATE,
    cover_image  VARCHAR(255)
);

CREATE TABLE categories (
    id_category   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

CREATE TABLE platforms (
    id_platform   INT AUTO_INCREMENT PRIMARY KEY,
    platform_name VARCHAR(100) NOT NULL
);

CREATE TABLE game_categories (
    id_game     INT NOT NULL,
    id_category INT NOT NULL,
    PRIMARY KEY (id_game, id_category),
    FOREIGN KEY (id_game) REFERENCES games(id_game),
    FOREIGN KEY (id_category) REFERENCES categories(id_category)
);

CREATE TABLE game_platforms (
    id_game     INT NOT NULL,
    id_platform INT NOT NULL,
    PRIMARY KEY (id_game, id_platform),
    FOREIGN KEY (id_game) REFERENCES games(id_game),
    FOREIGN KEY (id_platform) REFERENCES platforms(id_platform)
);

CREATE TABLE reviews (
    id_review  INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(255) NOT NULL,
    content    TEXT,
    rating     INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user    INT NOT NULL,
    id_game    INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_game) REFERENCES games(id_game)
);

CREATE TABLE review_likes (
    id_user   INT NOT NULL,
    id_review INT NOT NULL,
    PRIMARY KEY (id_user, id_review),
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_review) REFERENCES reviews(id_review)
);

CREATE TABLE comments (
    id_comment INT AUTO_INCREMENT PRIMARY KEY,
    content    TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user    INT NOT NULL,
    id_review  INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_review) REFERENCES reviews(id_review)
);

CREATE TABLE comment_likes (
    id_user    INT NOT NULL,
    id_comment INT NOT NULL,
    PRIMARY KEY (id_user, id_comment),
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_comment) REFERENCES comments(id_comment)
);

CREATE TABLE wiki_articles (
    id_article INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(255) NOT NULL,
    content    TEXT,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    id_user    INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE game_lists (
    id_list   INT AUTO_INCREMENT PRIMARY KEY,
    list_name VARCHAR(50) NOT NULL,
    id_user   INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE game_list_entries (
    id_list INT NOT NULL,
    id_game INT NOT NULL,
    PRIMARY KEY (id_list, id_game),
    FOREIGN KEY (id_list) REFERENCES game_lists(id_list),
    FOREIGN KEY (id_game) REFERENCES games(id_game)
);

CREATE TABLE friends (
    id_user1 INT NOT NULL,
    id_user2 INT NOT NULL,
    PRIMARY KEY (id_user1, id_user2),
    FOREIGN KEY (id_user1) REFERENCES users(id_user),
    FOREIGN KEY (id_user2) REFERENCES users(id_user)
);

CREATE TABLE subscriptions (
    id_follower INT NOT NULL,
    id_followed INT NOT NULL,
    PRIMARY KEY (id_follower, id_followed),
    FOREIGN KEY (id_follower) REFERENCES users(id_user),
    FOREIGN KEY (id_followed) REFERENCES users(id_user)
);

CREATE TABLE messages (
    id_message INT AUTO_INCREMENT PRIMARY KEY,
    content    TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user    INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE newsletters (
    id_newsletter INT AUTO_INCREMENT PRIMARY KEY,
    subject       VARCHAR(255) NOT NULL,
    content       TEXT,
    sent_at       DATETIME
);

CREATE TABLE newsletter_subscribers (
    id_user       INT NOT NULL,
    id_newsletter INT NOT NULL,
    PRIMARY KEY (id_user, id_newsletter),
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_newsletter) REFERENCES newsletters(id_newsletter)
);

CREATE TABLE logs (
    id_log     INT AUTO_INCREMENT PRIMARY KEY,
    action     VARCHAR(255),
    ip_address VARCHAR(45),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user    INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE captcha_images (
    id_captcha INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255),
    solution   VARCHAR(100)
);

INSERT INTO roles (id_role, role_name) VALUES (1, 'admin'), (2, 'user');
