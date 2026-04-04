<?php
declare(strict_types=1);

namespace LemonTools\Service;

use Cake\ORM\Entity;
use Cake\ORM\Locator\LocatorAwareTrait;
use LemonTools\Service\LemonMappingService;

class LemonRelationshipService
{
    use LocatorAwareTrait;

    protected Entity $entity;

    public function __construct(Entity $entity)
    {
        $this->entity = $entity;
    }

    /**
     * Ensure that required relationships exist
     *
     * @return array List of actions performed
     */
    public function ensureRelationships(): array
    {
        $actions = [];

        $entityClass = get_class($this->entity);
        $ontologyClass = LemonMappingService::getOntologyClass($entityClass);

        if ($ontologyClass === 'ontolex:LexicalEntry') {
            $actions = array_merge($actions, $this->ensureLexicalEntryRelationships());
        }

        // Later: ensure for other classes (Sense, Form etc.)

        return $actions;
    }
    protected function ensureLexicalEntryRelationships(): array
    {
        $actions = [];

        $hasCanonical = false;

        if (!empty($this->entity->forms)) {
            foreach ($this->entity->forms as $form) {
                if ($form->form_type === 'canonical') {
                    $hasCanonical = true;
                    break;
                }
            }
        }

        if (!$hasCanonical) {
            // Try to infer a written_rep if possible
            $writtenRep = null;

            // Try to pull from entity properties — adjust based on your schema!
            if (!empty($this->entity->headword)) {
                $writtenRep = $this->entity->headword;
            } elseif (!empty($this->entity->lemma)) {
                $writtenRep = $this->entity->lemma;
            } elseif (!empty($this->entity->title)) {
                $writtenRep = $this->entity->title;
            } elseif (!empty($this->entity->name)) {
                $writtenRep = $this->entity->name;
            }

            if ($writtenRep) {
                $Forms = $this->fetchTable('LanguageDictionary.Forms');

                $canonicalForm = $Forms->newEmptyEntity();
                $canonicalForm->lexical_entry_id = $this->entity->id;
                $canonicalForm->type = 'CanonicalForm';
                $canonicalForm->written_representation = $writtenRep;
                $canonicalForm->language = $this->entity->language ?? 'und';

                if ($Forms->save($canonicalForm)) {
                    $actions[] = "Created CanonicalForm for LexicalEntry ID {$this->entity->id} using inferred written_rep '{$writtenRep}'.";
                } else {
                    $actions[] = "Failed to create CanonicalForm for LexicalEntry ID {$this->entity->id}.";
                }
            } else {
                $actions[] = "WARNING: Missing CanonicalForm for LexicalEntry ID {$this->entity->id}, but no written_rep could be inferred. Manual intervention needed.";
            }
        }

        return $actions;
    }

}
