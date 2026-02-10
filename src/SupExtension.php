<?php

declare(strict_types=1);

namespace Cradeq\CommonMark\StrikethroughSubSupExtension;

use Cradeq\CommonMark\StrikethroughSubSupExtension\Sup\Sup;
use Cradeq\CommonMark\StrikethroughSubSupExtension\Sup\SupDelimiterProcessor;
use Cradeq\CommonMark\StrikethroughSubSupExtension\Sup\SupRenderer;
use League\CommonMark\Environment\EnvironmentBuilderInterface;
use League\CommonMark\Extension\ExtensionInterface;

final class SupExtension implements ExtensionInterface
{
    public function register(EnvironmentBuilderInterface $environment): void
    {
        $environment->addDelimiterProcessor(new SupDelimiterProcessor);
        $environment->addRenderer(Sup::class, new SupRenderer);
    }
}
