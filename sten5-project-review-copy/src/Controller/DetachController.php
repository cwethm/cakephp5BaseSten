<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Exception\MethodNotAllowedException;
use Cake\ORM\Locator\LocatorAwareTrait;

class DetachController extends AppController
{
    use LocatorAwareTrait;

    public function initialize(): void
    {
        parent::initialize();
        $this->request->allowMethod(['post']); // 🔥 POST only!
    }

    /**
     * Universal Detach Action
     *
     * @param string $joinTable The table alias (example: Attachments, TagsArticles)
     * @param int $recordId The ID of the record in the join table
     */
    public function record(string $joinTable, int $recordId)
    {
        // 🔥 Make sure joinTable is valid (optional: security checks here)

        // 🍋 If plugin tables are used, always prefix properly
        if (strpos($joinTable, '.') === false) {
            // Assume it's in DigitalAssetManager plugin by default
            $joinTable = 'DigitalAssetManager.' . $joinTable;
        }

        // 🔥 Fetch the table
        try {
            $table = $this->fetchTable($joinTable);
        } catch (\Exception $e) {
            throw new NotFoundException('Join table not found.');
        }

        // 🔥 Fetch the record
        $record = $table->find()->where(['id' => $recordId])->first();

        if (!$record) {
            throw new NotFoundException('Record not found.');
        }

        // 🍋 Delete the record (detach)
        if ($table->delete($record)) {
            return $this->response->withType('application/json')
                ->withStringBody(json_encode(['success' => true]));
        } else {
            throw new BadRequestException('Failed to detach.');
        }
    }
}
