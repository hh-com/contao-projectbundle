<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\EventListener;

use Contao\CoreBundle\DataContainer\PaletteManipulator;
use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;

/**
 * Adds the grid fields to all palettes. This is a hook with a low priority instead
 * of a DCA file, so that it also finds the palettes of other extensions.
 */
#[AsHook('loadDataContainer', priority: -512)]
class GridPaletteListener
{
    private const array FIELDS = [
        'tl_content' => ['add_grid'],
        'tl_form_field' => ['grid_mobile', 'grid_tablet', 'grid_desktop'],
    ];

    /**
     * Types without a box of their own. The other listeners must not wrap them.
     */
    public const array EXCLUDED_TYPES = [
        'tl_content' => ['default', 'accordionStart', 'accordionStop', 'sliderStart', 'sliderStop'],
        'tl_form_field' => ['default', 'hidden', 'hiddencustom', 'html', 'fieldsetStart', 'fieldsetStop'],
    ];

    public function __invoke(string $table): void
    {
        if (!isset(self::FIELDS[$table])) {
            return;
        }

        $manipulator = PaletteManipulator::create()
            ->addLegend('grid_legend', ['template_legend', 'expert_legend', 'protected_legend', 'invisible_legend'], PaletteManipulator::POSITION_BEFORE)
            ->addField(self::FIELDS[$table], 'grid_legend', PaletteManipulator::POSITION_APPEND)
        ;

        foreach ($GLOBALS['TL_DCA'][$table]['palettes'] as $name => $palette) {
            if (\is_string($palette) && !\in_array($name, self::EXCLUDED_TYPES[$table], true)) {
                $manipulator->applyToPalette($name, $table);
            }
        }

        if ('tl_content' === $table) {
            PaletteManipulator::create()
                ->addField('grid_vertical_align', 'add_grid')
                ->applyToPalette('element_group', $table)
            ;
        }
    }
}
