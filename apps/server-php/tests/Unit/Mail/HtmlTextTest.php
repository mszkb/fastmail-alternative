<?php

declare(strict_types=1);

namespace Fma\Tests\Unit\Mail;

use Fma\Mail\HtmlText;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class HtmlTextTest extends TestCase
{
    #[DataProvider('cases')]
    public function testConvertsHtmlToReadableText(string $html, string $expected): void
    {
        self::assertSame($expected, HtmlText::toText($html));
    }

    /** @return iterable<string, array{string, string}> */
    public static function cases(): iterable
    {
        yield 'blocks do not glue words together' => ['<h1>New books</h1><p>Three tips:</p><ul><li>One</li><li>Two</li></ul>', "New books\n\nThree tips:\n\nOne\n\nTwo"];
        yield 'line break tag' => ['Hello<br>World<br/>!', "Hello\nWorld\n!"];
        yield 'table cells' => ['<table><tr><td>Total</td><td>12 €</td></tr></table>', 'Total 12 €'];
        yield 'inline tags stay inside the word' => ['<p>im<b>port</b>ant <a href="https://example.org">link</a></p>', 'important link'];
        yield 'source line breaks are plain spaces' => ["<p>one\r\n   two\n\tthree</p>", 'one two three'];
        yield 'style and script are dropped' => ['<style>p { color: red }</style><p>Text</p><script>alert(1)</script>', 'Text'];
        yield 'entities are decoded after stripping' => ['<p>Fish &amp; chips &lt;b&gt;</p>', 'Fish & chips <b>'];
        yield 'similar tag names are not blocks' => ['a<picture></picture>b', 'ab'];
        yield 'empty' => ['', ''];
    }
}
