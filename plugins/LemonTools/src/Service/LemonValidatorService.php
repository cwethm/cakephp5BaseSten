<?php
namespace LemonTools\Service;

use Cake\Datasource\EntityInterface;
use LemonTools\Service\LemonSchemaService;
use LemonTools\Service\RdfGraphService;
use Cake\Utility\Hash;
use Cake\Log\Log;

class LemonValidatorService
{
    protected LemonSchemaService $Schema;
    protected RdfGraphService $Rdf;

    public function __construct(?LemonSchemaService $schema = null, ?RdfGraphService $rdf = null)
    {
        $this->Schema = $schema ?? new LemonSchemaService();
        $this->Rdf = $rdf ?? new RdfGraphService(
            WWW_ROOT . 'rdf/lemon.rdf',
            WWW_ROOT . 'rdf/lexinfo.ttl'
        );
    }

    /**
     * Validate a linguistic description entity against RDF/Schema constraints
     */
    public function validateEntity(EntityInterface $entity): array
    {
        $errors = [];

        $attr = $entity->lemon_attribute ?? null;
        $value = $entity->value;

        if (!$attr) {
            $errors['lemon_attribute_id'] = 'Missing associated LemonAttribute';
            return $errors;
        }

        // 🔎 Validate by RDF Datatype
        $datatype = $attr->rdf_datatype ?? null;
        if ($datatype && !$this->validateByDatatype($datatype, $value)) {
            $errors['value'][] = "Value is not valid for datatype $datatype";
        }

        // 🔎 Validate by Range (enumerated value)
        $range = $attr->range_class ?? null;
        if ($range) {
            $validValues = $this->Rdf->getEnumeratedValues($range);
            if (!empty($validValues) && !isset($validValues[$value])) {
                $errors['value'][] = "Value does not match any allowed values for $range";
            }
        }

        // 🔢 Cardinality checks (min/max)
        if ($attr->cardinality_min > 0 && empty($value)) {
            $errors['value'][] = 'This field is required (min cardinality)';
        }

        // 🧪 Any additional schema-level checks...
        // e.g. reject mixed content for boolean, validate media URIs, etc

        return $errors;
    }

    protected function validateByDatatype(string $datatype, $value): bool
    {
        return match ($datatype) {
            'http://www.w3.org/2001/XMLSchema#boolean' => in_array($value, ['0', '1', 0, 1, true, false], true),
            'http://www.w3.org/2001/XMLSchema#integer' => filter_var($value, FILTER_VALIDATE_INT) !== false,
            'http://www.w3.org/2001/XMLSchema#string' => is_scalar($value),
            'http://www.w3.org/2001/XMLSchema#decimal' => is_numeric($value),
            'http://www.w3.org/2001/XMLSchema#anyURI' => filter_var($value, FILTER_VALIDATE_URL) !== false,
            default => true // Accept unknowns by default
        };
    }
}
