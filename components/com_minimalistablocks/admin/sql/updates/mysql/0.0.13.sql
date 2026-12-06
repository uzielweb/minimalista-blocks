ALTER TABLE `#__mblocks_layouts`
    ADD COLUMN `description` TEXT NULL AFTER `alias`,
    ADD COLUMN `thumbnail` VARCHAR(512) NOT NULL DEFAULT '' AFTER `description`;
