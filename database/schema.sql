-- ============================================================================
--  Omargram - database schema
--  Target: Hostinger MySQL / MariaDB (shared hosting) via phpMyAdmin import
--          (also works on MySQL 5.7+, MySQL 8 and MariaDB 10.3+)
--
--  HOW TO IMPORT (Hostinger):
--    1. hPanel -> Websites -> Databases -> Management: create a database + user
--    2. Click "Enter phpMyAdmin" for that database and select it in the left tree
--    3. Tab "Import" -> choose this file (schema.sql) -> Import
--
--  Notes:
--    * No CREATE DATABASE / USE statement on purpose - shared hosting does not
--      allow it. phpMyAdmin imports into the database you selected.
--    * Every table uses CREATE TABLE IF NOT EXISTS, so re-importing never
--      deletes existing data.
--    * Table/column names match the original Omargram code (users.ID,
--      posts.Post_ID, ...), so an old data-only export can be imported too.
-- ============================================================================

SET NAMES utf8mb4;

-- ----------------------------------------------------------------------------
--  users
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `ID`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`    VARCHAR(50)  NOT NULL,
  `email`       VARCHAR(190) NOT NULL,
  `PWD`         VARCHAR(255) NOT NULL COMMENT 'password_hash() output - never plain text',
  `user_avatar` VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'file name inside uploads/avatars/',
  `Date`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'registered at',
  PRIMARY KEY (`ID`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
--  posts
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `posts` (
  `Post_ID`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED NOT NULL,
  `Description` TEXT         NOT NULL,
  `image`       VARCHAR(255) NOT NULL COMMENT 'file name inside uploads/posts/',
  `likes`       INT          NOT NULL DEFAULT 0 COMMENT 'cached COUNT(*) of table liked',
  `Date`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Post_ID`),
  KEY `idx_posts_user` (`user_id`),
  CONSTRAINT `fk_posts_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
--  stories
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `stories` (
  `Story_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`  INT UNSIGNED NOT NULL,
  `text`     TEXT         NOT NULL,
  `image`    VARCHAR(255) NOT NULL COMMENT 'file name inside uploads/stories/',
  `Date`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Story_ID`),
  KEY `idx_stories_user` (`user_id`),
  CONSTRAINT `fk_stories_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
--  comments
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `comments` (
  `Comment_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_nr`    INT UNSIGNED NOT NULL COMMENT 'author -> users.ID',
  `post_nr`    INT UNSIGNED NOT NULL COMMENT 'commented post -> posts.Post_ID',
  `comment`    TEXT         NOT NULL,
  `Date`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Comment_ID`),
  KEY `idx_comments_post` (`post_nr`),
  KEY `idx_comments_user` (`user_nr`),
  CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_nr`)
    REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_comments_post` FOREIGN KEY (`post_nr`)
    REFERENCES `posts` (`Post_ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
--  liked  (one row = one user likes one post; the pair is unique)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `liked` (
  `post_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `Date`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`, `user_id`),
  KEY `idx_liked_user` (`user_id`),
  CONSTRAINT `fk_liked_post` FOREIGN KEY (`post_id`)
    REFERENCES `posts` (`Post_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_liked_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
