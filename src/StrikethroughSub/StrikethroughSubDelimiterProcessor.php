<?php

declare(strict_types=1);

namespace Cradeq\CommonMark\StrikethroughSubSupExtension\StrikethroughSub;

use Cradeq\CommonMark\StrikethroughSubSupExtension\Sub\Sub;
use League\CommonMark\Delimiter\DelimiterInterface;
use League\CommonMark\Delimiter\Processor\DelimiterProcessorInterface;
use League\CommonMark\Extension\Strikethrough\Strikethrough;
use League\CommonMark\Node\Inline\AbstractStringContainer;

final class StrikethroughSubDelimiterProcessor implements DelimiterProcessorInterface
{
    public function getOpeningCharacter(): string
    {
        return '~';
    }

    public function getClosingCharacter(): string
    {
        return '~';
    }

    public function getMinLength(): int
    {
        return 1;
    }

    public function getDelimiterUse(DelimiterInterface $opener, DelimiterInterface $closer): int
    {
        // "Multiple of 3" rule for internal delimiter runs
        if (($opener->canClose() || $closer->canOpen()) && $closer->getOriginalLength() % 3 !== 0 && ($opener->getOriginalLength() + $closer->getOriginalLength()) % 3 === 0) {
            return 0;
        }

        if ($opener->getLength() >= 2 && $closer->getLength() >= 2) {
            return 2;
        }

        return 1;
    }

    public function process(AbstractStringContainer $opener, AbstractStringContainer $closer, int $delimiterUse): void
    {
        if ($delimiterUse === 1) {
            $element = new Sub;
        } elseif ($delimiterUse === 2) {
            $element = new Strikethrough('~~');
        } else {
            return;
        }

        $tmp = $opener->next();
        while ($tmp !== null && $tmp !== $closer) {
            $next = $tmp->next();
            $element->appendChild($tmp);
            $tmp = $next;
        }

        $opener->insertAfter($element);
    }
}
