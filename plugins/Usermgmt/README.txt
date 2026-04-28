Last Modification of this file is 25-Sep-2024

Usermgmt is a User Management Plugin for cakephp 5.x
Plugin Premium version 5.0.1 (stable)
with Twitter Bootstrap 5.x

Website- https://codinghotspot.com
Plugin Demo and It's features- https://cakephp5-user-management.ektanjali.com/

For Documentations go to https://developers.ektanjali.com/docs/umpremium/version5.0/index.html

For Social Application check out our blog https://blog.codinghotspot.com/

INSTALLATION
------------
Install cakephp 5.x if you have not installed yet. For cakephp 5.x installation please go to https://book.cakephp.org/5/en/installation.html


------------------------------------------- Step 1 ------------------------------------------------

Download the latest version of plugin from https://cakephp5-user-management.ektanjali.com/
extract	the zip file
copy Usermgmt directory and paste in yourapp/plugins

Directory structure should look like
yourapp/plugins/Usermgmt/config
----------------------- /src
----------------------- /templates etc


------------------------------------------- Step 2 ------------------------------------------------

MySQL Database import (use your favorite mysql tool to import the database sql)

you can find sql file in Stuff/usermgmt-5.0.1.sql


------------------------------------------- Step 3 ------------------------------------------------

Configure your AppController class

you can find the app controller in Stuff/AppController.php


------------------------------------------- Step 4 ------------------------------------------------

add plugin in yourapp/config/plugins.php
bootstrap function should include this line

// load user management plugin
'Usermgmt' => ['routes' => true],

//also you need to add plugin in yourapp/composer.json file then use composer dumpautoload command
https://book.cakephp.org/5/en/plugins.html#manually-autoloading-plugin-classes

for e.g.
"autoload": {
	"psr-4": {
		"App\\": "src/",
		"Usermgmt\\": "plugins/Usermgmt/src/"
	}
},

Then execute the following command to refresh:

If you have installed the composer globally, then the command might look like this:

composer dumpautoload

if not then download composer.phar and run following command

php composer.phar dumpautoload


------------------------------------------- Step 5 ------------------------------------------------

Find the external plugins in Stuff/plugins
copy plugins directory and paste in yourapp/webroot

Directory structure should look like
yourapp/webroot/plugins/bootstrap
-----------------------/bootstrap-ajax-typeahead
-----------------------/ckeditor etc

------------------------------------------- Step 6 ------------------------------------------------

Add all plugins, bootstrap and other css and js files in your layout file, for example yourapp/templates/layout/default.php
	
you can find the default layout in Stuff/default.php
	

------------------------------------------- Step 7 ------------------------------------------------

Initialize the plugin helper in AppView.php

you can find the AppView.php in Stuff/AppView.php


------------------------------------------- Step 8 ------------------------------------------------

This plugin work with or without CakePHP Athentication plugin

If you want to use CakePHP Athentication plugin then install CakePHP Authentication plugin and uncomment load Authentication syntax in AppController.php

and configure src/Application.php

see Stuff/Application.php Check differences in this file comparing original Application.php before replacing

changes are
1. added folloing use statements
	use Authentication\AuthenticationService;
	use Authentication\AuthenticationServiceInterface;
	use Authentication\AuthenticationServiceProviderInterface;
	use Authentication\Identifier\AbstractIdentifier;
	use Authentication\Identifier\IdentifierInterface;
	use Authentication\Middleware\AuthenticationMiddleware;
	use Cake\Routing\Router;
	use Psr\Http\Message\ServerRequestInterface;

2. Application class implements AuthenticationServiceProviderInterface

3. in bootstrap function added following line
	$this->addPlugin('Authentication');

4. in middleware function added following line
	->add(new AuthenticationMiddleware($this))

5. added new function getAuthenticationService()


---------------------------------------------------------------------------------------------------

All set??

Go to yourdomain/login
Default	user name password
username- admin
password- 123456

ALL DONE !