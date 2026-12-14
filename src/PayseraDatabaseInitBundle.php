<?php
declare(strict_types=1);

namespace Paysera\Bundle\DatabaseInitBundle;

use Paysera\Bundle\DatabaseInitBundle\DependencyInjection\Compiler\AddTaggedServicesPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class PayseraDatabaseInitBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new AddTaggedServicesPass(
            'paysera_database_init.database_initializer',
            'paysera_database_init.initializer',
            'addInitializer',
            true
        ));

        $container->addCompilerPass(new AddTaggedServicesPass(
            'paysera_database_init.database_exporter',
            'paysera_database_init.exporter',
            'addExporter'
        ));
    }
}
