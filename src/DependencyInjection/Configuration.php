<?php

declare(strict_types=1);

namespace BeSmartAndPro\MyPassport\Symfony\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final readonly class Configuration implements ConfigurationInterface
{
    public function __construct(private TreeBuilder $tree)
    {
    }

    public function getConfigTreeBuilder(): TreeBuilder
    {
        return $this->tree;
    }
}
