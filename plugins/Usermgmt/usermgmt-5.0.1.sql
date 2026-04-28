CREATE TABLE IF NOT EXISTS `login_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `token` varchar(50) NOT NULL,
  `duration` varchar(20) NOT NULL,
  `used` tinyint NOT NULL DEFAULT '0',
  `expires` datetime NOT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


CREATE TABLE IF NOT EXISTS `scheduled_emails` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_email_id` int DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `user_group_id` varchar(255) DEFAULT NULL,
  `cc_to` text DEFAULT NULL,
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
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


CREATE TABLE IF NOT EXISTS `scheduled_email_recipients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `scheduled_email_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `is_email_sent` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


CREATE TABLE IF NOT EXISTS `setting_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


INSERT INTO `setting_options` (`id`, `title`, `created`, `modified`) VALUES
(1, 'Tinymce', now(), now()),
(2, 'Ckeditor', now(), now());


CREATE TABLE IF NOT EXISTS `static_pages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `page_name` text,
  `url_name` text,
  `page_content` mediumtext,
  `page_title` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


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
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


INSERT INTO `users` (`id`, `user_group_id`, `username`, `password`, `email`, `first_name`, `last_name`, `gender`, `photo`, `bday`, `is_active`, `is_email_verified`, `last_login`, `ip_address`, `created`, `modified`, `created_by`, `modified_by`) VALUES
(1, '1', 'admin', '$2y$10$sItZseDhoxSp/ThrJ/lwuuzGYlyrwpToSDfZNKpAGpqAEezhGIPU6', 'admin@admin.com', 'Super', 'Admin', 'male', NULL, NULL, 1, 1,  now(), '', now(), now(), NULL, NULL);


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
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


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
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


CREATE TABLE IF NOT EXISTS `user_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `cellphone` varchar(20) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`id`, `user_id`, `location`, `cellphone`, `created`, `modified`) VALUES
(1, 1, NULL, NULL, now(), now());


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
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


CREATE TABLE IF NOT EXISTS `user_email_recipients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_email_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `email_address` varchar(255) NOT NULL,
  `is_email_sent` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


CREATE TABLE IF NOT EXISTS `user_email_signatures` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `signature_name` varchar(255) NOT NULL,
  `signature` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


CREATE TABLE IF NOT EXISTS `user_email_templates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `template_name` varchar(255) NOT NULL,
  `template_header` text,
  `template_footer` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


CREATE TABLE IF NOT EXISTS `user_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int NOT NULL DEFAULT '0',
  `name` varchar(255) DEFAULT NULL,
  `description` text,
  `is_registration_allowed` tinyint NOT NULL DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


INSERT INTO `user_groups` (`id`, `parent_id`, `name`, `description`, `is_registration_allowed`, `created`, `modified`) VALUES
(1, 0, 'Admin', '', 0, now(), now()),
(2, 0, 'User', '', 1, now(), now()),
(3, 0, 'Guest', '', 0, now(), now());


CREATE TABLE IF NOT EXISTS `user_group_permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_group_id` int NOT NULL,
  `prefix` varchar(255) DEFAULT NULL,
  `plugin` varchar(255) DEFAULT NULL,
  `controller` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `is_allowed` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


