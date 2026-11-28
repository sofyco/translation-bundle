<?php declare(strict_types=1);

namespace Sofyco\Bundle\SwitchLocaleBundle\DependencyInjection;

use Sofyco\Bundle\SwitchLocaleBundle\EventListener\SwitchLocaleListener;
use Symfony\Component\DependencyInjection\{ContainerBuilder, Definition, Extension\Extension};

final class SwitchLocaleExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $switchLocaleListener = new Definition(SwitchLocaleListener::class);
        $switchLocaleListener->setAutowired(true);
        $switchLocaleListener->setAutoconfigured(true);
        $container->setDefinition(SwitchLocaleListener::class, $switchLocaleListener);
    }
}
