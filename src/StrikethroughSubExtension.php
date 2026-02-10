<?php

declare(strict_types=1);

namespace Cradeq\CommonMark\StrikethroughSubSupExtension;

use Cradeq\CommonMark\StrikethroughSubSupExtension\StrikethroughSub\StrikethroughSubDelimiterProcessor;
use Cradeq\CommonMark\StrikethroughSubSupExtension\Sub\Sub;
use Cradeq\CommonMark\StrikethroughSubSupExtension\Sub\SubRenderer;
use League\CommonMark\Environment\EnvironmentBuilderInterface;
use League\CommonMark\Extension\ExtensionInterface;
use League\CommonMark\Extension\Strikethrough\Strikethrough;
use League\CommonMark\Extension\Strikethrough\StrikethroughRenderer;

final class StrikethroughSubExtension implements ExtensionInterface
{
    public function register(EnvironmentBuilderInterface $environment): void
    {
        $environment->addDelimiterProcessor(new StrikethroughSubDelimiterProcessor);
        $environment->addRenderer(Strikethrough::class, new StrikethroughRenderer);
        $environment->addRenderer(Sub::class, new SubRenderer);
    }
}
