-- 1. Create the Database
-- Note: Fixed the name to match your USE statement (underscore instead of space)
CREATE DATABASE IF NOT EXISTS `sam_tech_hub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sam_tech_hub`;

-- 2. Users Table
-- Removed the ALTER TABLE from inside the CREATE TABLE block
CREATE TABLE IF NOT EXISTS `users` (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    reset_token VARCHAR(255) NULL,
    token_expiry DATETIME NULL,
    role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'user',
    profile_image VARCHAR(255) DEFAULT 'default-avatar.png'
);

-- 3. Articles Table
CREATE TABLE IF NOT EXISTS `articles` (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    summary TEXT NOT NULL,
    content LONGTEXT NOT NULL,
    difficulty ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL,
    category VARCHAR(50),
    author_id INT(11) NOT NULL,
    views INT(11) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published BOOLEAN DEFAULT 1,
    CONSTRAINT fk_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Article Interactions Table
CREATE TABLE IF NOT EXISTS `article_interactions` (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    article_id INT(11) NOT NULL,
    user_id INT(11) NOT NULL,
    interaction_type ENUM('like', 'love', 'comment') NOT NULL,
    comment_text LONGTEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_article FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    CONSTRAINT fk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_like_love (article_id, user_id, interaction_type)
);

-- 5. Indexes (For performance)
CREATE INDEX idx_article_id ON article_interactions(article_id);