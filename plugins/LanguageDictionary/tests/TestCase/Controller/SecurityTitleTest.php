<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Usermgmt\Model\Table\UserGroupsTable;

class SecurityTitleTest extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormRepresentations',
    ];

    public function testRepresentationTitleEscapesAmpersandOnce(): void
    {
        $connection = ConnectionManager::get('test');
        $connection->execute('UPDATE form_representations SET value = ? WHERE id = 1', ['A & B']);
        $this->getTableLocator()->set('Usermgmt.UserGroups', new class (
            ['alias' => 'UserGroups', 'table' => 'user_groups', 'connection' => $connection]
        ) extends UserGroupsTable {
            public function isGuestAccess($controller, $action, $plugin = null, $prefix = null)
            {
                return true;
            }
        });

        $this->get('/language-dictionary/forms/1/representations/1/edit');

        $this->assertResponseOk();
        $body = (string)$this->_response->getBody();
        $this->assertSame(1, preg_match('/<title>(.*?)<\/title>/s', $body, $matches));
        $this->assertStringStartsWith('Edit Representation: A &amp; B ', $matches[1]);
        $this->assertStringNotContainsString('&amp;amp;', $matches[1]);
    }
}
