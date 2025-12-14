<?php

declare(strict_types=1);

namespace YassirChakiri\RechercheEntreprisesBundle;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use YassirChakiri\RechercheEntreprisesBundle\Client\EntrepriseSearchClient;
use YassirChakiri\RechercheEntreprisesBundle\Client\EntrepriseSearchClientInterface;
use YassirChakiri\RechercheEntreprisesBundle\Command\SearchEntrepriseCommand;

// Method qui facilite la rcupration d'un service
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

class YassirChakiriRechercheEntreprisesBundle extends AbstractBundle
{
    // Configurer le paramètre 'timeout' présent dans config/packages/yassirchakiri_recherche_entreprises.yaml
    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->integerNode('timeout')
                    ->defaultValue(10)
                    ->min(1)
                    ->max(60)
                    ->info('Timeout des requêtes HTTP en secondes')
                ->end()
            ->end()
        ;
    }
    public function loadExtension(
        array $config,
        ContainerConfigurator $container,
        ContainerBuilder $builder
    ): void {
        // Paramètres
        $container->parameters()
            ->set('yassirchakiri_recherche_entreprises.timeout', $config['timeout'])
        ;

        // Services
        $container->services()
            // Client principal
            ->set(EntrepriseSearchClient::class)
                ->args([
                    service('http_client'),
                    service('logger')->ignoreOnInvalid(), // ignoreOnInvalid pour rendre le logger optionnel
                    '%yassirchakiri_recherche_entreprises.timeout%',
                ])
                ->public() // Service accessible depuis l'extérieur

            // Alias pour l'interface
            ->alias(EntrepriseSearchClientInterface::class, EntrepriseSearchClient::class)
                ->public()

            // Alias nommé
            ->alias('yassirchakiri_recherche_entreprises.client', EntrepriseSearchClient::class)
                ->public()

            // Commande
            ->set(SearchEntrepriseCommand::class)
                ->args([
                    service(EntrepriseSearchClientInterface::class),
                ])
                ->tag('console.command') // Tag pour enregistrer la commande
        ;
    }

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
