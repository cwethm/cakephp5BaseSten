<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use InvalidArgumentException;

/**
 * Attachments Model
 *
 * Polymorphic join table that links a digital asset to any model in the
 * application. The `model` column must contain one of the canonical values
 * defined in ATTACHMENT_MODEL_* constants below. The `foreign_key` column
 * holds the integer primary key of the target record.
 *
 * Canonical `model` values and their target tables:
 *   ATTACHMENT_MODEL_LEXICAL_ENTRY   → lexical_entries.id
 *   ATTACHMENT_MODEL_SENSE           → senses.id
 *   ATTACHMENT_MODEL_FORM            → forms.id
 *   ATTACHMENT_MODEL_LINGUISTIC_DESC → linguistic_descriptions.id
 *   ATTACHMENT_MODEL_USAGE_EXAMPLE   → usage_examples.id
 *
 * Schema notes:
 *   - A UNIQUE constraint on (asset_id, model, foreign_key, type) is planned
 *     for Phase 3, after the deduplication migration runs.
 *   - FK asset_id → assets.id ON DELETE CASCADE is planned for Phase 3.
 *   - The `active` and `trashed` columns are present in live data.
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\BelongsTo $Assets
 */
class AttachmentsTable extends Table
{
    /**
     * Canonical value for attachments that link an asset to a lexical entry.
     */
    public const ATTACHMENT_MODEL_LEXICAL_ENTRY = 'LexicalEntries';

    /**
     * Canonical value for attachments that link an asset to a sense.
     */
    public const ATTACHMENT_MODEL_SENSE = 'Senses';

    /**
     * Canonical value for attachments that link an asset to a form.
     */
    public const ATTACHMENT_MODEL_FORM = 'Forms';

    /**
     * Canonical value for attachments that link an asset to a linguistic
     * description.
     */
    public const ATTACHMENT_MODEL_LINGUISTIC_DESC = 'LinguisticDescriptions';

    /**
     * Canonical value for attachments that link an asset to a usage example.
     */
    public const ATTACHMENT_MODEL_USAGE_EXAMPLE = 'UsageExamples';

    /**
     * All canonical `model` values. Extend this list when new attachment
     * targets are formally approved.
     *
     * @var list<string>
     */
    public const ATTACHMENT_MODELS = [
        self::ATTACHMENT_MODEL_LEXICAL_ENTRY,
        self::ATTACHMENT_MODEL_SENSE,
        self::ATTACHMENT_MODEL_FORM,
        self::ATTACHMENT_MODEL_LINGUISTIC_DESC,
        self::ATTACHMENT_MODEL_USAGE_EXAMPLE,
    ];

    /**
     * Canonical model registry with accepted historical aliases and their
     * target table alias.
     *
     * @var array<string, array{table: string, table_name: string, aliases: list<string>}>
     */
    private const ATTACHMENT_MODEL_REGISTRY = [
        self::ATTACHMENT_MODEL_LEXICAL_ENTRY => [
            'table' => 'LanguageDictionary.LexicalEntries',
            'table_name' => 'lexical_entries',
            'aliases' => [
                'LexicalEntries',
                'LanguageDictionary.LexicalEntries',
                'Words',
                'LanguageDictionary.Words',
            ],
        ],
        self::ATTACHMENT_MODEL_SENSE => [
            'table' => 'LanguageDictionary.Senses',
            'table_name' => 'senses',
            'aliases' => [
                'Senses',
                'LanguageDictionary.Senses',
                'EntrySense',
                'LanguageDictionary.EntrySense',
            ],
        ],
        self::ATTACHMENT_MODEL_FORM => [
            'table' => 'LanguageDictionary.Forms',
            'table_name' => 'forms',
            'aliases' => [
                'Forms',
                'LanguageDictionary.Forms',
            ],
        ],
        self::ATTACHMENT_MODEL_LINGUISTIC_DESC => [
            'table' => 'LemonTools.LinguisticDescriptions',
            'table_name' => 'linguistic_descriptions',
            'aliases' => [
                'LinguisticDescriptions',
                'LanguageDictionary.LinguisticDescriptions',
                'LemonTools.LinguisticDescriptions',
            ],
        ],
        self::ATTACHMENT_MODEL_USAGE_EXAMPLE => [
            'table' => 'LanguageDictionary.UsageExamples',
            'table_name' => 'usage_examples',
            'aliases' => [
                'UsageExamples',
                'LanguageDictionary.UsageExamples',
            ],
        ],
    ];

    /**
     * Return canonical model registry entries.
     *
     * @return array<string, array{table: string, table_name: string, aliases: list<string>}>
     */
    public static function getAttachmentModelRegistry(): array
    {
        return self::ATTACHMENT_MODEL_REGISTRY;
    }

    /**
     * Return all accepted values for the `model` field (canonical + aliases).
     *
     * @return list<string>
     */
    public static function getAllowedAttachmentModelValues(): array
    {
        $allowedValues = self::ATTACHMENT_MODELS;
        foreach (self::ATTACHMENT_MODEL_REGISTRY as $config) {
            $allowedValues = [...$allowedValues, ...$config['aliases']];
        }

        /** @var list<string> */
        return array_values(array_unique($allowedValues));
    }

    /**
     * Normalize a canonical or alias model value to a canonical value.
     */
    public static function normalizeAttachmentModel(string $model): ?string
    {
        $model = trim($model);
        if ($model === '') {
            return null;
        }

        foreach (self::ATTACHMENT_MODEL_REGISTRY as $canonical => $config) {
            if (strcasecmp($model, $canonical) === 0) {
                return $canonical;
            }

            foreach ($config['aliases'] as $alias) {
                if (strcasecmp($model, $alias) === 0) {
                    return $canonical;
                }
            }
        }

        return null;
    }

