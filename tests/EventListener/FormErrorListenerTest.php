<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\Tests\EventListener;

use Contao\Widget;
use Hhcom\ContaoProjectBundle\EventListener\FormErrorListener;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class FormErrorListenerTest extends TestCase
{
    #[DataProvider('provideFields')]
    public function testConnectsTheErrorWithTheField(string $buffer, string $expected): void
    {
        $this->assertSame($expected, (new FormErrorListener())($buffer, $this->createWidget(true)));
    }

    public static function provideFields(): iterable
    {
        yield 'text field' => [
            '<p class="error">Leer</p><input type="text" id="ctrl_5" class="text">',
            '<p class="error" id="error_ctrl_5">Leer</p><input type="text" id="ctrl_5" class="text" aria-describedby="error_ctrl_5" aria-invalid="true">',
        ];

        yield 'keeps the help text' => [
            '<p class="error">Leer</p><textarea id="ctrl_5" aria-describedby="help_ctrl_5"></textarea>',
            '<p class="error" id="error_ctrl_5">Leer</p><textarea id="ctrl_5" aria-describedby="error_ctrl_5 help_ctrl_5" aria-invalid="true"></textarea>',
        ];

        yield 'group of options' => [
            '<fieldset id="ctrl_5" class="radio_container"><p class="error">Leer</p><input id="opt_5_0"></fieldset>',
            '<fieldset id="ctrl_5" class="radio_container" aria-describedby="error_ctrl_5"><p class="error" id="error_ctrl_5">Leer</p><input id="opt_5_0"></fieldset>',
        ];

        yield 'does not change similar IDs' => [
            '<p class="error">Leer</p><input id="ctrl_55">',
            '<p class="error" id="error_ctrl_5">Leer</p><input id="ctrl_55">',
        ];
    }

    public function testDoesNotChangeFieldsWithoutErrors(): void
    {
        $buffer = '<input type="text" id="ctrl_5">';

        $this->assertSame($buffer, (new FormErrorListener())($buffer, $this->createWidget(false)));
    }

    private function createWidget(bool $hasErrors): Widget
    {
        $widget = $this->createStub(Widget::class);
        $widget->method('hasErrors')->willReturn($hasErrors);
        $widget->method('__get')->willReturn('5');

        return $widget;
    }
}
