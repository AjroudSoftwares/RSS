<?php

namespace AjroudSoftwares\RSSBundle;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

class AjroudSoftwaresRSSBundle extends AbstractBundle
{
    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
            ->arrayNode('RSSBundle')
            ->children()
            ->arrayNode('cache')
            ->children()
            ->integerNode('expire')->end()
            ->stringNode('dir')->end()
            ->stringNode('user_agent')->end()
            ->end() // cache
            ->end()
            ->end() // RSSBundle
            ->end();
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->autowire(RSSFeed::class)
            ->setArgument('$cacheDir', $config['RSSBundle']['cache']['dir'])
            ->setArgument('$cacheExpire', $config['RSSBundle']['cache']['expire'])
            ->setArgument('$userAgent', $config['RSSBundle']['cache']['user_agent']);
    }
}