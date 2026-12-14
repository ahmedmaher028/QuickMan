-- QuickMan MySQL Database Bootstrap Script
-- Run with: mysql -u root -p < database/mysql-init.sql

CREATE DATABASE IF NOT EXISTS `quickman`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE DATABASE IF NOT EXISTS `quickman_testing`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
