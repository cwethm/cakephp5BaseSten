-- LanguageDictionary plugin — core schema skeleton
-- Phase 1: minimal tables for CRUD.
-- Run after the main app schema.  Adjust column types / charset to match your DB defaults.

-- -------------------------------------------------------
-- languages
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `languages` (
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`      VARCHAR(100) NOT NULL,
    `iso_code`  VARCHAR(10)  DEFAULT NULL COMMENT 'BCP-47 / ISO 639 code, e.g. en, fr',
    `created`   DATETIME     DEFAULT NULL,
    `modified`  DATETIME     DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_languages_name` (`name`)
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
