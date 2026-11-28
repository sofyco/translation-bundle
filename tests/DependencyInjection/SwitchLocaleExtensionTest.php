<?php declare(strict_types=1);

namespace Sofyco\Bundle\SwitchLocaleBundle\Tests\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Sofyco\Bundle\SwitchLocaleBundle\DependencyInjection\SwitchLocaleExtension;
use Sofyco\Bundle\SwitchLocaleBundle\EventListener\SwitchLocaleListener;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class SwitchLocaleExtensionTest extends TestCase
{
    public function testLoadRegistersListenerAndLoaderDefinitions(): void
    {
        $container = new ContainerBuilder();
        $extension = new SwitchLocaleExtension();

        $extension->load(configs: [], container: $container);

        self::assertTrue($container->hasDefinition(SwitchLocaleListener::class));

        $switchLocaleDefinition = $container->getDefinition(SwitchLocaleListener::class);
        self::assertTrue($switchLocaleDefinition->isAutowired());
        self::assertTrue($switchLocaleDefinition->isAutoconfigured());
    }
}
