<?php
declare(strict_types=1);

namespace Paysera\Tests;

use Paysera\Bundle\DatabaseInitBundle\Entity\ProcessReport;
use Paysera\Bundle\DatabaseInitBundle\PayseraDatabaseInitBundle;
use Paysera\Bundle\DatabaseInitBundle\Service\DatabaseExporter;
use Paysera\Bundle\DatabaseInitBundle\Service\DatabaseInitializer;
use Paysera\Tests\Initializer\NamedReportInitializer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class PayseraDatabaseInitBundleTest extends TestCase
{
    public function testInitializersRunFromLowestToHighestPriority(): void
    {
        $container = new ContainerBuilder();
        $container
            ->register('paysera_database_init.database_initializer', DatabaseInitializer::class)
            ->setPublic(true)
        ;
        $container->register('paysera_database_init.database_exporter', DatabaseExporter::class);
        // registered in the opposite order to their priorities on purpose
        $container
            ->register('test.initializer.late', NamedReportInitializer::class)
            ->addTag('paysera_database_init.initializer', ['type' => 'late', 'priority' => 5])
        ;
        $container
            ->register('test.initializer.middle', NamedReportInitializer::class)
            ->addTag('paysera_database_init.initializer', ['type' => 'middle', 'priority' => 3])
        ;
        $container
            ->register('test.initializer.early', NamedReportInitializer::class)
            ->addTag('paysera_database_init.initializer', ['type' => 'early', 'priority' => 1])
        ;

        (new PayseraDatabaseInitBundle())->build($container);
        $container->compile();

        /** @var DatabaseInitializer $initializer */
        $initializer = $container->get('paysera_database_init.database_initializer');
        $reports = $initializer->initialize();

        $this->assertSame(
            ['early', 'middle', 'late'],
            array_map(static function (ProcessReport $report): string {
                return $report->getName();
            }, $reports)
        );
    }
}
