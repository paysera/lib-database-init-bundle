<?php
declare(strict_types=1);

namespace Paysera\Tests\Initializer;

use Paysera\Bundle\DatabaseInitBundle\Entity\ProcessReport;
use Paysera\Bundle\DatabaseInitBundle\Service\Initializer\DatabaseInitializerInterface;

class NamedReportInitializer implements DatabaseInitializerInterface
{
    public function initialize(string $initializerName, ?string $setName = null): ?ProcessReport
    {
        $report = new ProcessReport();
        return $report->setName($initializerName);
    }
}
