<?php

declare(strict_types=1);

namespace BeSmartAndPro\MyPassport\Symfony\DependencyInjection;

use BeSmartAndPro\MyPassport\ClientFactory;
use BeSmartAndPro\MyPassport\MyPassportClient;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;

final class MyPassportClientExtension extends Extension
{
    /** @param array<array<string, string>> $configs */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $tree = new TreeBuilder('my_passport_client');
        $tree->getRootNode()->children()
            ->scalarNode('issuer')->isRequired()->cannotBeEmpty()->end()
            ->scalarNode('client_id')->isRequired()->cannotBeEmpty()->end()
            ->scalarNode('client_secret')->isRequired()->cannotBeEmpty()->end()
            ->scalarNode('redirect_uri')->isRequired()->cannotBeEmpty()->end()
            ->end();
        $config = $this->processConfiguration(new Configuration($tree), $configs);
        $container->register(MyPassportClient::class, MyPassportClient::class)
            ->setFactory([ClientFactory::class, 'create'])
            ->setArguments([$config['issuer'], $config['client_id'], $config['client_secret'], $config['redirect_uri']]);
    }
}
