<?php
declare(strict_types=1);

namespace LemonInterop;

use Cake\Core\BasePlugin;
use Cake\Core\ContainerInterface;
use LemonInterop\Contract\SemanticAssignmentValidatorInterface;
use LemonInterop\Contract\SemanticCatalogInterface;
use LemonInterop\Contract\SemanticFieldDefinitionProviderInterface;
use LemonInterop\Service\ConfiguredSemanticCatalog;
use LemonInterop\Service\SemanticAssignmentValidator;
use LemonInterop\Service\SemanticFieldDefinitionProvider;

class LemonInteropPlugin extends BasePlugin
{
    public function services(ContainerInterface $container): void
    {
        $container->addShared(ConfiguredSemanticCatalog::class, function (): ConfiguredSemanticCatalog {
            return ConfiguredSemanticCatalog::fromPluginConfig();
        });

        $container->add(SemanticCatalogInterface::class, ConfiguredSemanticCatalog::class);
        $container->add(SemanticFieldDefinitionProviderInterface::class, SemanticFieldDefinitionProvider::class);
        $container->add(SemanticAssignmentValidatorInterface::class, SemanticAssignmentValidator::class);
    }
}
