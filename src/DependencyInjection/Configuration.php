<?php

namespace NetBull\HashidsBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    /**
     * @return TreeBuilder
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('netbull_hashids');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->scalarNode('salt')->defaultValue('%kernel.secret%')->end()
                ->scalarNode('min_hash_length')->defaultValue(0)->end()
                ->scalarNode('alphabet')->defaultValue('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890')->end()
                ->booleanNode('strict')
                    ->info('What an argument with #[HashId] gets for a value shorter than min_hash_length. false: the value as it is (a plain id passes). true: what a hash that cannot be decoded gets, null or "not found". HashToIdTransformer follows it for a submitted value that is not a hash. false: the value is handed on as it is. true: the field is invalid.')
                    ->defaultFalse()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
