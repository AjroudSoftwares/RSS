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
            ->addDefaultsIfNotSet()
            ->children()
            ->arrayNode('cache')
            ->addDefaultsIfNotSet()
            ->children()
            ->integerNode('expire')->defaultValue(3600)->end()
            ->stringNode('dir')->defaultValue('%kernel.cache_dir%/rss')->end()
            ->stringNode('user_agent')->defaultValue('Mozilla/5.0 (Windows NT 10.0; Win64; x64)')->end()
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