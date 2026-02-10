<?php

namespace Cradeq\CommonMark\StrikethroughSubSupExtension\Tests;

use Cradeq\CommonMark\StrikethroughSubSupExtension\StrikethroughSubExtension;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Parser\MarkdownParser;
use League\CommonMark\Renderer\HtmlRenderer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class StrikethroughTest extends TestCase
{
    /**
     * @return array<array<string>>
     */
    public static function provideStrikethroughData(): array
    {
        return [
            ['~~Hi~~ Hello, ~there~ world!', "<p><del>Hi</del> Hello, <sub>there</sub> world!</p>"],
            ['This is a test without any strikethroughs', "<p>This is a test without any strikethroughs</p>"],
            ['This is a ~~unit~~ integration test', "<p>This is a <del>unit</del> integration test</p>"],
            ['~~Strikethrough~~ on the left', "<p><del>Strikethrough</del> on the left</p>"],
            ['Strikethrough on the ~~right~~', "<p>Strikethrough on the <del>right</del></p>"],
            ['~~Strikethrough everywhere~~', "<p><del>Strikethrough everywhere</del></p>"],
            ['This ~~test has no ending match', "<p>This ~~test has no ending match</p>"],
            ['This one has ~~~three~~~ tildes', "<p>This one has <sub><del>three</del></sub> tildes</p>"],
            ["This ~~has a\n\nnew paragraph~~.", "<p>This ~~has a</p>\n<p>new paragraph~~.</p>"],
            ['Hello ~~ ~~ world', "<p>Hello ~~ ~~ world</p>"],
            ['This **is ~~a little** test of mismatched delimiters~~', "<p>This <strong>is ~~a little</strong> test of mismatched delimiters~~</p>"],
            ['Из: твоя ~~тест~~ ветка', "<p>Из: твоя <del>тест</del> ветка</p>"],
            ['This one combines ~~nested ~~strikethrough~~ text~~', "<p>This one combines <del>nested <del>strikethrough</del> text</del></p>"],
            ['Here we have **emphasized text containing a ~~strikethrough~~**', "<p>Here we have <strong>emphasized text containing a <del>strikethrough</del></strong></p>"],
            ['Four trailing tildes ~~~~', "<p>Four trailing tildes ~~~~</p>"],
            ['~~Unmatched left', "<p>~~Unmatched left</p>"],
            ['Unmatched right~~', "<p>Unmatched right~~</p>"],
            ['> inside a ~~blockquote~~', "<blockquote>\n<p>inside a <del>blockquote</del></p>\n</blockquote>"],
        ];
    }

    #[DataProvider('provideStrikethroughData')]
    public function testStrikethrough(string $string, string $expected): void
    {
        $environment = new Environment();
        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new StrikethroughSubExtension());

        $parser   = new MarkdownParser($environment);
        $renderer = new HtmlRenderer($environment);

        $document = $parser->parse($string);

        $html = (string) $renderer->renderDocument($document);

        $this->assertSame($expected.PHP_EOL, $html);
    }
}
