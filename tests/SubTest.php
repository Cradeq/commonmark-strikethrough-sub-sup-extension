<?php

namespace Cradeq\CommonMark\StrikethroughSubSupExtension\Tests;

use Cradeq\CommonMark\StrikethroughSubSupExtension\StrikethroughSubExtension;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Parser\MarkdownParser;
use League\CommonMark\Renderer\HtmlRenderer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SubTest extends TestCase
{
    /**
     * @return array<array<string>>
     */
    public static function provideSubData(): array
    {
        return [
            // Check standard operation.
            ['11~22~', '<p>11<sub>22</sub></p>'],

            // Escaping
            ['11~22\~33~', '<p>11<sub>22~33</sub></p>'],

            // Compatibility with other tags
            // Strikethrough
            ['x~sub~~strikedsub~~~', '<p>x<sub>sub<del>strikedsub</del></sub></p>'],
            ['~112233~', '<p><sub>112233</sub></p>'],
            ['~~11~22~33~~', '<p><del>11<sub>22</sub>33</del></p>'],
            ['~11~~22~~33~', '<p><sub>11<del>22</del>33</sub></p>'],
            ['~11~~22~~~', '<p><sub>11<del>22</del></sub></p>'],

            // Em
            ['*11~22~33*', '<p><em>11<sub>22</sub>33</em></p>'],
            ['~11*22*~', '<p><sub>11<em>22</em></sub></p>'],

            // Ensure that sub and links play nicely together.
            ['~[Text](https://test.test)~', '<p><sub><a href="https://test.test">Text</a></sub></p>'],
            ['[Text~b~](https://test.test)', '<p><a href="https://test.test">Text<sub>b</sub></a></p>'],

            // Header
            ['# a~b~', '<h1>a<sub>b</sub></h1>'],
        ];
    }

    #[DataProvider('provideSubData')]
    public function test_sub_renders_correctly(string $markdown, string $expected): void {
        $environment = new Environment();
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new StrikethroughSubExtension);

        $parser   = new MarkdownParser($environment);
        $renderer = new HtmlRenderer($environment);

        $document = $parser->parse($markdown);

        $html = (string) $renderer->renderDocument($document);

        $this->assertSame($expected.PHP_EOL, $html);
    }

    #[DataProvider('provideSubData')]
    public function test_sub_tag_renders_when_html_input_is_stripped(string $markdown, string $expected): void
    {
        $environment = new Environment([
            'html_input' => 'strip',
        ]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new StrikethroughSubExtension);

        $parser   = new MarkdownParser($environment);
        $renderer = new HtmlRenderer($environment);

        $document = $parser->parse($markdown);

        $html = (string) $renderer->renderDocument($document);

        $this->assertSame($expected.PHP_EOL, $html);
    }
}