INSERT INTO `user_group_permissions` (`id`, `user_group_id`, `prefix`, `plugin`, `controller`, `action`, `is_allowed`) VALUES
(1, 1, NULL, 'Usermgmt', 'Autocomplete', 'fetch', 1),
(2, 1, NULL, 'Usermgmt', 'Autocomplete', 'userIndexSearch', 1),
(3, 1, NULL, 'Usermgmt', 'Autocomplete', 'searchEmails', 1),
(4, 1, NULL, 'Usermgmt', 'CronJobs', 'sendScheduledEmails', 1),
(5, 1, NULL, 'Usermgmt', 'ScheduledEmails', 'index', 1),
(6, 1, NULL, 'Usermgmt', 'ScheduledEmails', 'edit', 1),
(7, 1, NULL, 'Usermgmt', 'ScheduledEmails', 'view', 1),
(8, 1, NULL, 'Usermgmt', 'ScheduledEmails', 'delete', 1),
(9, 1, NULL, 'Usermgmt', 'ScheduledEmails', 'deleteRecipient', 1),
(10, 1, NULL, 'Usermgmt', 'SettingOptions', 'index', 1),
(11, 1, NULL, 'Usermgmt', 'SettingOptions', 'add', 1),
(12, 1, NULL, 'Usermgmt', 'SettingOptions', 'edit', 1),
(13, 1, NULL, 'Usermgmt', 'SettingOptions', 'delete', 1),
(14, 1, NULL, 'Usermgmt', 'StaticPages', 'index', 1),
(15, 1, NULL, 'Usermgmt', 'StaticPages', 'add', 1),
(16, 1, NULL, 'Usermgmt', 'StaticPages', 'edit', 1),
(17, 1, NULL, 'Usermgmt', 'StaticPages', 'view', 1),
(18, 1, NULL, 'Usermgmt', 'StaticPages', 'delete', 1),
(19, 1, NULL, 'Usermgmt', 'StaticPages', 'preview', 1),
(20, 2, NULL, 'Usermgmt', 'StaticPages', 'preview', 1),
(21, 3, NULL, 'Usermgmt', 'StaticPages', 'preview', 1),
(22, 1, NULL, 'Usermgmt', 'UserContacts', 'index', 1),
(23, 1, NULL, 'Usermgmt', 'UserContacts', 'contactUs', 1),
(24, 2, NULL, 'Usermgmt', 'UserContacts', 'contactUs', 1),
(25, 3, NULL, 'Usermgmt', 'UserContacts', 'contactUs', 1),
(26, 1, NULL, 'Usermgmt', 'UserContacts', 'sendReply', 1),
(27, 1, NULL, 'Usermgmt', 'UserEmails', 'index', 1),
(28, 1, NULL, 'Usermgmt', 'UserEmails', 'send', 1),
(29, 1, NULL, 'Usermgmt', 'UserEmails', 'sendToUser', 1),
(30, 1, NULL, 'Usermgmt', 'UserEmails', 'view', 1),
(31, 1, NULL, 'Usermgmt', 'UserEmailSignatures', 'index', 1),
(32, 1, NULL, 'Usermgmt', 'UserEmailSignatures', 'add', 1),
(33, 1, NULL, 'Usermgmt', 'UserEmailSignatures', 'edit', 1),
(34, 1, NULL, 'Usermgmt', 'UserEmailSignatures', 'delete', 1),
(35, 1, NULL, 'Usermgmt', 'UserEmailTemplates', 'index', 1),
(36, 1, NULL, 'Usermgmt', 'UserEmailTemplates', 'add', 1),
(37, 1, NULL, 'Usermgmt', 'UserEmailTemplates', 'edit', 1),
(38, 1, NULL, 'Usermgmt', 'UserEmailTemplates', 'delete', 1),
(39, 1, NULL, 'Usermgmt', 'UserGroupPermissions', 'groups', 1),
(40, 1, NULL, 'Usermgmt', 'UserGroupPermissions', 'subgroups', 1),
(41, 1, NULL, 'Usermgmt', 'UserGroupPermissions', 'user', 1),
(42, 1, NULL, 'Usermgmt', 'UserGroupPermissions', 'changeGroupPermission', 1),
(43, 1, NULL, 'Usermgmt', 'UserGroupPermissions', 'printPermissionChanges', 1),
(44, 1, NULL, 'Usermgmt', 'UserGroups', 'index', 1),
(45, 1, NULL, 'Usermgmt', 'UserGroups', 'add', 1),
(46, 1, NULL, 'Usermgmt', 'UserGroups', 'edit', 1),
(47, 1, NULL, 'Usermgmt', 'UserGroups', 'delete', 1),
(48, 1, NULL, 'Usermgmt', 'Users', 'dashboard', 1),
(49, 2, NULL, 'Usermgmt', 'Users', 'dashboard', 1),
(50, 1, NULL, 'Usermgmt', 'Users', 'index', 1),
(51, 1, NULL, 'Usermgmt', 'Users', 'online', 1),
(52, 1, NULL, 'Usermgmt', 'Users', 'addUser', 1),
(53, 1, NULL, 'Usermgmt', 'Users', 'editUser', 1),
(54, 1, NULL, 'Usermgmt', 'Users', 'viewUser', 1),
(55, 1, NULL, 'Usermgmt', 'Users', 'deleteUser', 1),
(56, 1, NULL, 'Usermgmt', 'Users', 'setActive', 1),
(57, 1, NULL, 'Usermgmt', 'Users', 'setInactive', 1),
(58, 1, NULL, 'Usermgmt', 'Users', 'verifyEmail', 1),
(59, 1, NULL, 'Usermgmt', 'Users', 'changeUserPassword', 1),
(60, 1, NULL, 'Usermgmt', 'Users', 'logoutUser', 1),
(61, 1, NULL, 'Usermgmt', 'Users', 'uploadCsv', 1),
(62, 1, NULL, 'Usermgmt', 'Users', 'addMultipleUsers', 1),
(63, 1, NULL, 'Usermgmt', 'Users', 'myprofile', 1),
(64, 2, NULL, 'Usermgmt', 'Users', 'myprofile', 1),
(65, 1, NULL, 'Usermgmt', 'Users', 'editProfile', 1),
(66, 2, NULL, 'Usermgmt', 'Users', 'editProfile', 1),
(67, 1, NULL, 'Usermgmt', 'Users', 'changePassword', 1),
(68, 2, NULL, 'Usermgmt', 'Users', 'changePassword', 1),
(69, 1, NULL, 'Usermgmt', 'Users', 'deleteAccount', 1),
(70, 2, NULL, 'Usermgmt', 'Users', 'deleteAccount', 1),
(71, 1, NULL, 'Usermgmt', 'Users', 'deleteCache', 1),
(72, 1, NULL, 'Usermgmt', 'UserSettings', 'index', 1),
(73, 1, NULL, 'Usermgmt', 'UserSettings', 'addSetting', 1),
(74, 1, NULL, 'Usermgmt', 'UserSettings', 'editSetting', 1),
(75, 1, NULL, 'Usermgmt', 'UserSettings', 'cakelog', 1),
(76, 1, NULL, 'Usermgmt', 'UserSettings', 'cakelogbackup', 1),
(77, 1, NULL, 'Usermgmt', 'UserSettings', 'cakelogdelete', 1),
(78, 1, NULL, 'Usermgmt', 'UserSettings', 'cakelogempty', 1);


