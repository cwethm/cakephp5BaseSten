<?php
namespace LemonTools\Controller\Trait;

use Cake\Datasource\FactoryLocator;
use Cake\Datasource\Exception\MissingModelException;
use RuntimeException;

/**
 * Purpose of ContextModelResolverTrait:
 *
 * ✅ Encapsulate reusable logic for resolving arbitrary CakePHP table/entity combinations
 * ✅ Useful when modal forms (e.g. via DataTableHelper or ModalLauncher) are triggered
 *    from many different models and controllers, not always tied to a fixed plugin or path
 * ✅ Handles fallback resolution: e.g., raw alias first ("Forms"), then plugin-qualified alias ("LanguageDictionary.Forms")
 * ✅ Improves controller readability by hiding try/catch logic and lookup patterns
 * ✅ Ensures error messages are consistent when the model lookup fails
 *
 * Usage:
 * - Add to any controller that handles modal form submissions: `use ContextModelResolverTrait;`
 * - Call: `$this->resolveContextEntity($model, $id)`
 * - Output: hydrated parent entity from any valid model
 */
trait ContextModelResolverTrait
{
    public function resolveContextEntity(string $contextModel, string|int $contextId): object
    {
        try {
            return FactoryLocator::get('Table')->get($contextModel)->get($contextId);
        } catch (MissingModelException | RuntimeException $e1) {
            try {
                return FactoryLocator::get('Table')->get('LanguageDictionary.' . $contextModel)->get($contextId);
            } catch (MissingModelException | RuntimeException $e2) {
                throw new RuntimeException("Could not resolve context model '{$contextModel}' with ID {$contextId}.", 0, $e2);
            }
        }
    }
}
