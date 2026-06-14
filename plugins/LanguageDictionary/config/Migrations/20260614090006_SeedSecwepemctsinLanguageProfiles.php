<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class SeedSecwepemctsinLanguageProfiles extends BaseMigration
{
    public function up(): void
    {
        $languages = $this->fetchAll("SELECT id FROM languages WHERE bcp47_tag = 'shs' LIMIT 1");
        if ($languages !== []) {
            $languageId = (int)$languages[0]['id'];
        } else {
            $this->execute(
                "INSERT INTO languages (name, native_name, bcp47_tag, iso_639_3, direction, is_active, created, modified)
                 VALUES ('Secwepemctsin', 'Secwepemctsín', 'shs', 'shs', 'ltr', 1, NOW(), NOW())"
            );
            $languageId = (int)$this->getAdapter()->getConnection()->lastInsertId();
        }

        $this->execute(
            "INSERT INTO language_varieties (language_id, parent_id, name, code, description, is_active, display_order, created, modified)
             SELECT {$languageId}, NULL, 'Eastern / General', 'eastern', NULL, 1, 10, NOW(), NOW()
             WHERE NOT EXISTS (
                 SELECT 1 FROM language_varieties WHERE language_id = {$languageId} AND code = 'eastern'
             )"
        );

        $this->execute(
            "INSERT INTO language_varieties (language_id, parent_id, name, code, description, is_active, display_order, created, modified)
             SELECT {$languageId}, NULL, 'Northern', 'northern', NULL, 1, 20, NOW(), NOW()
             WHERE NOT EXISTS (
                 SELECT 1 FROM language_varieties WHERE language_id = {$languageId} AND code = 'northern'
             )"
        );

        $this->execute(
            "INSERT INTO orthographies (language_id, language_variety_id, name, code, description, normalization_profile, collation_profile, is_default, is_active, display_order, created, modified)
             SELECT {$languageId}, NULL, 'Practical Orthography', 'practical', NULL, 'shs_practical', 'shs_alphabetical', 1, 1, 10, NOW(), NOW()
             WHERE NOT EXISTS (
                 SELECT 1 FROM orthographies WHERE language_id = {$languageId} AND language_variety_id IS NULL AND code = 'practical'
             )"
        );

        $this->execute(
            "INSERT INTO orthographies (language_id, language_variety_id, name, code, description, normalization_profile, collation_profile, is_default, is_active, display_order, created, modified)
             SELECT {$languageId}, NULL, 'IPA', 'ipa', NULL, 'nfc', 'uca_root', 0, 1, 20, NOW(), NOW()
             WHERE NOT EXISTS (
                 SELECT 1 FROM orthographies WHERE language_id = {$languageId} AND language_variety_id IS NULL AND code = 'ipa'
             )"
        );
    }

    public function down(): void
    {
        $languages = $this->fetchAll("SELECT id FROM languages WHERE bcp47_tag = 'shs' LIMIT 1");
        if ($languages === []) {
            return;
        }

        $languageId = (int)$languages[0]['id'];

        $this->execute("DELETE FROM orthographies WHERE language_id = {$languageId} AND code IN ('practical', 'ipa')");
        $this->execute("DELETE FROM language_varieties WHERE language_id = {$languageId} AND code IN ('eastern', 'northern')");
    }
}
