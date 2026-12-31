<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\Tests\Grid;

use Hhcom\ContaoProjectBundle\Grid\GridClasses;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GridClassesTest extends TestCase
{
    #[DataProvider('getRows')]
    public function testBuildsTheClasses(array $row, string $expected): void
    {
        $this->assertSame($expected, (new GridClasses())->build($row));
    }

    public static function getRows(): iterable
    {
        yield 'No settings: full width' => [
            [],
            'element col-12',
        ];

        yield 'One width per breakpoint' => [
            ['grid_mobile' => '12', 'grid_tablet' => '6', 'grid_desktop' => '4'],
            'element col-12 col-6-md col-4-lg',
        ];

        yield 'Integers are fine, too' => [
            ['grid_mobile' => 12, 'grid_tablet' => 6],
            'element col-12 col-6-md',
        ];

        yield 'Automatic width' => [
            ['grid_mobile' => '12', 'grid_tablet' => 'auto', 'grid_desktop' => 'auto'],
            'element col-12 col-md col-lg',
        ];

        yield 'Offsets, with 0 as reset' => [
            ['grid_mobile' => '12', 'grid_tablet' => '8', 'grid_offset_left_tablet' => '2', 'grid_offset_left_desktop' => '0', 'grid_offset_right_tablet' => '2'],
            'element col-12 col-8-md offset-left-2-md offset-left-0-lg offset-right-2-md',
        ];

        yield 'Invalid values are ignored' => [
            ['grid_mobile' => '13', 'grid_tablet' => 'x"><script>', 'grid_offset_left_mobile' => '-1'],
            'element col-12',
        ];

        yield 'All other options' => [
            [
                'grid_mobile' => '12',
                'grid_backgroundcolor' => 'bgcolor1',
                'grid_fullwidth' => 'fullwidthbg',
                'grid_bottomspace' => 'bottomspace2x',
                'grid_content_align' => 'center',
                'grid_vertical_align' => true,
                'grid_paddingless' => true,
            ],
            'element col-12 bgcolor1 fullwidthbg bottomspace2x text-center is-vertical-align is-paddingless',
        ];
    }
}
