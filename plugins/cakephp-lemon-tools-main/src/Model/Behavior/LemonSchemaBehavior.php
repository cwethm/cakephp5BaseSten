<?php
namespace LemonTools\Model\Behavior;

use Cake\Datasource\EntityInterface;
use Cake\ORM\Behavior;
use Cake\ORM\Table;
use LemonTools\Service\LemonSchemaService;
use Cake\Utility\Hash;
use Cake\ORM\RulesChecker;

class LemonSchemaBehavior extends Behavior
{
    protected LemonSchemaService $schema;

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->schema = new LemonSchemaService();
    }

    /**
     * Hook into Cake's rules checker to auto-validate Lemon range_class values
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add(function (EntityInterface $entity) {
            $this->validateAgainstSchema($entity);
            return !$entity->hasErrors();
        }, 'lemonSchemaValidation');

        return $rules;
    }

    /**
     * Validate entity values against lemon schema
     */
    public function validateAgainstSchema(EntityInterface $entity): void
    {
        $model = $this->_table->getAlias();
        $attributes = $this->schema->forModel($model);

        foreach ($attributes as $attr) {
            $field = $attr['local_name'];
            $range = $attr['range_class'] ?? null;

            if ($entity->has($field)) {
                $value = $entity->get($field);

                // Basic range type check (string, boolean, integer, etc.)
                if ($range && !$this->isValidRange($value, $range)) {
                    $entity->setError($field, __(
                        'Invalid value type for {0}, expected {1}',
                        [$field, $range]
                    ));
                }
            }
        }
    }

    protected function isValidRange($value, string $range): bool
    {
        return match (strtolower($range)) {
            'string', 'text', 'langstring' => is_string($value),
            'boolean' => is_bool($value) || $value === 'true' || $value === 'false',
            'integer', 'int', 'number' => is_numeric($value),
            default => true // Defer validation if type unknown
        };
    }
}
