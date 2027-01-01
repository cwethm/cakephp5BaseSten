-- LanguageDictionary plugin — core schema skeleton
-- Phase 1: minimal tables for CRUD.
-- Run after the main app schema.  Adjust column types / charset to match your DB defaults.

-- -------------------------------------------------------
-- languages
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `languages` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(255) NOT NULL,
    `native_name` VARCHAR(255) DEFAULT NULL,
    `bcp47_tag`   VARCHAR(35)  DEFAULT NULL COMMENT 'IETF BCP 47 language tag, e.g. en, en-CA, shs',
    `iso_639_3`   CHAR(3)      DEFAULT NULL COMMENT 'ISO 639-3 code, e.g. eng, shs',
    `direction`   ENUM('ltr','rtl','ttb') NOT NULL DEFAULT 'ltr',
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `created`     DATETIME     DEFAULT NULL,
    `modified`    DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_languages_name` (`name`),
    UNIQUE KEY `uq_languages_bcp47` (`bcp47_tag`),
    UNIQUE KEY `uq_languages_iso639_3` (`iso_639_3`),
    KEY `idx_languages_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- language_varieties
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `language_varieties` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `language_id`   INT UNSIGNED NOT NULL,
    `parent_id`     INT UNSIGNED DEFAULT NULL,
    `name`          VARCHAR(255) NOT NULL,
    `code`          VARCHAR(50)  NOT NULL,
    `description`   TEXT         DEFAULT NULL,
    `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
    `display_order` SMALLINT     UNSIGNED DEFAULT NULL,
    `created`       DATETIME     DEFAULT NULL,
    `modified`      DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_lv_language_code` (`language_id`, `code`),
    KEY `idx_lv_parent` (`parent_id`),
    KEY `idx_lv_is_active` (`is_active`),
    CONSTRAINT `fk_lv_language` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_lv_parent` FOREIGN KEY (`parent_id`) REFERENCES `language_varieties` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- orthographies
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orthographies` (
    `id`                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `language_id`           INT UNSIGNED NOT NULL,
    `language_variety_id`   INT UNSIGNED DEFAULT NULL,
    `name`                  VARCHAR(255) NOT NULL,
    `code`                  VARCHAR(100) NOT NULL,
    `description`           TEXT         DEFAULT NULL,
    `normalization_profile` VARCHAR(100) DEFAULT NULL,
    `collation_profile`     VARCHAR(100) DEFAULT NULL,
    `is_default`            TINYINT(1)   NOT NULL DEFAULT 0,
    `is_active`             TINYINT(1)   NOT NULL DEFAULT 1,
    `display_order`         SMALLINT     UNSIGNED DEFAULT NULL,
    `created`               DATETIME     DEFAULT NULL,
    `modified`              DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_orth_language_id` (`language_id`),
    KEY `idx_orth_language_variety_id` (`language_variety_id`),
    KEY `idx_orth_scope_code` (`language_id`, `language_variety_id`, `code`),
    KEY `idx_orth_scope_default` (`language_id`, `language_variety_id`, `is_default`),
    KEY `idx_orth_is_active` (`is_active`),
    CONSTRAINT `fk_orth_language` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_orth_language_variety` FOREIGN KEY (`language_variety_id`) REFERENCES `language_varieties` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- dictionaries
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `dictionaries` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(255) NOT NULL,
    `description` TEXT         DEFAULT NULL,
    `created`     DATETIME     DEFAULT NULL,
    `modified`    DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_dictionaries_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- dictionaries_languages  (join table)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `dictionaries_languages` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `dictionary_id` INT UNSIGNED NOT NULL,
    `language_id`   INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_dict_lang` (`dictionary_id`, `language_id`),
    CONSTRAINT `fk_dl_dictionary` FOREIGN KEY (`dictionary_id`) REFERENCES `dictionaries` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_dl_language`   FOREIGN KEY (`language_id`)   REFERENCES `languages`    (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- lexical_entries
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `lexical_entries` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`           VARCHAR(255) NOT NULL  COMMENT 'Headword / citation form',
    `language_id`    INT UNSIGNED NOT NULL,
    `part_of_speech` VARCHAR(50)  DEFAULT NULL COMMENT 'e.g. noun, verb, adjective',
    `created`        DATETIME     DEFAULT NULL,
    `modified`       DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_le_language` (`language_id`),
    CONSTRAINT `fk_le_language` FOREIGN KEY (`language_id`) REFERENCES `languages` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- dictionaries_lexical_entries  (join table)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `dictionaries_lexical_entries` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `dictionary_id`    INT UNSIGNED NOT NULL,
    `lexical_entry_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_dict_le` (`dictionary_id`, `lexical_entry_id`),
    CONSTRAINT `fk_dle_dictionary`    FOREIGN KEY (`dictionary_id`)    REFERENCES `dictionaries`    (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_dle_lexical_entry` FOREIGN KEY (`lexical_entry_id`) REFERENCES `lexical_entries` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- senses
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `senses` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lexical_entry_id` INT UNSIGNED NOT NULL,
    `definition`       TEXT         DEFAULT NULL,
    `order`            SMALLINT     UNSIGNED DEFAULT NULL,
    `created`          DATETIME     DEFAULT NULL,
    `modified`         DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_senses_le` (`lexical_entry_id`),
    CONSTRAINT `fk_senses_le` FOREIGN KEY (`lexical_entry_id`) REFERENCES `lexical_entries` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- forms
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `forms` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lexical_entry_id` INT UNSIGNED NOT NULL,
    `language_id`      INT UNSIGNED DEFAULT NULL COMMENT 'Override language (NULL = inherit from entry)',
    `written_rep`      VARCHAR(255) NOT NULL  COMMENT 'Surface / inflected spelling',
    `form_type`        VARCHAR(50)  DEFAULT NULL COMMENT 'e.g. plural, past-tense, genitive',
    `created`          DATETIME     DEFAULT NULL,
    `modified`         DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_forms_le`   (`lexical_entry_id`),
    KEY `idx_forms_lang` (`language_id`),
    CONSTRAINT `fk_forms_le`   FOREIGN KEY (`lexical_entry_id`) REFERENCES `lexical_entries` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_forms_lang` FOREIGN KEY (`language_id`)      REFERENCES `languages`       (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
