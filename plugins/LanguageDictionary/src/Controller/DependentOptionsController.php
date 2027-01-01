<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;

class DependentOptionsController extends AppController
{
    public function languageVarieties(): Response
    {
        $this->request->allowMethod(['get']);

        $languageId = $this->toNullableInt($this->request->getQuery('language_id'));
        $options = [];

        if ($languageId !== null) {
            try {
                $table = $this->fetchTable('LanguageDictionary.LanguageVarieties');
                $query = $table
                    ->find('selectable', ['language_id' => $languageId])
                    ->select(['id', 'name']);

                foreach ($query as $row) {
                    $options[] = [
                        'value' => (string)$row->get('id'),
                        'label' => (string)$row->get('name'),
                    ];
                }
            } catch (Throwable) {
                $options = [];
            }
        }

        return $this->jsonResponse([
            'type' => 'select',
            'target' => 'language_variety_id',
            'empty' => '-- none --',
            'options' => $options,
        ]);
    }

    public function orthographies(): Response
    {
        $this->request->allowMethod(['get']);

        $languageId = $this->toNullableInt($this->request->getQuery('language_id'));
        $languageVarietyId = $this->toNullableInt($this->request->getQuery('language_variety_id'));
        $options = [];

        if ($languageId !== null) {
            try {
                $table = $this->fetchTable('LanguageDictionary.Orthographies');
                $query = $table
                    ->find('forLanguageVariety', [
                        'language_id' => $languageId,
                        'language_variety_id' => $languageVarietyId,
                    ])
                    ->find('active')
                    ->select(['id', 'name']);

                foreach ($query as $row) {
                    $options[] = [
                        'value' => (string)$row->get('id'),
                        'label' => (string)$row->get('name'),
                    ];
                }
            } catch (Throwable) {
                $options = [];
            }
        }

        return $this->jsonResponse([
            'type' => 'select',
            'target' => 'orthography_id',
            'empty' => '-- none --',
            'options' => $options,
        ]);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function jsonResponse(array $payload): Response
    {
        $json = json_encode($payload);
        if (!is_string($json)) {
            $json = '{"type":"select","options":[]}';
        }

        return $this->response
            ->withType('application/json')
            ->withStringBody($json);
    }

    private function toNullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return null;
        }

        return (int)$value;
    }
}