CREATE TABLE IF NOT EXISTS `user_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(255) DEFAULT NULL,
  `setting_description` text DEFAULT NULL,
  `setting_value` text,
  `setting_type` varchar(255) DEFAULT NULL,
  `setting_category` varchar(255) DEFAULT 'OTHER',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


INSERT INTO `user_settings` (`id`, `setting_key`, `setting_description`, `setting_value`, `setting_type`, `setting_category`) VALUES
(1, 'default_time_zone', 'Enter default time zone identifier for e.g. America/New_York\r\nYou can get your timezone from this <a href=\"https://www.w3schools.com/php/php_ref_timezones.asp\" target=\"_blank\">link</a>', 'Asia/Kolkata', 'input', 'SITE'),
(2, 'site_name_full', 'Enter your full site name', 'Your Site', 'input', 'SITE'),
(3, 'site_name_short', 'Enter your short site name', 'UMP', 'input', 'SITE'),
(4, 'login_redirect_url', 'Enter URL where user will be redirected after login', '/dashboard', 'input', 'SITE'),
(5, 'logout_redirect_url', 'Enter URL where user will be redirected after logout', '/login', 'input', 'SITE'),
(6, 'login_cookie_name', 'Enter login cookie name for your site which is used to auto login user with remember me option', 'UMPremiumCookie', 'input', 'SITE'),
(7, 'use_https', 'Do you want to use HTTPS for all pages?', '0', 'checkbox', 'SITE'),
(8, 'https_urls', 'You can enter selected urls for HTTPS,\r\nIf URL belongs to any plugin then prepend plugin name in URL,\r\nif you want to allow all actions of controller on HTTPS then use controllername/*\r\ne.g. usermgmt/users/login, usermgmt/users/register, products/cart, payments/*', '', 'input', 'SITE'),
(9, 'default_group_id', 'Enter default user group id for user registration', '2', 'input', 'GROUP'),
(10, 'admin_group_id', 'Enter admin group id', '1', 'input', 'GROUP'),
(11, 'guest_group_id', 'Enter guest group id', '3', 'input', 'GROUP'),
(12, 'site_registration', 'Do you want to allow new registrations?', '1', 'checkbox', 'USER'),
(13, 'email_verification', 'Do you want users to verify their email address during registration?\r\nIf yes, verification email will be sent\r\nIf no, email address will be marked as verified', '1', 'checkbox', 'EMAIL'),
(14, 'allow_delete_account', 'Do you want to allow users to delete their account?', '0', 'checkbox', 'USER'),
(15, 'allow_change_username', 'Do you want to allow users to change their username?', '0', 'checkbox', 'USER'),
(16, 'banned_usernames', 'Enter banned usernames comma separated\r\n(no space, no quotes)', 'Administrator, SuperAdmin', 'input', 'USER'),
(17, 'check_user_permissions', 'Do you want to check page permissions for users?', '1', 'checkbox', 'PERMISSION'),
(18, 'check_admin_permissions', 'Do you want to check page permissions for admin?', '0', 'checkbox', 'PERMISSION'),
(19, 'allow_user_multiple_login', 'Do you want to allow multiple logins with same user account for users (not admin)?', '0', 'checkbox', 'USER'),
(20, 'allow_admin_multiple_login', 'Do you want to allow multiple logins with same user account for admin (not users)?', '1', 'checkbox', 'USER'),
(21, 'login_idle_time', 'Set max idle time in minutes for user.\r\nThis idle time will be used when multiple logins are not allowed for same user account.\r\nIf max idle time reached since user last activity on the site then anyone can login with same account in other browser and idle user will be auto logged out.', '10', 'input', 'USER'),
(22, 'view_online_user_time', 'You can view online users and guest from last given minutes, set time in minutes ', '30', 'input', 'USER'),
(23, 'img_dir', 'Enter image directory name where users profile photos will be uploaded.\r\nThis directory should be under webroot/library directory', 'umphotos', 'input', 'USER'),
(24, 'qrdn', 'Increase this number by 1 every time if you made any changes in CSS or JS file,\r\nIf you delete cache from admin then it increases automatically', '123456789', 'input', 'SITE'),
(25, 'use_remember_me', 'Do you want to show remember me feature on login page?', '1', 'checkbox', 'USER'),
(26, 'email_from_address', 'Enter From Email Address to send emails', 'test@test.com', 'input', 'EMAIL'),
(27, 'email_from_name', 'Enter From Email Name to send emails', 'Your Site', 'input', 'EMAIL'),
(28, 'admin_email_address', 'Enter admin email address to receive emails for e.g. contact enquiries', 'admin@admin.com', 'input', 'EMAIL'),
(29, 'send_registration_mail', 'Do you want to send welcome registration email to user after registration?', '1', 'checkbox', 'EMAIL'),
(30, 'send_password_change_mail', 'Do you want to send password change email if users change their password?', '1', 'checkbox', 'EMAIL'),
(31, 'private_key_from_recaptcha', 'Enter private key for Recaptcha from google (also known as secret key)', '', 'input', 'RECAPTCHA'),
(32, 'public_key_from_recaptcha', 'Enter public key for Recaptcha from google (also known as site key)', '', 'input', 'RECAPTCHA'),
(33, 'use_recaptcha_on_login', 'Do you want to add captcha support on login page?', '0', 'checkbox', 'RECAPTCHA'),
(34, 'use_recaptcha_on_bad_login', 'Do you want to add captcha support on bad login?\r\nif user tried bad login credentials then after specified bad login count Recaptcha will be added on login page', '0', 'checkbox', 'RECAPTCHA'),
(35, 'bad_login_allow_count', 'Enter bad login count to add captcha on login. for e.g. 5 or 10', '5', 'input', 'RECAPTCHA'),
(36, 'use_recaptcha_on_registration', 'Do you want to add captcha support on user registration page? ', '0', 'checkbox', 'RECAPTCHA'),
(37, 'use_recaptcha_on_forgot_password', 'Do you want to add captcha support on forgot password page? ', '0', 'checkbox', 'RECAPTCHA'),
(38, 'use_recaptcha_on_email_verification', 'Do you want to add captcha support on email verification page? ', '0', 'checkbox', 'RECAPTCHA'),
(39, 'use_fb_login', 'Do you want to use Facebook Login on your site?', '0', 'checkbox', 'FACEBOOK'),
(40, 'fb_app_id', 'Enter facebook application Id', '', 'input', 'FACEBOOK'),
(41, 'fb_secret', 'Enter facebook application secret code', '', 'input', 'FACEBOOK'),
(42, 'fb_scope', 'Enter facebook permissions', 'email', 'input', 'FACEBOOK'),
(43, 'use_twt_login', 'Do you want to use Twitter Login on your site?', '0', 'checkbox', 'TWITTER'),
(44, 'twt_app_id', 'Enter twitter consumer key', '', 'input', 'TWITTER'),
(45, 'twt_secret', 'Enter twitter consumer secret', '', 'input', 'TWITTER'),
(46, 'use_gmail_login', 'Do you want to use Google Login on your site?', '0', 'checkbox', 'GOOGLE'),
(47, 'gmail_api_key', 'Enter google api key', '', 'input', 'GOOGLE'),
(48, 'gmail_client_id', 'Enter google client id', '', 'input', 'GOOGLE'),
(49, 'gmail_client_secret', 'Enter google client secret', '', 'input', 'GOOGLE'),
(50, 'use_ldn_login', 'Do you want to use Linkedin Login on your site?', '0', 'checkbox', 'LINKEDIN'),
(51, 'ldn_api_key', 'Enter linkedin api key', '', 'input', 'LINKEDIN'),
(52, 'ldn_secret_key', 'Enter linkedin secret key', '', 'input', 'LINKEDIN'),
(53, 'change_password_on_social_registration', 'Do you want to show change password page after user registration from social account?', '0', 'checkbox', 'USER'),
(54, 'default_html_editor', 'Which is the default html editor for your application,\r\npossible values are Tinymce, Ckeditor', '2', 'radio', 'SITE');


CREATE TABLE IF NOT EXISTS `user_setting_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_setting_id` int NOT NULL,
  `setting_option_id` int NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;


INSERT INTO `user_setting_options` (`id`, `user_setting_id`, `setting_option_id`, `created`, `modified`) VALUES
(1, 54, 1, now(), now()),
(2, 54, 2, now(), now());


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
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=UTF8MB4;