<?php
declare(strict_types=1);

namespace Paysera\Bundle\DatabaseInitBundle\DependencyInjection\Compiler;

use InvalidArgumentException;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

/**
 * Calls the given method on the collector service for every tagged service,
 * passing the service and the "type" attribute of its tag.
 * When ordered by priority, services with a lower "priority" attribute are added first.
 */
class AddTaggedServicesPass implements CompilerPassInterface
{
    private string $collectorServiceId;
    private string $tagName;
    private string $methodName;
    private bool $orderByPriority;

    public function __construct(
        string $collectorServiceId,
        string $tagName,
        string $methodName,
        bool $orderByPriority = false
    ) {
        $this->collectorServiceId = $collectorServiceId;
        $this->tagName = $tagName;
        $this->methodName = $methodName;
        $this->orderByPriority = $orderByPriority;
    }

    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition($this->collectorServiceId)) {
            return;
        }

        $taggedServices = [];
        foreach ($container->findTaggedServiceIds($this->tagName) as $id => $tags) {
            foreach ($tags as $attributes) {
                if (!isset($attributes['type'])) {
                    throw new InvalidArgumentException(sprintf(
                        'Service "%s" must set the "type" attribute on its "%s" tag',
                        $id,
                        $this->tagName
                    ));
                }
                $taggedServices[] = [
                    'priority' => (int)($attributes['priority'] ?? 0),
                    'position' => count($taggedServices),
                    'arguments' => [new Reference($id), $attributes['type']],
                ];
            }
        }

        if ($this->orderByPriority) {
            usort($taggedServices, static function (array $first, array $second): int {
                return [$first['priority'], $first['position']] <=> [$second['priority'], $second['position']];
            });
        }

        $collector = $container->getDefinition($this->collectorServiceId);
        foreach ($taggedServices as $taggedService) {
            $collector->addMethodCall($this->methodName, $taggedService['arguments']);
        }
    }
}
