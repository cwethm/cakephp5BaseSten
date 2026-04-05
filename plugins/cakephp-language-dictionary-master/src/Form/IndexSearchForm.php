<?php
namespace LanguageDictionary\Form;

use Cake\Form\Form;
use Cake\Form\Schema;
use Cake\Validation\Validator;

/**
 * IndexSearch Form.
 */
class IndexSearchForm extends Form
{
    /**
     * Builds the schema for the modelless form
     *
     * @param \Cake\Form\Schema $schema From schema
     * @return \Cake\Form\Schema
     */
    protected function _buildSchema(Schema $schema)
    {
        return $schema->addField('search_language_id', 'string')
            ->addField('search_q', ['type' => 'string'])
            ->addField('search_type', ['type' => 'string'])
            ->addField('media_option', ['type' => 'string'])
            ->addField('search_part_of_speech', ['type' => 'string'])
            ->addField('search_modified_by', ['type' => 'array'])
            ->addField('search_modified_after', ['type' => 'date'])
            ->addField('search_modified_before', ['type' => 'date'])
            ->addField('search_created_after', ['type' => 'date'])
            ->addField('search_created_before', ['type' => 'date']);
    }


    /**
     * Form validation builder
     *
     * @param \Cake\Validation\Validator $validator to use against the form
     * @return \Cake\Validation\Validator
     */
    protected function _buildValidator(Validator $validator)
    {
        return $validator;
    }

    /**
     * Defines what to execute once the Form is processed
     *
     * @param array $data Form data.
     * @return bool
     */
    protected function _execute(array $data)
    {
        return true;
    }
}
