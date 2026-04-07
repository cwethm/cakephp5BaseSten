-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 07, 2026 at 11:41 AM
-- Server version: 8.0.45-0ubuntu0.24.04.1
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sten5cakephp-2`
--

-- --------------------------------------------------------

--
-- Table structure for table `assets`
--

CREATE TABLE IF NOT EXISTS `assets` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT NULL,
  `asset_type_id` int NOT NULL,
  `lft` int DEFAULT NULL,
  `rght` int DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `tag_count` int NOT NULL DEFAULT '0',
  `sortorder` int NOT NULL DEFAULT '0',
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_bin,
  `user_id` int NOT NULL,
  `privacylevel` set('0','5','6','7') CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `publicklink` tinyint NOT NULL DEFAULT '0',
  `checksum` char(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  KEY `asset_type_id` (`asset_type_id`),
  KEY `user_id` (`user_id`),
  KEY `name` (`name`),
  KEY `asset_type_id_2` (`asset_type_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

-- --------------------------------------------------------

--
-- Table structure for table `assetscake5_test1`
--

CREATE TABLE IF NOT EXISTS `assetscake5_test1` (
  `id` int NOT NULL AUTO_INCREMENT,
  `asset_type_id` int NOT NULL DEFAULT '8',
  `filename` text NOT NULL,
  `title` varchar(255) NOT NULL,
  `mime_type` text NOT NULL,
  `filesize` int NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_types`
--

CREATE TABLE IF NOT EXISTS `asset_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` varchar(227) NOT NULL,
  `name` varchar(77) NOT NULL,
  `description` mediumtext NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE IF NOT EXISTS `attachments` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `asset_id` int NOT NULL,
  `model` varchar(42) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `foreign_key` int NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `active` tinyint(1) DEFAULT '1',
  `trashed` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `burzum_file_storage_phinxlog`
--

CREATE TABLE IF NOT EXISTS `burzum_file_storage_phinxlog` (
  `version` bigint NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bu_july13-3pmlemon_attributes_old`
--

CREATE TABLE IF NOT EXISTS `bu_july13-3pmlemon_attributes_old` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uri` varchar(512) NOT NULL,
  `local_name` varchar(128) NOT NULL,
  `model_class` varchar(64) NOT NULL,
  `rdf_datatype` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `cardinality_min` int DEFAULT '0',
  `cardinality_max` int DEFAULT NULL,
  `description` text,
  `created` datetime DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `category` varchar(128) DEFAULT NULL,
  `range_class` varchar(128) DEFAULT NULL,
  `parent_class` varchar(128) DEFAULT NULL,
  `rdfs_label` varchar(255) DEFAULT NULL,
  `rdfs_comment` text,
  `rdf_type` varchar(255) DEFAULT NULL,
  `domain_class` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uri_model_class` (`uri`,`model_class`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bu_lemon_attributes_july13`
--

CREATE TABLE IF NOT EXISTS `bu_lemon_attributes_july13` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uri` varchar(512) NOT NULL,
  `local_name` varchar(128) NOT NULL,
  `model_class` varchar(64) NOT NULL,
  `rdf_datatype` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `cardinality_min` int DEFAULT '0',
  `cardinality_max` int DEFAULT NULL,
  `description` text,
  `created` datetime DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `category` varchar(128) DEFAULT NULL,
  `range_class` varchar(128) DEFAULT NULL,
  `parent_class` varchar(128) DEFAULT NULL,
  `rdfs_label` varchar(255) DEFAULT NULL,
  `rdfs_comment` text,
  `rdf_type` varchar(255) DEFAULT NULL,
  `domain_class` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uri_model_class` (`uri`,`model_class`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classification_categories`
--

CREATE TABLE IF NOT EXISTS `classification_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lft` int DEFAULT NULL,
  `rght` int DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `trashed` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classification_categories_senses`
--

CREATE TABLE IF NOT EXISTS `classification_categories_senses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sense_id` int NOT NULL,
  `classification_category_id` int NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sense_id` (`sense_id`),
  KEY `classification_category_id` (`classification_category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL,
  `rght` int DEFAULT NULL,
  `lft` int DEFAULT NULL,
  `ref` varchar(255) NOT NULL,
  `ref_id` varchar(255) NOT NULL,
  `ip` varchar(255) NOT NULL,
  `parent_id` int DEFAULT NULL,
  `user_id` char(36) NOT NULL,
  `content` mediumtext NOT NULL,
  `comment_type` varchar(43) DEFAULT '43',
  `tag_count` int NOT NULL DEFAULT '0',
  `created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `debug_kit_phinxlog`
--

CREATE TABLE IF NOT EXISTS `debug_kit_phinxlog` (
  `version` bigint NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dictionaries`
--

CREATE TABLE IF NOT EXISTS `dictionaries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` char(36) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `tag_count` int DEFAULT '0',
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `trashed` datetime DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `dictionaries_languages`
--

CREATE TABLE IF NOT EXISTS `dictionaries_languages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `dictionary_id` int NOT NULL,
  `language_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `dictionary_id` (`dictionary_id`),
  KEY `language_id` (`language_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `dictionaries_lexical_entries`
--

CREATE TABLE IF NOT EXISTS `dictionaries_lexical_entries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `dictionary_id` int NOT NULL,
  `lexical_entry_id` int NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dictionary_id_2` (`dictionary_id`,`lexical_entry_id`),
  KEY `dictionary_id` (`dictionary_id`),
  KEY `lexical_entry_id` (`lexical_entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `file_storage`
--

CREATE TABLE IF NOT EXISTS `file_storage` (
  `id` char(36) NOT NULL,
  `user_id` char(36) DEFAULT NULL,
  `foreign_key` char(36) DEFAULT NULL,
  `model` varchar(128) DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filesize` int DEFAULT NULL,
  `mime_type` varchar(128) DEFAULT NULL,
  `extension` varchar(5) DEFAULT NULL,
  `hash` varchar(64) DEFAULT NULL,
  `path` varchar(255) DEFAULT NULL,
  `adapter` varchar(32) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `variants` text,
  `metadata` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `file_storage_phinxlog`
--

CREATE TABLE IF NOT EXISTS `file_storage_phinxlog` (
  `version` bigint NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `file_uploads`
--

CREATE TABLE IF NOT EXISTS `file_uploads` (
  `id` char(36) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `filesize` int NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `foreign_key` char(36) DEFAULT NULL,
  `created` datetime DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flex_fields`
--

CREATE TABLE IF NOT EXISTS `flex_fields` (
  `id` int NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) DEFAULT NULL,
  `word_id` int NOT NULL,
  `flex_key` varchar(131) NOT NULL,
  `flex_value` varchar(255) NOT NULL,
  `second_value` varchar(123) DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `active` tinyint(1) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `word_id` (`word_id`),
  KEY `flex_key` (`flex_key`),
  KEY `flex_value` (`flex_value`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `forms`
--

CREATE TABLE IF NOT EXISTS `forms` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lexical_entry_id` int NOT NULL,
  `language_id` int NOT NULL DEFAULT '1',
  `form_type` varchar(42) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'LexicalForm',
  `written_representation` varchar(258) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '?',
  `slug` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `trashed` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lexical_entry_id` (`lexical_entry_id`),
  KEY `form_language` (`language_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE IF NOT EXISTS `languages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(16) NOT NULL,
  `parent_id` int DEFAULT NULL,
  `abbreviation` varchar(10) NOT NULL,
  `letters` varchar(255) DEFAULT NULL,
  `keyboard_characters` varchar(255) DEFAULT NULL,
  `trashed` datetime DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `languages_linguistic_descriptions`
--

CREATE TABLE IF NOT EXISTS `languages_linguistic_descriptions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `language_id` int NOT NULL,
  `linguistic_description_id` int NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dictionary_id_2` (`language_id`,`linguistic_description_id`),
  KEY `dictionary_id` (`language_id`),
  KEY `lexical_entry_id` (`linguistic_description_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `ld_properties`
--

CREATE TABLE IF NOT EXISTS `ld_properties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `linguistic_description_id` int UNSIGNED NOT NULL,
  `lemon_attribute_id` int NOT NULL,
  `value` varchar(255) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`),
  KEY `value` (`value`),
  KEY `form_id_2` (`lemon_attribute_id`),
  KEY `linguistic_description_id` (`linguistic_description_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `lemon_attributes`
--

CREATE TABLE IF NOT EXISTS `lemon_attributes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uri` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `local_name` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_class` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_datatype` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_boolean` tinyint DEFAULT '0',
  `is_multivalued` tinyint DEFAULT '0',
  `default_value` text COLLATE utf8mb4_unicode_ci,
  `required` tinyint DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uri` (`uri`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lemon_attribute_comments`
--

CREATE TABLE IF NOT EXISTS `lemon_attribute_comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lemon_attribute_id` int NOT NULL,
  `language` varchar(16) DEFAULT NULL,
  `comment` text,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lemon_attribute_domains`
--

CREATE TABLE IF NOT EXISTS `lemon_attribute_domains` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lemon_attribute_id` int NOT NULL,
  `class_uri` varchar(512) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lemon_attribute_enumerations`
--

CREATE TABLE IF NOT EXISTS `lemon_attribute_enumerations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lemon_attribute_id` int NOT NULL,
  `value_uri` varchar(512) DEFAULT NULL,
  `label` varchar(256) DEFAULT NULL,
  `language` varchar(16) DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lemon_attribute_labels`
--

CREATE TABLE IF NOT EXISTS `lemon_attribute_labels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lemon_attribute_id` int NOT NULL,
  `language` varchar(8) COLLATE utf8mb4_unicode_ci DEFAULT 'en',
  `label` varchar(256) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lemon_attribute_ranges`
--

CREATE TABLE IF NOT EXISTS `lemon_attribute_ranges` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lemon_attribute_id` int NOT NULL,
  `range_class_uri` varchar(512) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lemon_attribute_relations`
--

CREATE TABLE IF NOT EXISTS `lemon_attribute_relations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lemon_attribute_id` int NOT NULL,
  `relation_type` varchar(64) DEFAULT NULL,
  `related_uri` varchar(512) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lemon_value_sets`
--

CREATE TABLE IF NOT EXISTS `lemon_value_sets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lemon_attribute_id` int NOT NULL,
  `set_name` varchar(42) DEFAULT NULL,
  `name` varchar(123) NOT NULL,
  `label` varchar(131) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `lexical_entries`
--

CREATE TABLE IF NOT EXISTS `lexical_entries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `slug` varchar(143) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `entry_type` varchar(37) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `translated` varchar(258) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `part_of_speech` varchar(42) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `language_id` int DEFAULT NULL,
  `coverimg` int DEFAULT NULL,
  `coversound` int DEFAULT NULL,
  `tag_count` int DEFAULT NULL,
  `trashed` datetime DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `modified_by` int DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `language_id` (`language_id`),
  KEY `entry_type` (`entry_type`),
  KEY `created_by` (`created_by`),
  KEY `modified_by` (`modified_by`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lexical_entries_word_lists`
--

CREATE TABLE IF NOT EXISTS `lexical_entries_word_lists` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lexical_entry_id` int NOT NULL,
  `word_list_id` int NOT NULL,
  `state` varchar(23) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `modified_by` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `trashed` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lexical_entry_id` (`lexical_entry_id`),
  KEY `word_list_id` (`word_list_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `lexinfo_values`
--

CREATE TABLE IF NOT EXISTS `lexinfo_values` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` varchar(128) DEFAULT NULL,
  `uri` varchar(512) NOT NULL,
  `label` varchar(128) DEFAULT NULL,
  `code` varchar(64) DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `linguistic_descriptions`
--

CREATE TABLE IF NOT EXISTS `linguistic_descriptions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lexical_entry_id` int DEFAULT NULL,
  `sense_id` int DEFAULT NULL,
  `form_id` int DEFAULT NULL,
  `lemon_attribute_id` int NOT NULL,
  `value` varchar(255) DEFAULT NULL,
  `trashed` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`),
  KEY `value` (`value`),
  KEY `form_id` (`form_id`),
  KEY `form_id_2` (`form_id`,`lemon_attribute_id`),
  KEY `lexical_entry_id` (`lexical_entry_id`),
  KEY `sense_id` (`sense_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `linguistic_links`
--

CREATE TABLE IF NOT EXISTS `linguistic_links` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lexical_entry_id` int NOT NULL,
  `fk_id` int NOT NULL,
  `LinkedModel` varchar(37) DEFAULT NULL,
  `lemon_attribute_id` int NOT NULL DEFAULT '8',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lemon_attribute_id` (`lemon_attribute_id`),
  KEY `form_id` (`fk_id`),
  KEY `form_id_2` (`fk_id`,`lemon_attribute_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `login_tokens`
--

CREATE TABLE IF NOT EXISTS `login_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `token` varchar(50) NOT NULL,
  `duration` varchar(20) NOT NULL,
  `used` tinyint NOT NULL DEFAULT '0',
  `expires` datetime NOT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meta_infos`
--

CREATE TABLE IF NOT EXISTS `meta_infos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `asset_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `section` varchar(137) DEFAULT NULL,
  `value` mediumtext NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `old-assets`
--

CREATE TABLE IF NOT EXISTS `old-assets` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT NULL,
  `asset_type_id` int NOT NULL,
  `lft` int DEFAULT NULL,
  `rght` int DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tag_count` int NOT NULL DEFAULT '0',
  `sortorder` int NOT NULL DEFAULT '0',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `user_id` int NOT NULL,
  `privacylevel` set('0','5','6','7') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `publicklink` tinyint NOT NULL DEFAULT '0',
  `checksum` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `old_lemon_attributes`
--

CREATE TABLE IF NOT EXISTS `old_lemon_attributes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lemon_class` varchar(55) NOT NULL,
  `module` varchar(55) NOT NULL,
  `model_class` varchar(163) NOT NULL,
  `name` varchar(221) NOT NULL,
  `type` varchar(31) NOT NULL,
  `entry_type` varchar(82) DEFAULT NULL,
  `notes` varchar(255) NOT NULL,
  `cardinality_min` varchar(11) DEFAULT '*',
  `cardinality_max` varchar(11) DEFAULT '*',
  `trashed` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `model_class` (`model_class`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `phinxlog`
--

CREATE TABLE IF NOT EXISTS `phinxlog` (
  `version` bigint NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `scheduled_emails`
--

CREATE TABLE IF NOT EXISTS `scheduled_emails` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_email_id` int DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `user_group_id` varchar(255) DEFAULT NULL,
  `cc_to` text,
  `from_name` varchar(255) DEFAULT NULL,
  `from_email` varchar(255) DEFAULT NULL,
  `subject` varchar(1024) DEFAULT NULL,
  `message` mediumtext,
  `schedule_date` datetime DEFAULT NULL,
  `is_sent` tinyint NOT NULL DEFAULT '0',
  `scheduled_by` int DEFAULT NULL COMMENT 'user_id',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `scheduled_email_recipients`
--

CREATE TABLE IF NOT EXISTS `scheduled_email_recipients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `scheduled_email_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `is_email_sent` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `senses`
--

CREATE TABLE IF NOT EXISTS `senses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lexical_entry_id` int NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `entry_name` varchar(42) DEFAULT NULL,
  `definition` text,
  `coverimg` int DEFAULT NULL,
  `coversnd` int DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `trashed` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lexical_entry_id` (`lexical_entry_id`),
  KEY `coverimg` (`coverimg`),
  KEY `coversnd` (`coversnd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `setting_options`
--

CREATE TABLE IF NOT EXISTS `setting_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `static_pages`
--

CREATE TABLE IF NOT EXISTS `static_pages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `page_name` text,
  `url_name` text,
  `page_content` mediumtext,
  `page_title` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `synonyms`
--

CREATE TABLE IF NOT EXISTS `synonyms` (
  `id` int NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `dictionary_id` int DEFAULT NULL,
  `language_id` int DEFAULT '2',
  `approved` tinyint(1) DEFAULT NULL,
  `initial_primary` tinyint(1) DEFAULT NULL,
  `word_id` int NOT NULL,
  `synonym` varchar(300) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `created_by` int DEFAULT NULL,
  `modified_by` int DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `synonym_2` (`synonym`),
  KEY `dictionary_id` (`dictionary_id`),
  KEY `language_id` (`language_id`),
  KEY `word_id` (`word_id`),
  KEY `word_id_2` (`word_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tested-asset_metadata`
--

CREATE TABLE IF NOT EXISTS `tested-asset_metadata` (
  `id` int NOT NULL AUTO_INCREMENT,
  `asset_id` int NOT NULL,
  `predicate` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tested-classification_categories`
--

CREATE TABLE IF NOT EXISTS `tested-classification_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lft` int DEFAULT NULL,
  `rght` int DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `testedassets`
--

CREATE TABLE IF NOT EXISTS `testedassets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `model` varchar(180) DEFAULT NULL,
  `adapter` varchar(180) DEFAULT NULL,
  `path` varchar(255) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `extension` varchar(50) DEFAULT NULL,
  `mimetype` varchar(255) DEFAULT NULL,
  `filesize` int DEFAULT NULL,
  `width` int DEFAULT NULL,
  `height` int DEFAULT NULL,
  `hash` varchar(255) DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trested-asset_types`
--

CREATE TABLE IF NOT EXISTS `trested-asset_types` (
  `id` int NOT NULL,
  `category` varchar(227) NOT NULL,
  `name` varchar(77) NOT NULL,
  `description` mediumtext NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trested-attachments`
--

CREATE TABLE IF NOT EXISTS `trested-attachments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `asset_id` int NOT NULL,
  `model` varchar(180) NOT NULL,
  `foreign_key` int NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_id` (`asset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trested-meta_infos`
--

CREATE TABLE IF NOT EXISTS `trested-meta_infos` (
  `id` int NOT NULL,
  `asset_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `section` varchar(137) DEFAULT NULL,
  `value` mediumtext NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usage_examples`
--

CREATE TABLE IF NOT EXISTS `usage_examples` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sense_id` int NOT NULL,
  `example_text` text NOT NULL,
  `language_id` int DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_group_id` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `photo` varchar(50) DEFAULT NULL,
  `bday` date DEFAULT NULL,
  `is_active` tinyint DEFAULT '0',
  `is_email_verified` tinyint DEFAULT '0',
  `last_login` datetime DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL COMMENT 'user_id',
  `modified_by` int DEFAULT NULL COMMENT 'user_id',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_activities`
--

CREATE TABLE IF NOT EXISTS `user_activities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `useragent` varchar(255) NOT NULL,
  `user_id` int DEFAULT NULL,
  `last_action` int NOT NULL,
  `last_url` text,
  `user_browser` text,
  `ip_address` varchar(50) DEFAULT NULL,
  `is_logout` tinyint NOT NULL DEFAULT '0',
  `is_deleted` tinyint NOT NULL DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_contacts`
--

CREATE TABLE IF NOT EXISTS `user_contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `requirement` text,
  `reply_message` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE IF NOT EXISTS `user_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `cellphone` varchar(20) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_emails`
--

CREATE TABLE IF NOT EXISTS `user_emails` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` varchar(100) DEFAULT NULL,
  `user_group_id` varchar(255) DEFAULT NULL,
  `cc_to` varchar(1024) DEFAULT NULL,
  `from_name` varchar(255) DEFAULT NULL,
  `from_email` varchar(255) DEFAULT NULL,
  `subject` varchar(1024) DEFAULT NULL,
  `message` mediumtext,
  `sent_by` int DEFAULT NULL COMMENT 'user_id',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_email_recipients`
--

CREATE TABLE IF NOT EXISTS `user_email_recipients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_email_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `email_address` varchar(255) NOT NULL,
  `is_email_sent` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_email_signatures`
--

CREATE TABLE IF NOT EXISTS `user_email_signatures` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `signature_name` varchar(255) NOT NULL,
  `signature` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_email_templates`
--

CREATE TABLE IF NOT EXISTS `user_email_templates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `template_name` varchar(255) NOT NULL,
  `template_header` text,
  `template_footer` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_groups`
--

CREATE TABLE IF NOT EXISTS `user_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int NOT NULL DEFAULT '0',
  `name` varchar(255) DEFAULT NULL,
  `description` text,
  `is_registration_allowed` tinyint NOT NULL DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_group_permissions`
--

CREATE TABLE IF NOT EXISTS `user_group_permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_group_id` int NOT NULL,
  `prefix` varchar(255) DEFAULT NULL,
  `plugin` varchar(255) DEFAULT NULL,
  `controller` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `is_allowed` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_settings`
--

CREATE TABLE IF NOT EXISTS `user_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(255) DEFAULT NULL,
  `setting_description` text,
  `setting_value` text,
  `setting_type` varchar(255) DEFAULT NULL,
  `setting_category` varchar(255) DEFAULT 'OTHER',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_setting_options`
--

CREATE TABLE IF NOT EXISTS `user_setting_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_setting_id` int NOT NULL,
  `setting_option_id` int NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_socials`
--

CREATE TABLE IF NOT EXISTS `user_socials` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `socialid` varchar(255) DEFAULT NULL,
  `access_token` text,
  `access_secret` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `word_lists`
--

CREATE TABLE IF NOT EXISTS `word_lists` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `list_type` varchar(79) NOT NULL DEFAULT 'team_projects',
  `name` varchar(144) NOT NULL,
  `description` text,
  `tag_count` int DEFAULT NULL,
  `trashed` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `modified_by` int DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lexical_entries`
--
ALTER TABLE `lexical_entries` ADD FULLTEXT KEY `canonical_form_2` (`name`);
ALTER TABLE `lexical_entries` ADD FULLTEXT KEY `translateable_as_2` (`translated`);
ALTER TABLE `lexical_entries` ADD FULLTEXT KEY `canonical_form_3` (`name`);

--
-- Indexes for table `synonyms`
--
ALTER TABLE `synonyms` ADD FULLTEXT KEY `synonym` (`synonym`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lemon_attribute_comments`
--
ALTER TABLE `lemon_attribute_comments`
  ADD CONSTRAINT `lemon_attribute_comments_ibfk_1` FOREIGN KEY (`lemon_attribute_id`) REFERENCES `lemon_attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lemon_attribute_domains`
--
ALTER TABLE `lemon_attribute_domains`
  ADD CONSTRAINT `lemon_attribute_domains_ibfk_1` FOREIGN KEY (`lemon_attribute_id`) REFERENCES `lemon_attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lemon_attribute_enumerations`
--
ALTER TABLE `lemon_attribute_enumerations`
  ADD CONSTRAINT `lemon_attribute_enumerations_ibfk_1` FOREIGN KEY (`lemon_attribute_id`) REFERENCES `lemon_attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lemon_attribute_labels`
--
ALTER TABLE `lemon_attribute_labels`
  ADD CONSTRAINT `lemon_attribute_labels_ibfk_1` FOREIGN KEY (`lemon_attribute_id`) REFERENCES `lemon_attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lemon_attribute_ranges`
--
ALTER TABLE `lemon_attribute_ranges`
  ADD CONSTRAINT `lemon_attribute_ranges_ibfk_1` FOREIGN KEY (`lemon_attribute_id`) REFERENCES `lemon_attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lemon_attribute_relations`
--
ALTER TABLE `lemon_attribute_relations`
  ADD CONSTRAINT `lemon_attribute_relations_ibfk_1` FOREIGN KEY (`lemon_attribute_id`) REFERENCES `lemon_attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trested-attachments`
--
ALTER TABLE `trested-attachments`
  ADD CONSTRAINT `trested-attachments_ibfk_1` FOREIGN KEY (`asset_id`) REFERENCES `testedassets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
