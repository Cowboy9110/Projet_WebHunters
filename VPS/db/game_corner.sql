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

CREATE TABLE wiki_articles (
    id_article INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(255) NOT NULL,
    content    TEXT,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    id_user    INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

INSERT INTO roles (id_role, role_name) VALUES (1, 'admin'), (2, 'user');
