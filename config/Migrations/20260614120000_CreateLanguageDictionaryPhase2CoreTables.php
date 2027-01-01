<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateLanguageDictionaryPhase2CoreTables extends BaseMigration
{
    public function up(): void
    {
        if (!$this->hasTable('languages')) {
            $this->table('languages')
                ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
                ->addColumn('native_name', 'string', ['limit' => 255, 'null' => true, 'default' => null])
                ->addColumn('bcp47_tag', 'string', ['limit' => 35, 'null' => true, 'default' => null])
                ->addColumn('iso_639_3', 'string', ['limit' => 3, 'null' => true, 'default' => null])
                ->addColumn('direction', 'string', ['limit' => 3, 'null' => false, 'default' => 'ltr'])
                ->addColumn('is_active', 'boolean', ['null' => false, 'default' => true])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['name'], ['name' => 'uq_languages_name', 'unique' => true])
                ->addIndex(['bcp47_tag'], ['name' => 'uq_languages_bcp47', 'unique' => true])
                ->addIndex(['iso_639_3'], ['name' => 'uq_languages_iso639_3', 'unique' => true])
                ->create();
        }

        if (!$this->hasTable('entry_types')) {
            $this->table('entry_types')
                ->addColumn('code', 'string', ['limit' => 64, 'null' => false])
                ->addColumn('label', 'string', ['limit' => 128, 'null' => false])
                ->addIndex(['code'], ['name' => 'uq_entry_types_code', 'unique' => true])
                ->create();
        }

        if (!$this->hasTable('parts_of_speech')) {
            $this->table('parts_of_speech')
                ->addColumn('code', 'string', ['limit' => 64, 'null' => false])
                ->addColumn('label', 'string', ['limit' => 128, 'null' => false])
                ->addIndex(['code'], ['name' => 'uq_parts_of_speech_code', 'unique' => true])
                ->create();
        }

        if (!$this->hasTable('workflow_statuses')) {
            $this->table('workflow_statuses')
                ->addColumn('code', 'string', ['limit' => 64, 'null' => false])
                ->addColumn('label', 'string', ['limit' => 128, 'null' => false])
                ->addIndex(['code'], ['name' => 'uq_workflow_statuses_code', 'unique' => true])
                ->create();
        }

        if (!$this->hasTable('visibility_statuses')) {
            $this->table('visibility_statuses')
                ->addColumn('code', 'string', ['limit' => 64, 'null' => false])
                ->addColumn('label', 'string', ['limit' => 128, 'null' => false])
                ->addIndex(['code'], ['name' => 'uq_visibility_statuses_code', 'unique' => true])
                ->create();
        }

        if (!$this->hasTable('lexical_entries')) {
            $this->table('lexical_entries')
                ->addColumn('language_id', 'integer', ['null' => false])
                ->addColumn('entry_type_id', 'integer', ['null' => false])
                ->addColumn('part_of_speech_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('workflow_status_id', 'integer', ['null' => false])
                ->addColumn('visibility_status_id', 'integer', ['null' => false])
                ->addColumn('display_headword', 'string', ['limit' => 255, 'null' => true, 'default' => null])
                ->addColumn('sort_key', 'string', ['limit' => 255, 'null' => true, 'default' => null])
                ->addColumn('uri', 'string', ['limit' => 512, 'null' => true, 'default' => null])
                ->addColumn('homograph_number', 'integer', ['null' => true, 'default' => null])
                ->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1])
                ->addColumn('name', 'string', ['limit' => 255, 'null' => true, 'default' => null])
                ->addColumn('entry_type', 'string', ['limit' => 64, 'null' => true, 'default' => null])
                ->addColumn('part_of_speech', 'string', ['limit' => 64, 'null' => true, 'default' => null])
                ->addColumn('translated', 'string', ['limit' => 258, 'null' => true, 'default' => null])
                ->addColumn('slug', 'string', ['limit' => 143, 'null' => true, 'default' => null])
                ->addColumn('coverimg', 'integer', ['null' => true, 'default' => null])
                ->addColumn('coversound', 'integer', ['null' => true, 'default' => null])
                ->addColumn('tag_count', 'integer', ['null' => true, 'default' => null])
                ->addColumn('trashed', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('user_id', 'integer', ['null' => true, 'default' => null])
                ->addColumn('created_by', 'integer', ['null' => true, 'default' => null])
                ->addColumn('modified_by', 'integer', ['null' => true, 'default' => null])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['language_id'], ['name' => 'idx_lexical_entries_language'])
                ->addIndex(['entry_type_id'], ['name' => 'idx_lexical_entries_entry_type'])
                ->addIndex(['part_of_speech_id'], ['name' => 'idx_lexical_entries_part_of_speech'])
                ->addIndex(['workflow_status_id'], ['name' => 'idx_lexical_entries_workflow_status'])
                ->addIndex(['visibility_status_id'], ['name' => 'idx_lexical_entries_visibility_status'])
                ->addIndex(['uri'], ['name' => 'uq_lexical_entries_uri', 'unique' => true])
                ->create();
        }

        if (!$this->hasTable('forms')) {
            $this->table('forms')
                ->addColumn('lexical_entry_id', 'integer', ['null' => false])
                ->addColumn('language_id', 'integer', ['null' => false, 'default' => 1])
                ->addColumn('form_type', 'string', ['limit' => 64, 'null' => false, 'default' => 'LexicalForm'])
                ->addColumn('written_representation', 'string', ['limit' => 258, 'null' => false])
                ->addColumn('is_canonical', 'boolean', ['null' => false, 'default' => false])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['lexical_entry_id'], ['name' => 'idx_forms_lexical_entry'])
                ->addIndex(['language_id'], ['name' => 'idx_forms_language'])
                ->create();
        }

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

        if (!$this->hasTable('senses')) {
            $this->table('senses')
                ->addColumn('lexical_entry_id', 'integer', ['null' => false])
                ->addColumn('entry_name', 'string', ['limit' => 42, 'null' => true, 'default' => null])
                ->addColumn('definition', 'text', ['null' => true, 'default' => null])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['lexical_entry_id'], ['name' => 'idx_senses_lexical_entry'])
                ->create();
        }

        if (!$this->hasTable('sense_definitions')) {
            $this->table('sense_definitions')
                ->addColumn('sense_id', 'integer', ['null' => false])
                ->addColumn('definition', 'text', ['null' => false])
                ->addColumn('definition_type', 'string', ['limit' => 32, 'null' => false, 'default' => 'gloss'])
                ->addColumn('created', 'datetime', ['null' => true, 'default' => null])
                ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
                ->addIndex(['sense_id'], ['name' => 'idx_sense_definitions_sense'])
                ->create();
        }
    }

    public function down(): void
    {
        if ($this->hasTable('sense_definitions')) {
            $this->table('sense_definitions')->drop()->save();
        }
        if ($this->hasTable('senses')) {
            $this->table('senses')->drop()->save();
        }
        if ($this->hasTable('form_representations')) {
            $this->table('form_representations')->drop()->save();
        }
        if ($this->hasTable('forms')) {
            $this->table('forms')->drop()->save();
        }
        if ($this->hasTable('lexical_entries')) {
            $this->table('lexical_entries')->drop()->save();
        }
        if ($this->hasTable('visibility_statuses')) {
            $this->table('visibility_statuses')->drop()->save();
        }
        if ($this->hasTable('workflow_statuses')) {
            $this->table('workflow_statuses')->drop()->save();
        }
        if ($this->hasTable('parts_of_speech')) {
            $this->table('parts_of_speech')->drop()->save();
        }
        if ($this->hasTable('entry_types')) {
            $this->table('entry_types')->drop()->save();
        }
        if ($this->hasTable('languages')) {
            $this->table('languages')->drop()->save();
        }
    }
}
