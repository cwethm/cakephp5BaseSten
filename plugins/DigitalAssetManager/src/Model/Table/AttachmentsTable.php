<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Attachments Model
 *
 * Polymorphic join table that links a digital asset to any model in the
 * application. The `model` column must contain one of the canonical values
 * defined in ATTACHMENT_MODEL_* constants below. The `foreign_key` column
 * holds the integer primary key of the target record.
 *
 * Canonical `model` values and their target tables:
 *   ATTACHMENT_MODEL_LEXICAL_ENTRY  → lexical_entries.id
 *   ATTACHMENT_MODEL_SENSE          → senses.id
 *   ATTACHMENT_MODEL_LINGUISTIC_DESC → linguistic_descriptions.id
 *
 * Schema notes:
 *   - A UNIQUE constraint on (asset_id, model, foreign_key) is planned for
 *     Phase 3, after the deduplication migration runs.
 *   - FK asset_id → assets.id ON DELETE CASCADE is planned for Phase 3.
 *   - The `active` and `trashed` columns are present in live data.
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\BelongsTo $Assets
 */
class AttachmentsTable extends Table
{
    /**
     * Canonical value for attachments that link an asset to a lexical entry.
     * Corresponds to `lexical_entries.id` in the LanguageDictionary plugin.
     */
    public const ATTACHMENT_MODEL_LEXICAL_ENTRY = 'Words';

    /**
     * Canonical value for attachments that link an asset to a sense.
     * Corresponds to `senses.id` in the LanguageDictionary plugin.
     */
    public const ATTACHMENT_MODEL_SENSE = 'EntrySense';

    /**
     * Canonical value for attachments that link an asset to a linguistic
     * description. Corresponds to `linguistic_descriptions.id` in the
     * LanguageDictionary plugin.
     */
    public const ATTACHMENT_MODEL_LINGUISTIC_DESC = 'LinguisticDescriptions';

    /**
     * All canonical `model` values. Extend this list when new attachment
     * targets are formally approved.
     *
     * @var list<string>
     */
    public const ATTACHMENT_MODELS = [
        self::ATTACHMENT_MODEL_LEXICAL_ENTRY,
        self::ATTACHMENT_MODEL_SENSE,
        self::ATTACHMENT_MODEL_LINGUISTIC_DESC,
    ];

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
            ->inList('model', self::ATTACHMENT_MODELS, __(
                'Invalid attachment model. Must be one of: {0}',
                implode(', ', self::ATTACHMENT_MODELS)
            ));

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

        // Note: the unique rule on (asset_id, model, foreign_key) is
        // intentionally omitted here until the database-level constraint
        // is in place (Phase 3 after deduplication migration).

        return $rules;
    }
}
