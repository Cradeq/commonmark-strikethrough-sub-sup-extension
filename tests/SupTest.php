<?php

namespace Cradeq\CommonMark\StrikethroughSubSupExtension\Tests;

use Cradeq\CommonMark\StrikethroughSubSupExtension\SupExtension;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Parser\MarkdownParser;
use League\CommonMark\Renderer\HtmlRenderer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SupTest extends TestCase
{
    /**
     * @return array<array<string>>
     */
    public static function provideSupData(): array
    {
        return [
            // Check standard operation.
            ['10^2^', '<p>10<sup>2</sup></p>'],

            // Check that escaping works correctly.
            ['a^b\^c^', '<p>a<sup>b^c</sup></p>'],

            // Ensure that sup and em can be nested properly.
            ['*a^b^c*', '<p><em>a<sup>b</sup>c</em></p>'],
            ['^a*b*^', '<p><sup>a<em>b</em></sup></p>'],

            // Ensure that sup and links play nicely together.
            ['^[a](https://example.com)^', '<p><sup><a href="https://example.com">a</a></sup></p>'],
            ['[a^b^](https://example.com)', '<p><a href="https://example.com">a<sup>b</sup></a></p>'],

            // Ensure that sup and header can be used together
            ['# a^b^', '<h1>a<sup>b</sup></h1>'],
        ];
    }

    #[DataProvider('provideSupData')]
    public function test_sup_renders_correctly(string $markdown, string $expected): void {
        $environment = new Environment();
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new SupExtension);

        $parser   = new MarkdownParser($environment);
        $renderer = new HtmlRenderer($environment);

        $document = $parser->parse($markdown);

        $html = (string) $renderer->renderDocument($document);

        $this->assertSame($expected.PHP_EOL, $html);
    }

    #[DataProvider('provideSupData')]
    public function test_sup_tag_renders_when_html_input_is_stripped(string $markdown, string $expected): void
    {
        $environment = new Environment([
            'html_input' => 'strip',
        ]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new SupExtension);

        $parser   = new MarkdownParser($environment);
        $renderer = new HtmlRenderer($environment);

        $document = $parser->parse($markdown);

        $html = (string) $renderer->renderDocument($document);

        $this->assertSame($expected.PHP_EOL, $html);
    }
}