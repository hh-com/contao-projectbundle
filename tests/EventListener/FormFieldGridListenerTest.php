<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\Tests\EventListener;

use Contao\Widget;
use Hhcom\ContaoProjectBundle\EventListener\FormFieldGridListener;
use Hhcom\ContaoProjectBundle\Grid\GridClasses;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class FormFieldGridListenerTest extends TestCase
{
    #[DataProvider('provideFields')]
    public function testWrapsTheField(array $properties, string $buffer, string $expected): void
    {
        $widget = $this->createStub(Widget::class);
        $widget->method('__get')->willReturnCallback(static fn (string $key) => $properties[$key] ?? null);

        $this->assertSame($expected, (new FormFieldGridListener(new GridClasses()))($buffer, $widget));
    }

    public static function provideFields(): iterable
    {
        yield 'field with a width' => [
            ['type' => 'text', 'grid_mobile' => '12', 'grid_tablet' => '6'],
            '<input>',
            '<div class="element col-12 col-6-md"><input></div>',
        ];

        yield 'raw record in the back end' => [
            ['type' => 'text', 'jsonData' => '{"grid_mobile":"12","grid_desktop":"4"}'],
            '<input>',
            '<div class="element col-12 col-4-lg"><input></div>',
        ];

        yield 'field of a module without grid settings' => [
            ['type' => 'text'],
            '<input>',
            '<input>',
        ];

        // The markup would be broken, because the fieldset starts and ends in different fields
        yield 'start of a fieldset' => [
            ['type' => 'fieldsetStart', 'grid_mobile' => '12'],
            '<fieldset>',
            '<fieldset>',
        ];

        yield 'hidden field' => [
            ['type' => 'hidden', 'grid_mobile' => '12'],
            '<input type="hidden">',
            '<input type="hidden">',
        ];
    }
}
