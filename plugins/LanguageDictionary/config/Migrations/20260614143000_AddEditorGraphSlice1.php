<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddEditorGraphSlice1 extends BaseMigration
{
    public function up(): void
    {
        $this->ensureLexicalEntriesColumns();
        $this->ensureFormsColumns();
        $this->ensureFormRolesTable();
        $this->ensureRepresentationTypesTable();
        $this->ensureFormRepresentationsColumns();
        $this->ensureFormPropertyAssignmentsTable();
        $this->ensureSensesColumns();
        $this->ensureDefinitionTypesTable();
        $this->ensureSenseDefinitionsColumns();
        $this->ensureClassificationCategoriesTables();
        $this->ensureUsageExamplesTable();
        $this->ensureRelationsTables();
    }

    public function down(): void
    {
        // Forward-only migration by design.
    }

    private function ensureLexicalEntriesColumns(): void
    {
        if (!$this->hasTable('lexical_entries')) {
            return;
        }

        $table = $this->table('lexical_entries');

        if (!$table->hasColumn('creator_id')) {
            $table->addColumn('creator_id', 'integer', ['null' => true, 'default' => null, 'after' => 'modified']);
        }
        if (!$table->hasColumn('modifier_id')) {
            $table->addColumn('modifier_id', 'integer', ['null' => true, 'default' => null, 'after' => 'creator_id']);
        }
        if (!$table->hasColumn('primary_image_attachment_id')) {
            $table->addColumn('primary_image_attachment_id', 'integer', ['null' => true, 'default' => null, 'after' => 'modifier_id']);
        }
        if (!$table->hasColumn('primary_sound_attachment_id')) {
            $table->addColumn('primary_sound_attachment_id', 'integer', ['null' => true, 'default' => null, 'after' => 'primary_image_attachment_id']);
        }

        if (!$table->hasIndex(['creator_id'])) {
            $table->addIndex(['creator_id'], ['name' => 'idx_lexical_entries_creator_id']);
        }
        if (!$table->hasIndex(['modifier_id'])) {
            $table->addIndex(['modifier_id'], ['name' => 'idx_lexical_entries_modifier_id']);
        }

        $table->update();
    }

    private function ensureFormsColumns(): void
    {
        if (!$this->hasTable('forms')) {
            return;
        }

        $table = $this->table('forms');

        if (!$table->hasColumn('form_role_id')) {
            $table->addColumn('form_role_id', 'integer', ['null' => true, 'default' => null, 'after' => 'lexical_entry_id']);
        }
        if (!$table->hasColumn('is_canonical')) {
            if ($table->hasColumn('written_representation')) {
                $table->addColumn('is_canonical', 'boolean', ['null' => false, 'default' => false, 'after' => 'written_representation']);
            } else {
                $table->addColumn('is_canonical', 'boolean', ['null' => false, 'default' => false]);
            }
        }
        if (!$table->hasColumn('order_index')) {
            $table->addColumn('order_index', 'integer', ['null' => true, 'default' => null]);
        }
        if (!$table->hasColumn('lock_version')) {
            $table->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1, 'after' => 'order_index']);
        }
        if (!$table->hasColumn('creator_id')) {
            $table->addColumn('creator_id', 'integer', ['null' => true, 'default' => null, 'after' => 'modified']);
        }
        if (!$table->hasColumn('modifier_id')) {
            $table->addColumn('modifier_id', 'integer', ['null' => true, 'default' => null, 'after' => 'creator_id']);
        }

        if (!$table->hasIndex(['form_role_id'])) {
            $table->addIndex(['form_role_id'], ['name' => 'idx_forms_form_role_id']);
        }

        $table->update();
    }

    private function ensureFormRolesTable(): void
    {
        if ($this->hasTable('form_roles')) {
            return;
        }

        $this->table('form_roles')
            ->addColumn('code', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('label', 'string', ['limit' => 128, 'null' => false])
            ->addIndex(['code'], ['name' => 'uq_form_roles_code', 'unique' => true])
            ->create();
    }

    private function ensureRepresentationTypesTable(): void
    {
        if ($this->hasTable('representation_types')) {
            return;
        }

        $this->table('representation_types')
            ->addColumn('code', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('label', 'string', ['limit' => 128, 'null' => false])
            ->addIndex(['code'], ['name' => 'uq_representation_types_code', 'unique' => true])
            ->create();
    }

    private function ensureFormRepresentationsColumns(): void
    {
        if (!$this->hasTable('form_representations')) {
            $this->table('form_representations')
                ->addColumn('form_id', 'integer', ['null' => false])
                ->addColumn('representation', 'string', ['limit' => 258, 'null' => false])
                ->addColumn('representation_type', 'string', ['limit' => 32, 'null' => false, 'default' => 'written'])
                ->addColumn('is_preferred', 'boolean', ['null' => false, 'default' => false])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['form_id'], ['name' => 'idx_form_representations_form'])
                ->create();
        }

        $table = $this->table('form_representations');

        if (!$table->hasColumn('representation_type_id')) {
            $table->addColumn('representation_type_id', 'integer', ['null' => true, 'default' => null, 'after' => 'form_id']);
        }
        if (!$table->hasColumn('language_id')) {
            $table->addColumn('language_id', 'integer', ['null' => true, 'default' => null, 'after' => 'representation_type_id']);
        }
        if (!$table->hasColumn('language_variety_id')) {
            $table->addColumn('language_variety_id', 'integer', ['null' => true, 'default' => null, 'after' => 'language_id']);
        }
        if (!$table->hasColumn('orthography_id')) {
            $table->addColumn('orthography_id', 'integer', ['null' => true, 'default' => null, 'after' => 'language_variety_id']);
        }
        if (!$table->hasColumn('value')) {
            $table->addColumn('value', 'string', ['limit' => 258, 'null' => true, 'default' => null, 'after' => 'representation']);
        }
        if (!$table->hasColumn('normalized_value')) {
            $table->addColumn('normalized_value', 'string', ['limit' => 258, 'null' => true, 'default' => null, 'after' => 'value']);
        }
        if (!$table->hasColumn('order_index')) {
            $table->addColumn('order_index', 'integer', ['null' => true, 'default' => null, 'after' => 'is_preferred']);
        }
        if (!$table->hasColumn('lock_version')) {
            $table->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1, 'after' => 'order_index']);
        }
        if (!$table->hasColumn('creator_id')) {
            $table->addColumn('creator_id', 'integer', ['null' => true, 'default' => null, 'after' => 'modified']);
        }
        if (!$table->hasColumn('modifier_id')) {
            $table->addColumn('modifier_id', 'integer', ['null' => true, 'default' => null, 'after' => 'creator_id']);
        }

        if (!$table->hasIndex(['representation_type_id'])) {
            $table->addIndex(['representation_type_id'], ['name' => 'idx_form_representations_representation_type_id']);
        }
        if (!$table->hasIndex(['language_id'])) {
            $table->addIndex(['language_id'], ['name' => 'idx_form_representations_language_id']);
        }
        if (!$table->hasIndex(['language_variety_id'])) {
            $table->addIndex(['language_variety_id'], ['name' => 'idx_form_representations_language_variety_id']);
        }
        if (!$table->hasIndex(['orthography_id'])) {
            $table->addIndex(['orthography_id'], ['name' => 'idx_form_representations_orthography_id']);
        }

        $table->update();

        $this->execute('UPDATE form_representations SET value = representation WHERE value IS NULL');
    }

    private function ensureFormPropertyAssignmentsTable(): void
    {
        if ($this->hasTable('form_property_assignments')) {
            return;
        }

        $this->table('form_property_assignments')
            ->addColumn('form_id', 'integer', ['null' => false])
            ->addColumn('property_uri', 'string', ['limit' => 512, 'null' => false])
            ->addColumn('value_uri', 'string', ['limit' => 512, 'null' => true, 'default' => null])
            ->addColumn('literal_value', 'text', ['null' => true, 'default' => null])
            ->addColumn('literal_language_tag', 'string', ['limit' => 35, 'null' => true, 'default' => null])
            ->addColumn('datatype_uri', 'string', ['limit' => 512, 'null' => true, 'default' => null])
            ->addColumn('source_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1])
            ->addColumn('creator_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('modifier_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
            ->addIndex(['form_id'], ['name' => 'idx_form_property_assignments_form_id'])
            ->addIndex(['property_uri'], ['name' => 'idx_form_property_assignments_property_uri'])
            ->create();
    }

    private function ensureSensesColumns(): void
    {
        if (!$this->hasTable('senses')) {
            return;
        }

        $table = $this->table('senses');

        if (!$table->hasColumn('sense_order')) {
            $table->addColumn('sense_order', 'integer', ['null' => true, 'default' => null, 'after' => 'lexical_entry_id']);
        }
        if (!$table->hasColumn('workflow_status_id')) {
            $table->addColumn('workflow_status_id', 'integer', ['null' => true, 'default' => null, 'after' => 'definition']);
        }
        if (!$table->hasColumn('visibility_status_id')) {
            $table->addColumn('visibility_status_id', 'integer', ['null' => true, 'default' => null, 'after' => 'workflow_status_id']);
        }
        if (!$table->hasColumn('editorial_label')) {
            $table->addColumn('editorial_label', 'string', ['limit' => 255, 'null' => true, 'default' => null, 'after' => 'visibility_status_id']);
        }
        if (!$table->hasColumn('editorial_note')) {
            $table->addColumn('editorial_note', 'text', ['null' => true, 'default' => null, 'after' => 'editorial_label']);
        }
        if (!$table->hasColumn('lock_version')) {
            $table->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1, 'after' => 'editorial_note']);
        }
        if (!$table->hasColumn('creator_id')) {
            $table->addColumn('creator_id', 'integer', ['null' => true, 'default' => null, 'after' => 'modified']);
        }
        if (!$table->hasColumn('modifier_id')) {
            $table->addColumn('modifier_id', 'integer', ['null' => true, 'default' => null, 'after' => 'creator_id']);
        }

        if (!$table->hasIndex(['sense_order'])) {
            $table->addIndex(['sense_order'], ['name' => 'idx_senses_sense_order']);
        }

        $table->update();
    }

    private function ensureDefinitionTypesTable(): void
    {
        if ($this->hasTable('definition_types')) {
            return;
        }

        $this->table('definition_types')
            ->addColumn('code', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('label', 'string', ['limit' => 128, 'null' => false])
            ->addIndex(['code'], ['name' => 'uq_definition_types_code', 'unique' => true])
            ->create();
    }

    private function ensureSenseDefinitionsColumns(): void
    {
        if (!$this->hasTable('sense_definitions')) {
            return;
        }

        $table = $this->table('sense_definitions');

        if (!$table->hasColumn('language_id')) {
            $table->addColumn('language_id', 'integer', ['null' => true, 'default' => null, 'after' => 'sense_id']);
        }
        if (!$table->hasColumn('definition_type_id')) {
            $table->addColumn('definition_type_id', 'integer', ['null' => true, 'default' => null, 'after' => 'language_id']);
        }
        if (!$table->hasColumn('text')) {
            $table->addColumn('text', 'text', ['null' => true, 'default' => null, 'after' => 'definition']);
        }
        if (!$table->hasColumn('source_id')) {
            $table->addColumn('source_id', 'integer', ['null' => true, 'default' => null, 'after' => 'text']);
        }
        if (!$table->hasColumn('is_preferred')) {
            $table->addColumn('is_preferred', 'boolean', ['null' => false, 'default' => false, 'after' => 'source_id']);
        }
        if (!$table->hasColumn('order_index')) {
            $table->addColumn('order_index', 'integer', ['null' => true, 'default' => null, 'after' => 'is_preferred']);
        }
        if (!$table->hasColumn('workflow_status_id')) {
            $table->addColumn('workflow_status_id', 'integer', ['null' => true, 'default' => null, 'after' => 'order_index']);
        }
        if (!$table->hasColumn('visibility_status_id')) {
            $table->addColumn('visibility_status_id', 'integer', ['null' => true, 'default' => null, 'after' => 'workflow_status_id']);
        }
        if (!$table->hasColumn('lock_version')) {
            $table->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1, 'after' => 'visibility_status_id']);
        }
        if (!$table->hasColumn('creator_id')) {
            $table->addColumn('creator_id', 'integer', ['null' => true, 'default' => null, 'after' => 'modified']);
        }
        if (!$table->hasColumn('modifier_id')) {
            $table->addColumn('modifier_id', 'integer', ['null' => true, 'default' => null, 'after' => 'creator_id']);
        }

        if (!$table->hasIndex(['language_id'])) {
            $table->addIndex(['language_id'], ['name' => 'idx_sense_definitions_language_id']);
        }
        if (!$table->hasIndex(['definition_type_id'])) {
            $table->addIndex(['definition_type_id'], ['name' => 'idx_sense_definitions_definition_type_id']);
        }

        $table->update();

        $this->execute('UPDATE sense_definitions SET text = definition WHERE text IS NULL');
    }

    private function ensureClassificationCategoriesTables(): void
    {
        if (!$this->hasTable('classification_categories')) {
            $this->table('classification_categories')
                ->addColumn('parent_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['parent_id'], ['name' => 'idx_classification_categories_parent_id'])
                ->create();
        }

        if (!$this->hasTable('classification_categories_senses')) {
            $this->table('classification_categories_senses')
                ->addColumn('sense_id', 'integer', ['null' => false])
                ->addColumn('classification_category_id', 'integer', ['null' => false])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['sense_id'], ['name' => 'idx_classification_categories_senses_sense_id'])
                ->addIndex(['classification_category_id'], ['name' => 'idx_classification_categories_senses_category_id'])
                ->addIndex(['sense_id', 'classification_category_id'], ['name' => 'uq_classification_categories_senses_unique', 'unique' => true])
                ->create();
        }
    }

    private function ensureUsageExamplesTable(): void
    {
        if ($this->hasTable('usage_examples')) {
            return;
        }

        $this->table('usage_examples')
            ->addColumn('sense_id', 'integer', ['null' => false])
            ->addColumn('language_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('language_variety_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('orthography_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('text', 'text', ['null' => false])
            ->addColumn('translation', 'text', ['null' => true, 'default' => null])
            ->addColumn('translation_language_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('speaker_contributor_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('source_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('visibility_status_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('order_index', 'integer', ['null' => true, 'default' => null])
            ->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1])
            ->addColumn('creator_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('modifier_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
            ->addIndex(['sense_id'], ['name' => 'idx_usage_examples_sense_id'])
            ->addIndex(['language_id'], ['name' => 'idx_usage_examples_language_id'])
            ->addIndex(['visibility_status_id'], ['name' => 'idx_usage_examples_visibility_status_id'])
            ->create();
    }

    private function ensureRelationsTables(): void
    {
        if (!$this->hasTable('lexical_entry_relations')) {
            $this->table('lexical_entry_relations')
                ->addColumn('source_lexical_entry_id', 'integer', ['null' => false])
                ->addColumn('target_lexical_entry_id', 'integer', ['null' => false])
                ->addColumn('relation_type_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('confidence_status_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('source_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('note', 'text', ['null' => true, 'default' => null])
                ->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['source_lexical_entry_id'], ['name' => 'idx_lexical_entry_relations_source'])
                ->addIndex(['target_lexical_entry_id'], ['name' => 'idx_lexical_entry_relations_target'])
                ->addIndex(['source_lexical_entry_id', 'target_lexical_entry_id', 'relation_type_id'], ['name' => 'uq_lexical_entry_relations_edge', 'unique' => true])
                ->create();
        }

        if (!$this->hasTable('form_relations')) {
            $this->table('form_relations')
                ->addColumn('source_form_id', 'integer', ['null' => false])
                ->addColumn('target_form_id', 'integer', ['null' => false])
                ->addColumn('relation_type_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('confidence_status_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('source_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('note', 'text', ['null' => true, 'default' => null])
                ->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['source_form_id'], ['name' => 'idx_form_relations_source'])
                ->addIndex(['target_form_id'], ['name' => 'idx_form_relations_target'])
                ->addIndex(['source_form_id', 'target_form_id', 'relation_type_id'], ['name' => 'uq_form_relations_edge', 'unique' => true])
                ->create();
        }

        if (!$this->hasTable('sense_relations')) {
            $this->table('sense_relations')
                ->addColumn('source_sense_id', 'integer', ['null' => false])
                ->addColumn('target_sense_id', 'integer', ['null' => false])
                ->addColumn('relation_type_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('confidence_status_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('source_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('note', 'text', ['null' => true, 'default' => null])
                ->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['source_sense_id'], ['name' => 'idx_sense_relations_source'])
                ->addIndex(['target_sense_id'], ['name' => 'idx_sense_relations_target'])
                ->addIndex(['source_sense_id', 'target_sense_id', 'relation_type_id'], ['name' => 'uq_sense_relations_edge', 'unique' => true])
                ->create();
        }
    }
}