    /**
     * Return canonical + alias values for a model.
     *
     * @param string $model Canonical model or alias.
     * @return list<string>
     */
    public static function getModelAliases(string $model): array
    {
        $canonical = self::normalizeAttachmentModel($model);
        if ($canonical === null) {
            return [];
        }

        $aliases = self::ATTACHMENT_MODEL_REGISTRY[$canonical]['aliases'];

        /** @var list<string> */
        return array_values(array_unique([$canonical, ...$aliases]));
    }

    /**
     * Resolve canonical model name by table alias (`Plugin.Table` or `Table`).
     */
    public static function getCanonicalModelForTableAlias(string $tableAlias): ?string
    {
        foreach (self::ATTACHMENT_MODEL_REGISTRY as $canonical => $config) {
            if (
                strcasecmp($tableAlias, $config['table']) === 0 ||
                strcasecmp($tableAlias, self::shortAlias($config['table'])) === 0
            ) {
                return $canonical;
            }
        }

        return null;
    }

    /**
     * Return accepted model aliases for a table alias.
     *
     * @param string $tableAlias Plugin-prefixed alias (`Plugin.Table`) or short alias (`Table`)
     * @return list<string>
     */
    public static function getModelAliasesForTableAlias(string $tableAlias): array
    {
        $canonical = self::getCanonicalModelForTableAlias($tableAlias);
        if ($canonical === null) {
            return [];
        }

        return self::getModelAliases($canonical);
    }

    /**
     * Return the target table alias for a canonical model or alias.
     */
    public static function getTargetTableAliasForModel(string $model): ?string
    {
        $canonical = self::normalizeAttachmentModel($model);
        if ($canonical === null) {
            return null;
        }

        return self::ATTACHMENT_MODEL_REGISTRY[$canonical]['table'];
    }

    /**
     * Return the DB table name for a canonical model or alias.
     */
    public static function getTargetTableNameForModel(string $model): ?string
    {
        $canonical = self::normalizeAttachmentModel($model);
        if ($canonical === null) {
            return null;
        }

        return self::ATTACHMENT_MODEL_REGISTRY[$canonical]['table_name'];
    }

    private static function shortAlias(string $tableAlias): string
    {
        if (!str_contains($tableAlias, '.')) {
            return $tableAlias;
        }

        $parts = explode('.', $tableAlias);

        return (string)end($parts);
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('attachments');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets', [
            'foreignKey' => 'asset_id',
            'joinType'   => 'INNER',
            'className'  => 'DigitalAssetManager.Assets',
        ]);

        // Polymorphic targets are not wired as CakePHP associations here
        // because they share a single foreign key column. Resolve them at
        // query time using the `model` field and the ATTACHMENT_MODEL_*
        // constants. Do NOT add multi-condition belongsTo associations
        // with INNER join for polymorphic reads — they create ambiguous
        // query plans when the model column contains mixed values.
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('asset_id')
            ->notEmptyString('asset_id');

        $validator
            ->scalar('model')
            ->maxLength('model', 255)
            ->requirePresence('model', 'create')
            ->notEmptyString('model')
            ->add('model', 'knownAttachmentModel', [
                'rule' => static fn ($value): bool => is_string($value) && self::normalizeAttachmentModel($value) !== null,
                'message' => __(
                    'Invalid attachment model. Must map to one of: {0}',
                    implode(', ', self::ATTACHMENT_MODELS)
                ),
            ]);

        $validator
            ->integer('foreign_key')
            ->notEmptyString('foreign_key');

        $validator
            ->scalar('type')
            ->maxLength('type', 100)
            ->allowEmptyString('type');

        $validator
            ->boolean('active')
            ->allowEmptyString('active');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('asset_id', 'Assets'));
        $rules->add(
            $rules->isUnique(
                ['asset_id', 'model', 'foreign_key', 'type'],
                __('This asset is already attached to this record with the same role.')
            ),
            ['errorField' => 'asset_id']
        );

        return $rules;
    }

    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        if (!isset($data['model']) || !is_string($data['model'])) {
            return;
        }

        $canonicalModel = self::normalizeAttachmentModel($data['model']);
        if ($canonicalModel !== null) {
            $data['model'] = $canonicalModel;
        }
    }

    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        $model = $entity->get('model');
        if (!is_string($model)) {
            return;
        }

        $canonicalModel = self::normalizeAttachmentModel($model);
        if ($canonicalModel === null) {
            $entity->setError('model', [__('Invalid attachment model.')]);
            $event->stopPropagation();

            return;
        }

        $entity->set('model', $canonicalModel);
    }

    /**
     * Finder for "where used" lookups on a single asset.
     *
     * Usage:
     *   $attachments->find('whereUsed', ['asset_id' => 123]);
     */
    public function findWhereUsed(SelectQuery $query, array $options): SelectQuery
    {
        if (!array_key_exists('asset_id', $options)) {
            throw new InvalidArgumentException('Missing required option: asset_id');
        }

        $assetId = (int)$options['asset_id'];
        if ($assetId <= 0) {
            throw new InvalidArgumentException('Option asset_id must be a positive integer');
        }

        return $query
            ->where(['Attachments.asset_id' => $assetId])
            ->orderBy([
                'Attachments.model' => 'ASC',
                'Attachments.foreign_key' => 'ASC',
                'Attachments.type' => 'ASC',
            ]);
    }
}
