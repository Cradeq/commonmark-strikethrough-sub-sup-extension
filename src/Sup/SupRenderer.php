<?php

declare(strict_types=1);

namespace Cradeq\CommonMark\StrikethroughSubSupExtension\Sup;

use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;
use League\CommonMark\Xml\XmlNodeRendererInterface;

final class SupRenderer implements NodeRendererInterface, XmlNodeRendererInterface
{
    /**
     * @param Sup $node
     *
     * {@inheritDoc}
     *
     * @psalm-suppress MoreSpecificImplementedParamType
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): \Stringable
    {
        Sup::assertInstanceOf($node);

        return new HtmlElement('sup', $node->data->get('attributes'), $childRenderer->renderNodes($node->children()));
    }

    public function getXmlTagName(Node $node): string
    {
        return 'sup';
    }

    public function getXmlAttributes(Node $node): array
    {
        return [];
    }
}
