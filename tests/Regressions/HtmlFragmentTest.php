<?php

declare(strict_types=1);

namespace Zae\DOM\Tests\Regressions;

use Zae\DOM\DomElement;
use Zae\DOM\Tests\TestCase;

class HtmlFragmentTest extends TestCase
{
    public function testTopLevelElementsRemainSiblings(): void
    {
        $html = '<h4>something</h4><p>foo</p>';
        $doc = (new DomElement())->loadString($html);

        static::assertSame($html, trim((string) $doc));
        static::assertCount(1, $doc->find('h4 + p'));
        static::assertCount(0, $doc->find('h4 p'));
        static::assertCount(1, $doc->find('p'));
    }

    public function testSelectorsCanModifyLaterRootsWithoutLeakingIntoOtherElements(): void
    {
        $doc = (new DomElement())->loadString('<div><p>one</p></div><p>two</p><p>three</p>');

        static::assertCount(3, $doc->find('p'));
        static::assertCount(1, $doc->find('div')->find('p'));
        $doc->find('div + p')->remove();
        static::assertSame('<div><p>one</p></div><p>three</p>', trim($doc->html()));
    }

    public function testExplicitHtmlRootIsPreserved(): void
    {
        $html = '<html><h4>something</h4><p>foo</p></html>';
        $doc = (new DomElement())->loadString($html);

        static::assertSame($html, trim($doc->html()));
    }
}
