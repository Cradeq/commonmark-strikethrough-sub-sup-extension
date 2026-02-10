<?php

declare(strict_types=1);

namespace Cradeq\CommonMark\StrikethroughSubSupExtension\Sub;

use League\CommonMark\Node\Inline\AbstractInline;
use League\CommonMark\Node\Inline\DelimitedInterface;

final class Sub extends AbstractInline implements DelimitedInterface
{
    public function getOpeningDelimiter(): string
    {
        return '~';
    }

    public function getClosingDelimiter(): string
    {
        return '~';
    }
}
