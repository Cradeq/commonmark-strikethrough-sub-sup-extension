<?php

declare(strict_types=1);

namespace Cradeq\CommonMark\StrikethroughSubSupExtension\Sub;

use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;
use League\CommonMark\Xml\XmlNodeRendererInterface;

final class SubRenderer implements NodeRendererInterface, XmlNodeRendererInterface
{
    /**
     * @param Sub $node
     *
     * {@inheritDoc}
     *
     * @psalm-suppress MoreSpecificImplementedParamType
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): \Stringable
    {
        Sub::assertInstanceOf($node);

        return new HtmlElement('sub', $node->data->get('attributes'), $childRenderer->renderNodes($node->children()));
    }

    public function getXmlTagName(Node $node): string
    {
        return 'sub';
    }

    public function getXmlAttributes(Node $node): array
    {
        return [];
    }
}
