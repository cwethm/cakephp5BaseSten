<?php
use Cake\Utility\Inflector;

$actionUrl = Inflector::camelize($this->request->getParam('controller')).'/'.$this->request->getParam('action');

$activeClass = 'active';
$inactiveClass = '';
?>

<div class="dashboard-menu">
	<nav class="navbar navbar-expand-lg navbar-dark">
		<div class="container-fluid">
			<?php echo $this->Html->link(__('Dashboard'), ['controller'=>'Users', 'action'=>'dashboard', 'plugin'=>'Usermgmt'], ['class'=>'navbar-brand']);?>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="navbar-collapse collapse" id="navbarNavDropdown">
				<ul class="navbar-nav um-navbar ">
					<?php
					if($this->UserAuth->isLogged()) {
						if($this->UserAuth->HP('LexicalEntries', 'index', 'LanguageDictionary')) 
						{
							echo "<li class='nav-item dropdown'>";
								echo $this->Html->link(__('Dictionary'), '#', ['escape'=>false, 'class'=>'nav-link dropdown-toggle', 'data-bs-toggle'=>'dropdown']);
								
								echo "<div class='dropdown-menu'>";
									if($this->UserAuth->HP('LexicalEntries', 'index', 'LanguageDictionary')) {
									$activecls = ($actionUrl == 'LexicalEntries/index') ? $activeClass : $inactiveClass; 
									echo $this->Html->link(__('LexicalEntries'), [
										'controller'=>'LexicalEntries', 
										'action'=>'index', 
										'plugin'=>'LanguageDictionary',
										'prefix' => false,
									], ['class'=>'dropdown-item '.$activecls]);
									}
									if($this->UserAuth->HP('LexicalEntries', 'add', 'LanguageDictionary')) {
									$activecls = ($actionUrl == 'LexicalEntries/add') ? $activeClass : $inactiveClass; 
									echo $this->Html->link(__('add Lexical Entry'), [
										'controller'=>'LexicalEntries', 
										'action'=>'add', 
										'plugin'=>'LanguageDictionary',
										'prefix' => false,
									], ['class'=>'dropdown-item '.$activecls]);
									}
									if($this->UserAuth->HP('LexicalEntries', 'trashed', 'LanguageDictionary')) {
									$activecls = ($actionUrl == 'LexicalEntries/trashed') ? $activeClass : $inactiveClass; 
									echo $this->Html->link(__('trashed'), [
										'controller'=>'LexicalEntries', 
										'action'=>'trashed', 
										'plugin'=>'LanguageDictionary',
										'prefix' => false,
									], ['class'=>'dropdown-item '.$activecls]);
									}
									//if($this->UserAuth->HP('Words', 'index', 'LanguageDictionary')) {
									//$activecls = ($actionUrl == 'Words/index') ? $activeClass : $inactiveClass; 
									//echo $this->Html->link(__('Words'), ['controller'=>'Words', 'action'=>'index', 'plugin'=>'LanguageDictionary'], ['class'=>'dropdown-item '.$activecls]);
									//}
									//if($this->UserAuth->HP('Words', 'import-entries', 'LanguageDictionary')) {
									//$activecls = ($actionUrl == 'Words/import-entries') ? $activeClass : $inactiveClass; 
									//echo $this->Html->link(__('Import Words'), ['controller'=>'Words', 'action'=>'importEntries', 'plugin'=>'LanguageDictionary'], ['class'=>'dropdown-item '.$activecls]);
									//}
									if($this->UserAuth->HP('LexicalEntries', 'add', 'LanguageDictionary')) {
									$activecls = ($actionUrl == 'LexicalEntries/add') ? $activeClass : $inactiveClass; 
									//echo $this->Html->link(__('add new word'), ['controller'=>'LexicalEntries', 'action'=>'add', 'plugin'=>'LanguageDictionary'], ['class'=>'dropdown-item '.$activecls]);
									}
									if($this->UserAuth->HP('LexicalEntries', 'trashed', 'LanguageDictionary')) {
									$activecls = ($actionUrl == 'LexicalEntries/trashed') ? $activeClass : $inactiveClass; 
									//echo $this->Html->link(__('LexicalEntries'), ['controller'=>'LexicalEntries', 'action'=>'trashed', 'plugin'=>'LanguageDictionary'], ['class'=>'dropdown-item '.$activecls]);
									}
									if($this->UserAuth->HP('Dictionaries', 'index', 'LanguageDictionary')) {
									$activecls = ($actionUrl == 'Dictionaries/index') ? $activeClass : $inactiveClass; 
									//echo $this->Html->link(__('Dictionaries'), ['controller'=>'Dictionaries', 'action'=>'index', 'plugin'=>'LanguageDictionary'], ['class'=>'dropdown-item '.$activecls]);
									}
									if($this->UserAuth->HP('Languages', 'index', 'LanguageDictionary')) {
									$activecls = ($actionUrl == 'Languages/index') ? $activeClass : $inactiveClass; 
									//echo $this->Html->link(__('Languages'), ['controller'=>'Languages', 'action'=>'index', 'plugin'=>'LanguageDictionary'], ['class'=>'dropdown-item '.$activecls]);
									}
								echo "</div>";
							echo "</li>";
						}
						if($this->UserAuth->HP('Assets', 'index', 'DigitalAssetManager')) 
						{
							echo "<li class='nav-item dropdown'>";
								echo $this->Html->link(__('DigitalAssetManager'), '#', ['escape'=>false, 'class'=>'nav-link dropdown-toggle', 'data-bs-toggle'=>'dropdown']);
								
								echo "<div class='dropdown-menu'>";
									if($this->UserAuth->HP('Assets', 'index', 'DigitalAssetManager')) {
									$activecls = ($actionUrl == 'DigitalAssetManager/index') ? $activeClass : $inactiveClass; 
									echo $this->Html->link(__('Assets'), [
										'controller'=>'Assets', 
										'action'=>'index', 
										'plugin'=>'DigitalAssetManager',
										'prefix' => false,
									], ['class'=>'dropdown-item '.$activecls]);
									} 
									if($this->UserAuth->HP('Assets', 'add', 'DigitalAssetManager')) {
									$activecls = ($actionUrl == 'Assets/add') ? $activeClass : $inactiveClass; 
									//echo $this->Html->link(__('add new word'), ['controller'=>'Assets', 'action'=>'add', 'plugin'=>'DigitalAssetManager'], ['class'=>'dropdown-item '.$activecls]);
									}
									if($this->UserAuth->HP('Assets', 'trashed', 'DigitalAssetManager')) {
									$activecls = ($actionUrl == 'Assets/trashed') ? $activeClass : $inactiveClass; 
									//echo $this->Html->link(__('Assets'), ['controller'=>'Assets', 'action'=>'trashed', 'plugin'=>'DigitalAssetManager'], ['class'=>'dropdown-item '.$activecls]);
									}
								echo "</div>";
							echo "</li>";
						} 
						if($this->UserAuth->isAdmin()) {
							echo "<li class='nav-item dropdown'>";
								echo $this->Html->link(__('Users'), '#', ['escape'=>false, 'class'=>'nav-link dropdown-toggle text-white', 'data-bs-toggle'=>'dropdown']);

								echo "<div class='dropdown-menu'>";
									if($this->UserAuth->HP('Users', 'addUser', 'Usermgmt')) {
										$activecls = ($actionUrl == 'Users/addUser') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Add User'), ['controller'=>'Users', 'action'=>'addUser', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('Users', 'addMultipleUsers', 'Usermgmt')) {
										$activecls = ($actionUrl == 'Users/addMultipleUsers') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Add Multiple Users'), ['controller'=>'Users', 'action'=>'addMultipleUsers', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('Users', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'Users/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('All Users'), ['controller'=>'Users', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('Users', 'online', 'Usermgmt')) {
										$activecls = ($actionUrl == 'Users/online') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Online Users'), ['controller'=>'Users', 'action'=>'online', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}
								echo "</div>";
							echo "</li>";

							echo "<li class='nav-item dropdown'>";
								echo $this->Html->link(__('Groups'), '#', ['escape'=>false, 'class'=>'nav-link dropdown-toggle text-white', 'data-bs-toggle'=>'dropdown']);

								echo "<div class='dropdown-menu'>";
									if($this->UserAuth->HP('UserGroups', 'add', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserGroups/add') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Add Group'), ['controller'=>'UserGroups', 'action'=>'add', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('UserGroups', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserGroups/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('All Groups'), ['controller'=>'UserGroups', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}
								echo "</div>";
							echo "</li>";

							echo "<li class='nav-item dropdown'>";
								echo $this->Html->link(__('Admin'), '#', ['escape'=>false, 'class'=>'nav-link dropdown-toggle text-white', 'data-bs-toggle'=>'dropdown']);

								echo "<div class='dropdown-menu'>";
									if($this->UserAuth->HP('UserGroupPermissions', 'groups', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserGroupPermissions/groups') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Group Permissions'), ['controller'=>'UserGroupPermissions', 'action'=>'groups', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('UserGroupPermissions', 'subgroups', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserGroupPermissions/subgroups') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Subgroup Permissions'), ['controller'=>'UserGroupPermissions', 'action'=>'subgroups', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('UserSettings', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserSettings/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('All Settings'), ['controller'=>'UserSettings', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('UserSettings', 'cakelog', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserSettings/cakelog') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Cake Logs'), ['controller'=>'UserSettings', 'action'=>'cakelog', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('Users', 'deleteCache', 'Usermgmt')) {
										echo $this->Html->link(__('Delete Cache'), ['controller'=>'Users', 'action'=>'deleteCache', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item']);
									}
								echo "</div>";
							echo "</li>";

							echo "<li class='nav-item dropdown'>";
								echo $this->Html->link(__('Email'), '#', ['escape'=>false, 'class'=>'nav-link dropdown-toggle text-white', 'data-bs-toggle'=>'dropdown']);

								echo "<div class='dropdown-menu'>";
									if($this->UserAuth->HP('UserEmails', 'send', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserEmails/send') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Send Email'), ['controller'=>'UserEmails', 'action'=>'send', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('UserEmails', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserEmails/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('View Sent Emails'), ['controller'=>'UserEmails', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('ScheduledEmails', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'ScheduledEmails/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Scheduled Emails'), ['controller'=>'ScheduledEmails', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('UserContacts', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserContacts/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Contact Enquiries'), ['controller'=>'UserContacts', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('UserEmailTemplates', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserEmailTemplates/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Email Templates'), ['controller'=>'UserEmailTemplates', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('UserEmailSignatures', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'UserEmailSignatures/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Email Signatures'), ['controller'=>'UserEmailSignatures', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}
								echo "</div>";
							echo "</li>";

							echo "<li class='nav-item dropdown'>";
								echo $this->Html->link(__('Pages'), '#', ['escape'=>false, 'class'=>'nav-link dropdown-toggle text-white', 'data-bs-toggle'=>'dropdown']);

								echo "<div class='dropdown-menu'>";
									if($this->UserAuth->HP('StaticPages', 'add', 'Usermgmt')) {
										$activecls = ($actionUrl == 'StaticPages/add') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('Add Page'), ['controller'=>'StaticPages', 'action'=>'add', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}

									if($this->UserAuth->HP('StaticPages', 'index', 'Usermgmt')) {
										$activecls = ($actionUrl == 'StaticPages/index') ? $activeClass : $inactiveClass;

										echo $this->Html->link(__('All Pages'), ['controller'=>'StaticPages', 'action'=>'index', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
									}
								echo "</div>";
							echo "</li>";
						}

						echo "<li class='nav-item dropdown'>";
							echo $this->Html->link(__('My Account'), '#', ['escape'=>false, 'class'=>'nav-link dropdown-toggle text-white', 'data-bs-toggle'=>'dropdown']);

							echo "<div class='dropdown-menu'>";
								if($this->UserAuth->HP('Users', 'myprofile', 'Usermgmt')) {
									$activecls = ($actionUrl == 'Users/myprofile') ? $activeClass : $inactiveClass;

									echo $this->Html->link(__('My Profile'), ['controller'=>'Users', 'action'=>'myprofile', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
								}

								if($this->UserAuth->HP('Users', 'editProfile', 'Usermgmt')) {
									$activecls = ($actionUrl == 'Users/editProfile') ? $activeClass : $inactiveClass;

									echo $this->Html->link(__('Edit Profile'), ['controller'=>'Users', 'action'=>'editProfile', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
								}

								if($this->UserAuth->HP('Users', 'changePassword', 'Usermgmt')) {
									$activecls = ($actionUrl == 'Users/changePassword') ? $activeClass : $inactiveClass;

									echo $this->Html->link(__('Change Password'), ['controller'=>'Users', 'action'=>'changePassword', 'plugin'=>'Usermgmt'], ['class'=>'dropdown-item '.$activecls]);
								}

								if($this->UserAuth->HP('Users', 'deleteAccount', 'Usermgmt') && ALLOW_DELETE_ACCOUNT && !$this->UserAuth->isAdmin()) {
									echo $this->Form->postLink(__('Delete Account'), ['controller'=>'Users', 'action'=>'deleteAccount', 'plugin'=>'Usermgmt'], ['escape'=>false, 'class'=>'dropdown-item', 'confirm'=>__('Are you sure you want to delete your account?')]);
								}
							echo "</div>";
						echo "</li>";
					}

					$activecls = ($actionUrl == 'UserContacts/contactUs') ? $activeClass : $inactiveClass;

					echo "<li class='nav-item ".$activecls."'>".$this->Html->link(__('Contact Us'), '/contactUs', ['class'=>'nav-link text-white'])."</li>";

					if($this->UserAuth->isLogged()) {
						echo "<li class='nav-item'>".$this->Html->link(__('Sign Out'), ['controller'=>'Users', 'action'=>'logout', 'plugin'=>'Usermgmt'], ['class'=>'nav-link text-white'])."</li>";
					}
					else {
						$activecls = ($actionUrl == 'Users/login') ? $activeClass : $inactiveClass;
						echo "<li class='nav-item ".$activecls."'>".$this->Html->link(__('Sign In'), ['controller'=>'Users', 'action'=>'login', 'plugin'=>'Usermgmt'], ['class'=>'nav-link text-white'])."</li>";
					}?>
				</ul>
			</div>
		</div>
	</nav>
</div>