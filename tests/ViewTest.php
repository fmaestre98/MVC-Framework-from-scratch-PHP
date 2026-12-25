<?php

declare(strict_types=1);

namespace Tests;

use Lib\View;
use PHPUnit\Framework\TestCase;

class ViewTest extends TestCase
{
    public function testEscapesHtml(): void
    {
        $this->assertSame('&lt;script&gt;', View::e('<script>'));
    }

    public function testRendersViewInsideLayout(): void
    {
        $html = View::render('home', [
            'title' => 'Home',
            'description' => '<b>unsafe</b>',
        ]);

        $this->assertStringContainsString('<h1>Home</h1>', $html);
        $this->assertStringContainsString('&lt;b&gt;unsafe&lt;/b&gt;', $html);
        $this->assertStringNotContainsString('<b>unsafe</b>', $html);
        $this->assertStringContainsString('MVC Framework', $html);
    }
}
