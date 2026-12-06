SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `#__mblocks_content_blocks` (
    `context` VARCHAR(120) NOT NULL,
    `item_id` INT UNSIGNED NOT NULL,
    `position` VARCHAR(20) NOT NULL DEFAULT 'after',
    `blocks_json` LONGTEXT NOT NULL,
    `modified` DATETIME NOT NULL,
    PRIMARY KEY (`context`, `item_id`),
    KEY `idx_mblocks_item` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__mblocks_layouts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `alias` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `thumbnail` VARCHAR(512) NOT NULL DEFAULT '',
    `catid` INT UNSIGNED NOT NULL DEFAULT 0,
    `category` VARCHAR(100) NOT NULL DEFAULT 'general',
    `mode` VARCHAR(32) NOT NULL DEFAULT 'blocks',
    `blocks_json` LONGTEXT NOT NULL,
    `html_code` LONGTEXT NOT NULL,
    `published` TINYINT(1) NOT NULL DEFAULT 1,
    `created` DATETIME NOT NULL,
    `modified` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_mblocks_layout_alias` (`alias`),
    KEY `idx_mblocks_layout_cat` (`catid`),
    KEY `idx_mblocks_layout_pub` (`published`, `category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__mblocks_cache` (
    `cache_key` VARCHAR(128) NOT NULL,
    `payload` MEDIUMTEXT NOT NULL,
    `expires_at` DATETIME NOT NULL,
    PRIMARY KEY (`cache_key`),
    KEY `idx_mblocks_cache_exp` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
