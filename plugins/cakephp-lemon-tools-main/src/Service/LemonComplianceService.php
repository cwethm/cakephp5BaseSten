<?php
declare(strict_types=1);

namespace LemonTools\Service;

use Cake\ORM\Entity;
use LemonTools\Service\LemonMappingService;

class LemonComplianceService
{
    protected Entity $entity;

    protected array $report = [];

    public function __construct(Entity $entity)
    {
        $this->entity = $entity;
    }

    public function validate(): array
    {
        $this->report = [];

        $entityClass = get_class($this->entity);
        $ontologyClass = LemonMappingService::getOntologyClass($entityClass);

        if ($ontologyClass === 'ontolex:LexicalEntry') {
            $this->validateLexicalEntry();
        } elseif ($ontologyClass === 'ontolex:CanonicalForm') {
            $this->validateCanonicalForm();
        } elseif ($ontologyClass === 'ontolex:LexicalSense') {
            $this->validateSense();
        } else {
            $this->report[] = [
                'type' => 'error',
                'message' => __('Unknown Ontolex entity class: {0}', $entityClass),
            ];
        }

        return $this->report;
    }

    protected function validateLexicalEntry(): void
    {
        // Checking for CanonicalForm
          if (!empty($this->entity->forms)) {
                foreach ($this->entity->forms as $form) {
                    if ($form->form_type === 'CanonicalForm') {
                        $hasCanonical = true;
                        break;
                    }
                }
            } 

        // Checking for at least one Sense
        if (empty($this->entity->senses)) {
            $this->report[] = [
                'type' => 'warning',
                'message' => __('LexicalEntry has no Senses (should have at least one sense).')
            ];
        }
    }

    protected function validateCanonicalForm(): void
    {
        if (empty($this->entity->written_representation)) {
            $this->report[] = [
                'type' => 'error',
                'message' => __('CanonicalForm missing written representation (writtenRep is required).')
            ];
        }

        if (empty($this->entity->language)) {
            $this->report[] = [
                'type' => 'error',
                'message' => __('CanonicalForm missing language (required by Ontolex).')
            ];
        }
    }

    protected function validateSense(): void
    {
        if (empty($this->entity->definition)) {
            $this->report[] = [
                'type' => 'warning',
                'message' => __('Sense is missing definition (recommended by Ontolex).')
            ];
        }

        // Could also check for example sentences, related senses etc later
    }
}
